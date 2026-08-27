<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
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
        <?= e($pageTitle ?? 'Plant Not Found') ?>
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap"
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

    </style>

</head>


<body class="font-body min-h-screen flex items-center justify-center px-5">

<div class="w-full max-w-md">

    <div
        class="bg-white border border-[#E4E0D2] rounded-3xl shadow-sm p-8 text-center"
    >

        <div
            class="w-16 h-16 mx-auto rounded-full bg-[#EFF4EF] flex items-center justify-center mb-5"
        >

            <i
                data-lucide="leaf"
                class="text-[#6E8F5C]"
                style="width:30px;height:30px"
            ></i>

        </div>


        <p
            class="text-xs uppercase tracking-widest text-[#6E8F5C] mb-2"
        >
            Adopt a Plant Program
        </p>


        <h1
            class="font-display text-3xl text-[#223529]"
        >
            <?= e($pageTitle ?? 'Plant Not Found') ?>
        </h1>


        <p
            class="text-sm text-[#6B766F] leading-6 mt-3"
        >
            <?= e(
                $errorMessage ??
                'The requested plant record could not be found.'
            ) ?>
        </p>


        <a
            href="/"
            class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 rounded-xl bg-[#2F6B4F] text-white text-sm font-semibold hover:bg-[#255A41] transition"
        >

            <i
                data-lucide="arrow-left"
                style="width:16px;height:16px"
            ></i>

            Back to Home

        </a>

    </div>

</div>


<script>

if (window.lucide) {
    lucide.createIcons();
}

</script>

</body>

</html>