<?php

require_once __DIR__ . '/lib.php';

require_login();

$userId = (int) $_SESSION['user_id'];
$username = (string) $_SESSION['username'];
$role = (string) $_SESSION['role'];
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - SecureVault</title>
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
            max-width: 640px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #222;
            margin-bottom: 10px;
        }
        .user-info {
            background: #f3f7f8;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 24px;
        }
        .user-info p {
            color: #4d5860;
            margin-bottom: 10px;
        }
        .message {
            background: #e8f7ee;
            color: #1e6b3c;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 18px;
        }
        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
        }
        a {
            background: #2f7d78;
            color: white;
            padding: 11px 14px;
            border-radius: 6px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
        }
        a.secondary {
            background: #596775;
        }
        a.danger {
            background: #9b3d3d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SecureVault</h1>
            <p>You have successfully logged in.</p>
        </div>

        <?php if ($message !== ''): ?>
            <div class="message"><?php echo escape_html($message); ?></div>
        <?php endif; ?>

        <div class="user-info">
            <p>User ID: <strong><?php echo escape_html((string) $userId); ?></strong></p>
            <p>Username: <strong><?php echo escape_html($username); ?></strong></p>
            <p>Current role: <strong><?php echo escape_html($role); ?></strong></p>
        </div>

        <div class="actions">
            <a href="profile.php?id=<?php echo escape_html((string) $userId); ?>">Profile</a>
            <a href="admin.php" class="secondary">Admin path</a>
            <a href="logout.php" class="danger">Logout</a>
        </div>
    </div>
</body>
</html>
