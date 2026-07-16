<?php

http_response_code(404);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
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
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        h1 {
            font-size: 76px;
            color: #2f7d78;
            margin-bottom: 20px;
        }
        h2 {
            color: #222;
            margin-bottom: 15px;
            font-size: 24px;
        }
        p {
            color: #5e6871;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        a {
            display: inline-block;
            background: #2f7d78;
            color: white;
            padding: 12px 30px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>Page Not Found</h2>
        <p>The requested route does not exist.</p>
        <a href="index.php">Back to login</a>
    </div>
    <!--
    sometimes paths are not written as they appear...
    think in segments, not full routes

    /thjslfgblkf/jdfj546j/kjfhgstnjkn4/users.txt
    -->
</body>
</html>
