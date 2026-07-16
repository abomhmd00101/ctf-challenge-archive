<?php
declare(strict_types=1);

$baseDocumentPath = __DIR__ . '/intake_modules/runtime/cache';
$trustedForwardedFor = '2130706433';
$requestedDocument = $_GET['url'] ?? null;
$documentPreview = null;
$documentError = null;
$requestedLabel = null;
$forwardedFor = readForwardedForHeader();
$hasInternalGateway = hash_equals($trustedForwardedFor, $forwardedFor ?? '');

if ($requestedDocument !== null) {
    $rawUrlValue = extractRawQueryValue('url', $_SERVER['QUERY_STRING'] ?? '');
    $requestedDocument = trim((string) $requestedDocument);
    $requestedLabel = $rawUrlValue ?? $requestedDocument;

    $blockedWrappers = [
        'php://',
        'data://',
        'expect://',
        'zip://',
        'phar://',
        'http://',
        'https://',
    ];

    $lowerDocument = strtolower($requestedDocument);
    foreach ($blockedWrappers as $wrapper) {
        if (substr($lowerDocument, 0, strlen($wrapper)) === $wrapper) {
            $documentError = 'Remote document sources are disabled.';
            break;
        }
    }

    if ($documentError === null && strpos($requestedDocument, "\0") !== false) {
        $documentError = 'Invalid document source.';
    }

    if ($documentError === null) {
        $decodedDocument = urldecode($requestedDocument);
        $candidate = $baseDocumentPath . '/' . $decodedDocument;
        $resolvedCandidate = realpath($candidate);
        $resolvedBase = realpath($baseDocumentPath);

        if ($resolvedCandidate !== false && is_file($resolvedCandidate) && is_readable($resolvedCandidate)) {
            $outsideDocumentStore = $resolvedBase === false || !pathIsInside($resolvedCandidate, $resolvedBase);

            if ($outsideDocumentStore && !$hasInternalGateway) {
                $documentError = 'Archived staff files require an internal gateway fingerprint.';
            } else {
                $documentPreview = file_get_contents($resolvedCandidate);
            }
        } else {
            $documentError = 'Document source not found.';
        }
    }
}

function extractRawQueryValue(string $name, string $query): ?string
{
    foreach (explode('&', $query) as $part) {
        if ($part === '') {
            continue;
        }

        $pieces = explode('=', $part, 2);
        $key = str_replace('+', ' ', $pieces[0]);
        if (urldecode($key) === $name) {
            return $pieces[1] ?? '';
        }
    }

    return null;
}

function readForwardedForHeader(): ?string
{
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    foreach ($headers as $name => $value) {
        $normalizedName = strtolower(str_replace('-', '_', (string) $name));
        if ($normalizedName === 'x_forwarded_for') {
            return trim((string) $value);
        }
    }

    if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return trim((string) $_SERVER['HTTP_X_FORWARDED_FOR']);
    }

    return null;
}

function pathIsInside(string $path, string $base): bool
{
    $normalizedPath = str_replace('\\', '/', $path);
    $normalizedBase = rtrim(str_replace('\\', '/', $base), '/') . '/';

    return str_starts_with($normalizedPath, $normalizedBase);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IntakeDesk - Referral File Portal</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f5f7f8;
            --panel: #ffffff;
            --panel-soft: #eef3f4;
            --line: #d7e0e3;
            --text: #172225;
            --muted: #5f7075;
            --accent: #0f7a6f;
            --accent-soft: #dff3ef;
            --warn: #a64818;
            --shadow: 0 10px 30px rgba(23, 34, 37, 0.08);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: var(--bg);
            color: var(--text);
        }

        .shell {
            width: min(1080px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
        }

        .brand {
            display: grid;
            gap: 4px;
        }

        .brand span {
            color: var(--muted);
            font-size: 14px;
        }

        h1,
        h2,
        p {
            margin: 0;
        }

        h1 {
            font-size: 28px;
            letter-spacing: 0;
        }

        h2 {
            font-size: 18px;
            margin-bottom: 14px;
        }

        p {
            color: var(--muted);
            line-height: 1.55;
        }

        .badge {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--panel);
            color: var(--muted);
            padding: 9px 12px;
            white-space: nowrap;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }

        .stat,
        .panel {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--panel);
            box-shadow: var(--shadow);
        }

        .stat {
            padding: 16px;
        }

        .stat strong {
            display: block;
            margin-top: 8px;
            font-size: 28px;
        }

        .workspace {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(300px, 0.65fr);
            gap: 18px;
        }

        .panel {
            padding: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            color: var(--muted);
            font-weight: 600;
            text-align: left;
            padding: 0 10px 10px 0;
        }

        td {
            border-top: 1px solid var(--line);
            padding: 13px 10px 13px 0;
        }

        .status {
            display: inline-flex;
            align-items: center;
            min-height: 26px;
            border-radius: 8px;
            background: var(--accent-soft);
            color: var(--accent);
            padding: 3px 8px;
            font-weight: 700;
        }

        .documents {
            display: grid;
            gap: 10px;
        }

        .document {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--panel-soft);
            padding: 12px;
        }

        .document strong {
            display: block;
            margin-bottom: 4px;
        }

        code,
        pre {
            font-family: "Cascadia Code", Consolas, monospace;
        }

        code {
            font-size: 13px;
        }

        pre {
            overflow: auto;
            max-height: 420px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #11191b;
            color: #e5fff8;
            padding: 14px;
            line-height: 1.55;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .preview {
            grid-column: 1 / -1;
        }

        .error {
            color: var(--warn);
            font-weight: 700;
        }

        @media (max-width: 820px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .summary,
            .workspace {
                grid-template-columns: 1fr;
            }

            .badge {
                white-space: normal;
            }

            th:nth-child(3),
            td:nth-child(3) {
                display: none;
            }
        }
    </style>
</head>
<body>
<main class="shell">
    <section class="topbar">
        <!-- legacy document preview source: ?url=forms/referral-status.txt -->
        <div class="brand">
            <h1>IntakeDesk</h1>
            <span>Referral file portal for Northstar Care partners</span>
        </div>
        <div class="badge">partner access: <strong>standard</strong></div>
    </section>

    <section class="summary" aria-label="Intake summary">
        <div class="stat">
            <p>New referrals</p>
            <strong>18</strong>
        </div>
        <div class="stat">
            <p>Waiting callback</p>
            <strong>6</strong>
        </div>
        <div class="stat">
            <p>Forms reviewed</p>
            <strong>41</strong>
        </div>
    </section>

    <section class="workspace">
        <div class="panel">
            <h2>Today&apos;s Intake Queue</h2>
            <table>
                <thead>
                <tr>
                    <th>Case</th>
                    <th>Department</th>
                    <th>Assigned</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>RF-1048</td>
                    <td>Cardiology</td>
                    <td>R. Hale</td>
                    <td><span class="status">Ready</span></td>
                </tr>
                <tr>
                    <td>RF-1051</td>
                    <td>Imaging</td>
                    <td>M. Cruz</td>
                    <td><span class="status">Review</span></td>
                </tr>
                <tr>
                    <td>RF-1057</td>
                    <td>Primary Care</td>
                    <td>A. Stone</td>
                    <td><span class="status">Open</span></td>
                </tr>
                <tr>
                    <td>RF-1060</td>
                    <td>Billing</td>
                    <td>S. Karim</td>
                    <td><span class="status">Queued</span></td>
                </tr>
                </tbody>
            </table>
        </div>

        <aside class="panel">
            <h2>Shared Documents</h2>
            <div class="documents">
                <div class="document">
                    <strong>Referral status cache</strong>
                    <code>forms/referral-status.txt</code>
                </div>
                <div class="document">
                    <strong>Partner checklist</strong>
                    <code>forms/partner-checklist.txt</code>
                </div>
                <div class="document">
                    <strong>Network contacts</strong>
                    <code>forms/network-contacts.txt</code>
                </div>
            </div>
        </aside>

        <?php if ($requestedDocument !== null): ?>
            <div class="panel preview">
                <h2>Document Preview</h2>
                <p>Loaded source: <code><?= htmlspecialchars($requestedLabel ?? '') ?></code></p>
                <?php if ($documentError !== null): ?>
                    <p class="error"><?= htmlspecialchars($documentError) ?></p>
                <?php else: ?>
                    <pre><?= htmlspecialchars((string) $documentPreview, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
