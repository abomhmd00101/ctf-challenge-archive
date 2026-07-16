<?php

require_once __DIR__ . '/lib.php';

require_login();

$role = (string) $_SESSION['role'];
$isAdmin = $role === 'admin';

if (!$isAdmin) {
    http_response_code(403);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - SecureVault</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #3f8f87 0%, #3f5971 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 680px;
            text-align: center;
        }
        h1 {
            color: #222;
            margin-bottom: 16px;
        }
        .flag {
            background: #15191f;
            color: #dff7ea;
            border-radius: 6px;
            padding: 18px;
            margin: 20px 0;
            font-family: Consolas, Monaco, monospace;
            font-weight: 700;
            word-break: break-all;
        }
        p {
            color: #4d5860;
            line-height: 1.6;
        }
        a {
            display: inline-block;
            background: #2f7d78;
            color: white;
            padding: 11px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($isAdmin): ?>
            <h1>Admin Access Granted</h1>
            <p>The vault accepted your current role.</p>
            <div class="flag"><?php echo escape_html(FLAG); ?></div>
        <?php else: ?>
            <h1>Access Denied</h1>
            <p>Your current role is <?php echo escape_html($role); ?>.</p>
        <?php endif; ?>

        <a href="welcome.php">Back</a>
    </div>
</body>
</html>
