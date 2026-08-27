<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Session Configuration
|--------------------------------------------------------------------------
|
| This file must be included before checking $_SESSION.
|
*/

if (session_status() !== PHP_SESSION_ACTIVE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}


/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/

function is_admin_logged_in(): bool
{
    return isset($_SESSION['admin_logged_in'])
        && $_SESSION['admin_logged_in'] === true;
}


/*
|--------------------------------------------------------------------------
| Logout Admin
|--------------------------------------------------------------------------
*/

function logout_admin(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}


/*
|--------------------------------------------------------------------------
| Require Admin Login
|--------------------------------------------------------------------------
*/

function require_admin_login(): void
{
    if (!is_admin_logged_in()) {

        /*
        | If this is an API request, return JSON.
        */

        $isApiRequest =
            str_contains(
                $_SERVER['REQUEST_URI'] ?? '',
                '/api/'
            );

        if ($isApiRequest) {

            http_response_code(401);

            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'error' => 'Unauthorized',
            ]);

            exit;
        }


        /*
        | Normal browser request.
        */

        header('Location: admin-login.php');

        exit;
    }
}