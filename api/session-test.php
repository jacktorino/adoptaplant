<?php

declare(strict_types=1);

require_once __DIR__ . '/../auth.php';

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'session_id' => session_id(),

    'session_cookie' =>
        $_COOKIE[session_name()] ?? null,

    'admin_logged_in' =>
        $_SESSION['admin_logged_in'] ?? null,

    'admin_id' =>
        $_SESSION['admin_id'] ?? null,

    'admin_username' =>
        $_SESSION['admin_username'] ?? null,

    'is_admin_logged_in' =>
        is_admin_logged_in(),

    'session' =>
        $_SESSION,

], JSON_PRETTY_PRINT);

exit;