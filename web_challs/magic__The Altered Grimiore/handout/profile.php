<?php

require_once __DIR__ . '/lib.php';

require_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) $_SESSION['user_id'];
$profile = find_user_by_id($id);

if ($profile === null) {
    http_response_code(404);
    exit('Profile not found');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - SecureVault</title>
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
            max-width: 620px;
        }
        h1 {
            color: #222;
            margin-bottom: 18px;
        }
        .row {
            background: #f3f7f8;
            border-radius: 6px;
            padding: 14px;
            margin-bottom: 12px;
        }
        label {
            display: block;
            color: #4d5860;
            font-weight: 600;
            margin-bottom: 8px;
        }
        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #cfd8df;
            border-radius: 6px;
        }
        button, a {
            display: inline-block;
            border: 0;
            background: #2f7d78;
            color: white;
            padding: 11px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
        }
        a {
            background: #596775;
            margin-left: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Profile</h1>

        <div class="row">
            <strong>ID:</strong> <?php echo escape_html((string) $profile['id']); ?><br>
            <strong>Username:</strong> <?php echo escape_html($profile['username']); ?><br>
            <strong>Role:</strong> <?php echo escape_html($profile['role']); ?>
        </div>

        <form method="POST" action="update_role.php">
            <input type="hidden" name="id" value="<?php echo escape_html((string) $profile['id']); ?>">
            <div class="row">
                <label for="role">Role sync value</label>
                <input id="role" name="role" value="<?php echo escape_html($profile['role']); ?>">
            </div>
            <button type="submit">Save</button>
            <a href="welcome.php">Back</a>
        </form>
    </div>
</body>
</html>
