<?php

const USERS_FILE = __DIR__ . '/thjslfgblkf/jdfj546j/kjfhgstnjkn4/users.txt';
const FLAG = 'V01D{magic_sha256_idor_admin_takeover}';

function start_challenge_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function redirect_to(string $path): never
{
    header('Location: ' . $path);
    exit();
}

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function load_users(): array
{
    $rows = file(USERS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $users = [];

    foreach ($rows as $row) {
        $parts = explode(':', trim($row), 4);

        if (count($parts) !== 4) {
            continue;
        }

        [$id, $username, $passwordHash, $role] = $parts;

        $users[] = [
            'id' => (int) $id,
            'username' => $username,
            'password_hash' => $passwordHash,
            'role' => $role,
        ];
    }

    return $users;
}

function save_users(array $users): void
{
    $rows = [];

    foreach ($users as $user) {
        $rows[] = implode(':', [
            (string) $user['id'],
            $user['username'],
            $user['password_hash'],
            $user['role'],
        ]);
    }

    file_put_contents(USERS_FILE, implode(PHP_EOL, $rows) . PHP_EOL, LOCK_EX);
}

function find_user_by_username(string $username): ?array
{
    foreach (load_users() as $user) {
        if ($user['username'] === $username) {
            return $user;
        }
    }

    return null;
}

function find_user_by_id(int $id): ?array
{
    foreach (load_users() as $user) {
        if ($user['id'] === $id) {
            return $user;
        }
    }

    return null;
}

function update_user_role(int $id, string $role): ?array
{
    $users = load_users();
    $updatedUser = null;

    foreach ($users as &$user) {
        if ($user['id'] === $id) {
            $user['role'] = $role;
            $updatedUser = $user;
            break;
        }
    }

    unset($user);

    if ($updatedUser === null) {
        return null;
    }

    save_users($users);
    return $updatedUser;
}

function require_login(): void
{
    start_challenge_session();

    if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role'])) {
        redirect_to('index.php');
    }
}
