<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';


/*
|--------------------------------------------------------------------------
| Already logged in
|--------------------------------------------------------------------------
*/

if (is_admin_logged_in()) {

    header('Location: admin.php');

    exit;
}


$error = '';


/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim(
        (string) ($_POST['username'] ?? '')
    );

    $password = (string) (
        $_POST['password'] ?? ''
    );


    if ($username === '' || $password === '') {

        $error = 'Username and password are required.';

    } else {

        try {

            /*
            |--------------------------------------------------------------------------
            | Find Admin
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                SELECT
                    id,
                    username,
                    password_hash
                FROM admins
                WHERE username = ?
                LIMIT 1
            ");

            $stmt->execute([
                $username
            ]);

            $admin = $stmt->fetch();


            /*
            |--------------------------------------------------------------------------
            | Verify Password
            |--------------------------------------------------------------------------
            */

            $passwordOk = false;

            if ($admin) {

                $passwordOk = password_verify(
                    $password,
                    $admin['password_hash']
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Login Success
            |--------------------------------------------------------------------------
            */

            if ($admin && $passwordOk) {

                session_regenerate_id(true);

                $_SESSION['admin_logged_in'] = true;

                $_SESSION['admin_id'] =
                    (int) $admin['id'];

                $_SESSION['admin_username'] =
                    $admin['username'];


                /*
                | Save the session.
                */

                session_write_close();


                header('Location: admin.php');

                exit;
            }


            /*
            |--------------------------------------------------------------------------
            | Login Failed
            |--------------------------------------------------------------------------
            */

            $error =
                'Incorrect username or password.';

        } catch (Throwable $e) {

            error_log(
                'Admin login error: ' .
                $e->getMessage()
            );

            $error =
                'Unable to process login. Please try again.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Admin Login — Campus Plant Care Records
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap"
        rel="stylesheet"
    >

    <style>

        html,
        body {
            background: #F1F0EA;
        }

        .font-display {
            font-family: 'Fraunces', serif;
        }

        .font-body {
            font-family: 'Inter', sans-serif;
        }

        .font-tag {
            font-family: 'IBM Plex Mono', monospace;
        }

    </style>

</head>

<body class="font-body min-h-screen flex items-center justify-center px-4">

<div class="w-full max-w-sm">

    <div class="flex items-center justify-center gap-2 mb-6 text-[#2F6B4F]">

        <i
            data-lucide="sprout"
            style="width:20px;height:20px"
        ></i>

        <span class="font-tag text-[11px] tracking-[0.16em] uppercase">
            Campus Grounds &amp; Facilities
        </span>

    </div>


    <div class="bg-white border border-[#E4E0D2] rounded-2xl shadow-sm px-7 py-8">

        <h1 class="font-display text-[22px] text-[#223529] mb-1">
            Admin Login
        </h1>

        <p class="font-body text-[13px] text-[#8B9A8F] mb-6">
            Sign in to manage the plant inventory.
        </p>


        <?php if ($error): ?>

            <div class="rounded-lg bg-[#FBEAE7] border border-[#F0C9C0] text-[#B5473A] text-[12.5px] px-3 py-2 mb-4">

                <?= htmlspecialchars(
                    $error,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

        <?php endif; ?>


        <form
            method="post"
            class="space-y-4"
        >

            <div>

                <label
                    class="block font-tag text-[10px] uppercase text-[#48697A] mb-1"
                >
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]"
                >

            </div>


            <div>

                <label
                    class="block font-tag text-[10px] uppercase text-[#48697A] mb-1"
                >
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]"
                >

            </div>


            <button
                type="submit"
                class="w-full mt-2 px-4 py-2.5 rounded-lg bg-[#2F6B4F] text-white text-[14px] font-semibold hover:bg-[#255A41] transition-colors cursor-pointer"
            >
                Log In
            </button>

        </form>

    </div>


    <p class="font-tag text-[10px] tracking-wide text-[#9AA69C] mt-5 text-center">
        Campus Plant Registry · Admin Access Only
    </p>

</div>


<script>

if (window.lucide) {
    lucide.createIcons();
}

</script>

</body>

</html>