<?php

require_once __DIR__ . '/lib.php';

require_login();

$id = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : 0;
$role = strtolower(trim((string) ($_REQUEST['role'] ?? 'user')));

if (!in_array($role, ['user', 'admin'], true)) {
    http_response_code(400);
    exit('Invalid role');
}

$updatedUser = update_user_role($id, $role);

if ($updatedUser === null) {
    http_response_code(404);
    exit('User not found');
}

if ($updatedUser['id'] === (int) $_SESSION['user_id']) {
    $_SESSION['role'] = $updatedUser['role'];
}

$_SESSION['message'] = 'Profile role updated.';
redirect_to('profile.php?id=' . $updatedUser['id']);
