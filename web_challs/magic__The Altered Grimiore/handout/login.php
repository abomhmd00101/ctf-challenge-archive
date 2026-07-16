<?php

require_once __DIR__ . '/lib.php';

start_challenge_session();

if (!isset($_POST['username'], $_POST['password'])) {
    redirect_to('index.php');
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$user = find_user_by_username($username);

if ($user === null) {
    $_SESSION['error'] = 'User not found!';
    redirect_to('index.php');
}

$submittedHash = hash('sha256', $password);

if ($submittedHash == $user['password_hash']) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    redirect_to('welcome.php');
}

$_SESSION['error'] = 'Wrong password!';
redirect_to('index.php');
