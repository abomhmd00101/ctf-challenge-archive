<?php
session_start();

$payload = '';
$decoded = '';
$error = '';
$hint = '';
$solved = !empty($_SESSION['solved']);

if (!isset($_SESSION['known_attempts'])) {
    $_SESSION['known_attempts'] = 0;
}

if (empty($_SESSION['proof_token'])) {
    $_SESSION['proof_token'] = bin2hex(random_bytes(16));
}

$proofToken = $_SESSION['proof_token'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proof'])) {
    header('Content-Type: application/json');

    if (hash_equals($proofToken, (string) $_POST['proof'])) {
        $_SESSION['solved'] = true;
        echo json_encode(['ok' => true]);
    } else {
        echo json_encode(['ok' => false, 'error' => 'Invalid proof']);
    }

    exit;
}

function fully_decode(string $value): string
{
    $decoded = $value;

    do {
        $previous = $decoded;
        $decoded = urldecode($decoded);
    } while ($decoded !== $previous);

    $decoded = preg_replace_callback('/\\\\u([0-9a-fA-F]{4})/', function ($match) {
        return json_decode('"\\u' . $match[1] . '"') ?? '';
    }, $decoded);

    $decoded = preg_replace_callback('/\\\\x([0-9a-fA-F]{2})/', function ($match) {
        return chr(hexdec($match[1]));
    }, $decoded);

    $decoded = preg_replace_callback('/\\\\([0-7]{1,3})/', function ($match) {
        return chr(octdec($match[1]));
    }, $decoded);

    return $decoded;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payload'])) {
    $payload = trim((string) ($_POST['payload'] ?? ''));
    $decoded = fully_decode($payload);

    $knownPatterns = [
        '/<\s*script\b/i',
        '/<\s*img\b/i',
        '/<\s*svg\b/i',
        '/<\s*iframe\b/i',
        '/onerror\b/i',
        '/onload\b/i',
        '/onclick\b/i',
        '/javascript\s*:/i',
        '/eval\s*\(/i',
        '/Function\s*\(/i',
        '/document\.cookie/i',
        '/fetch\s*\(/i',
    ];

    foreach ($knownPatterns as $pattern) {
        if (preg_match($pattern, $decoded)) {
            $_SESSION['known_attempts']++;
            $error = 'Blocked by the ticket sanitizer.';
            break;
        }
    }

    if ($error === '' && preg_match('/[<>"\'=\/\\\\;]/', $decoded)) {
        $error = 'Blocked: forbidden character detected.';
    }

    if ($error === '' && !preg_match('/^\[\]\.constructor\.constructor\(.+\)\(\)$/i', $decoded)) {
        $error = 'The preview engine only accepts a single ticket expression.';
    }

    if ($_SESSION['known_attempts'] >= 3) {
        $hint = 'The filter names dangerous functions, but JavaScript objects still remember who built them.';
    }
}

$canRun = !$solved && $payload !== '' && $error === '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Preview Console</title>
    <style>
        :root {
            color-scheme: dark;
            --bg: #101318;
            --panel: #181f2a;
            --panel-2: #202938;
            --text: #edf2f7;
            --muted: #9aa8b7;
            --line: #334052;
            --accent: #4fd1c5;
            --danger: #ff6b6b;
            --warn: #f6c85f;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                linear-gradient(120deg, rgba(79, 209, 197, 0.08), transparent 34%),
                linear-gradient(250deg, rgba(246, 200, 95, 0.08), transparent 32%),
                var(--bg);
            color: var(--text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }
        main {
            width: min(760px, 100%);
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
            background: var(--panel);
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.38);
        }
        header {
            padding: 28px;
            border-bottom: 1px solid var(--line);
            background: var(--panel-2);
        }
        h1 {
            font-size: 28px;
            letter-spacing: 0;
        }
        header p {
            margin-top: 8px;
            color: var(--muted);
            line-height: 1.5;
        }
        form, .content {
            display: grid;
            gap: 16px;
            padding: 28px;
        }
        label {
            display: grid;
            gap: 8px;
            color: var(--muted);
            font-size: 14px;
        }
        input {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: #0f141d;
            color: var(--text);
            padding: 12px 13px;
            font-family: "Cascadia Mono", Consolas, monospace;
            font-size: 14px;
        }
        input:focus {
            border-color: var(--accent);
            outline: 2px solid rgba(79, 209, 197, 0.18);
        }
        button {
            width: fit-content;
            border: 0;
            border-radius: 6px;
            background: var(--accent);
            color: #061413;
            cursor: pointer;
            font-weight: 800;
            padding: 11px 14px;
        }
        .preview, .message, .flag {
            border-radius: 6px;
            padding: 14px;
            line-height: 1.5;
        }
        .preview {
            border: 1px solid var(--line);
            background: #0f141d;
            color: var(--muted);
            overflow-wrap: anywhere;
            font-family: "Cascadia Mono", Consolas, monospace;
        }
        .error {
            border: 1px solid rgba(255, 107, 107, 0.45);
            background: rgba(255, 107, 107, 0.1);
            color: #ffd2d2;
        }
        .hint {
            border: 1px solid rgba(246, 200, 95, 0.45);
            background: rgba(246, 200, 95, 0.1);
            color: #ffe6a8;
        }
        .flag {
            border: 1px solid rgba(79, 209, 197, 0.45);
            background: rgba(79, 209, 197, 0.1);
            color: #c8fff8;
            font-family: "Cascadia Mono", Consolas, monospace;
            font-weight: 800;
            overflow-wrap: anywhere;
        }
    </style>
</head>
<body>
    <main>
        <header>
            <h1>Support Preview Console</h1>
            <p>Agents can preview one safe ticket expression before it is attached to the support queue.</p>
        </header>

        <form method="POST" id="ticketForm" autocomplete="off">
            <label>
                Ticket expression
                <input name="payload" id="payloadInput" value="<?php echo htmlspecialchars($payload, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Submit a preview expression">
            </label>
            <button type="submit">Preview</button>
        </form>

        <section class="content">
            <?php if ($payload !== ''): ?>
                <div class="preview"><?php echo htmlspecialchars($decoded, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="message error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($hint !== ''): ?>
                <div class="message hint"><?php echo htmlspecialchars($hint, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($solved): ?>
                <div class="flag">FLAG: 0xV01D{constructor_chain_preview_xss}</div>
            <?php endif; ?>
        </section>
    </main>

    <?php if ($canRun): ?>
    <script>
    (function () {
        const expression = <?php echo json_encode($decoded, JSON_UNESCAPED_SLASHES); ?>;
        const proof = <?php echo json_encode($proofToken); ?>;

        try {
            setTimeout(expression, 0);

            const body = new URLSearchParams();
            body.set('proof', proof);

            fetch(window.location.pathname, {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: body.toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.ok) {
                    window.location.href = window.location.pathname;
                }
            });
        } catch (e) {
            console.log('Preview rejected by the browser runtime.');
        }
    })();
    </script>
    <?php endif; ?>

    
</body>
</html>
