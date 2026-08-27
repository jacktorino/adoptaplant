<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../auth.php';

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

if (!is_admin_logged_in()) {
    http_response_code(401);

    echo json_encode([
        'error' => 'Unauthorized',
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| JSON Response
|--------------------------------------------------------------------------
*/

function json_response(mixed $data, int $status = 200): never
{
    http_response_code($status);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_PRETTY_PRINT
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Request
|--------------------------------------------------------------------------
*/

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : null;

$currentAdminId = (int) ($_SESSION['admin_id'] ?? 0);


/*
|--------------------------------------------------------------------------
| GET
|--------------------------------------------------------------------------
*/

if ($method === 'GET') {

    try {

        if ($id !== null && $id > 0) {

            $stmt = $pdo->prepare("
                SELECT id, username, created_at
                FROM admins
                WHERE id = ?
                LIMIT 1
            ");

            $stmt->execute([$id]);

            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$admin) {
                json_response([
                    'error' => 'Admin user not found.',
                ], 404);
            }

            json_response([
                'id' => (int) $admin['id'],
                'username' => $admin['username'],
                'createdAt' => $admin['created_at'] ?? null,
            ]);
        }

        $stmt = $pdo->query("
            SELECT id, username, created_at
            FROM admins
            ORDER BY id ASC
        ");

        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = array_map(
            static function (array $admin): array {
                return [
                    'id' => (int) $admin['id'],
                    'username' => $admin['username'],
                    'createdAt' => $admin['created_at'] ?? null,
                ];
            },
            $admins
        );

        json_response($result);
    } catch (Throwable $e) {

        error_log('Admins API GET error: ' . $e->getMessage());

        json_response([
            'error' => 'Failed to retrieve admin users.',
            'details' => $e->getMessage(),
        ], 500);
    }
}


/*
|--------------------------------------------------------------------------
| POST (create new admin user)
|--------------------------------------------------------------------------
*/

if ($method === 'POST') {

    try {

        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            json_response([
                'error' => 'Invalid JSON request.',
            ], 400);
        }

        $username = trim((string) ($input['username'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        if ($username === '' || $password === '') {
            json_response([
                'error' => 'Username and password are required.',
            ], 422);
        }

        if (strlen($password) < 8) {
            json_response([
                'error' => 'Password must be at least 8 characters long.',
            ], 422);
        }

        $check = $pdo->prepare("
            SELECT id FROM admins WHERE username = ? LIMIT 1
        ");

        $check->execute([$username]);

        if ($check->fetch()) {
            json_response([
                'error' => 'An admin with this username already exists.',
            ], 409);
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO admins (username, password_hash)
            VALUES (?, ?)
        ");

        $stmt->execute([$username, $passwordHash]);

        json_response([
            'message' => 'Admin user created successfully.',
            'id' => (int) $pdo->lastInsertId(),
        ], 201);
    } catch (Throwable $e) {

        error_log('Admins API POST error: ' . $e->getMessage());

        json_response([
            'error' => 'Failed to create admin user.',
            'details' => $e->getMessage(),
        ], 500);
    }
}


/*
|--------------------------------------------------------------------------
| PUT (update username and/or password)
|--------------------------------------------------------------------------
*/

if ($method === 'PUT') {

    if ($id === null || $id <= 0) {
        json_response([
            'error' => 'A valid admin ID is required.',
        ], 400);
    }

    try {

        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            json_response([
                'error' => 'Invalid JSON request.',
            ], 400);
        }

        $username = trim((string) ($input['username'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        if ($username === '') {
            json_response([
                'error' => 'Username is required.',
            ], 422);
        }

        if ($password !== '' && strlen($password) < 8) {
            json_response([
                'error' => 'Password must be at least 8 characters long.',
            ], 422);
        }

        $check = $pdo->prepare("
            SELECT id FROM admins WHERE id = ? LIMIT 1
        ");

        $check->execute([$id]);

        if (!$check->fetch()) {
            json_response([
                'error' => 'Admin user not found.',
            ], 404);
        }

        $dupe = $pdo->prepare("
            SELECT id FROM admins WHERE username = ? AND id != ? LIMIT 1
        ");

        $dupe->execute([$username, $id]);

        if ($dupe->fetch()) {
            json_response([
                'error' => 'Another admin already uses this username.',
            ], 409);
        }

        if ($password !== '') {

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                UPDATE admins
                SET username = ?, password_hash = ?
                WHERE id = ?
            ");

            $stmt->execute([$username, $passwordHash, $id]);
        } else {

            $stmt = $pdo->prepare("
                UPDATE admins
                SET username = ?
                WHERE id = ?
            ");

            $stmt->execute([$username, $id]);
        }

        /*
        | Keep the session username in sync if the current admin
        | edited their own account.
        */

        if ($id === $currentAdminId) {
            $_SESSION['admin_username'] = $username;
        }

        json_response([
            'message' => 'Admin user updated successfully.',
        ]);
    } catch (Throwable $e) {

        error_log('Admins API PUT error: ' . $e->getMessage());

        json_response([
            'error' => 'Failed to update admin user.',
            'details' => $e->getMessage(),
        ], 500);
    }
}


/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

if ($method === 'DELETE') {

    if ($id === null || $id <= 0) {
        json_response([
            'error' => 'A valid admin ID is required.',
        ], 400);
    }

    try {

        if ($id === $currentAdminId) {
            json_response([
                'error' => 'You cannot delete your own account while logged in.',
            ], 400);
        }

        $countStmt = $pdo->query("SELECT COUNT(*) AS c FROM admins");

        $count = (int) $countStmt->fetch(PDO::FETCH_ASSOC)['c'];

        if ($count <= 1) {
            json_response([
                'error' => 'Cannot delete the last remaining admin user.',
            ], 400);
        }

        $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");

        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            json_response([
                'error' => 'Admin user not found.',
            ], 404);
        }

        json_response([
            'message' => 'Admin user deleted successfully.',
        ]);
    } catch (Throwable $e) {

        error_log('Admins API DELETE error: ' . $e->getMessage());

        json_response([
            'error' => 'Failed to delete admin user.',
            'details' => $e->getMessage(),
        ], 500);
    }
}


json_response([
    'error' => 'Method not allowed.',
], 405);
