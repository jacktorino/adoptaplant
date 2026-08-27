<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';


/*
|--------------------------------------------------------------------------
| Get Plant ID
|--------------------------------------------------------------------------
|
| QR code opens:
|
| https://adoptaplant.uvbeams.com/plant.php?id=9
|
*/

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);


/*
|--------------------------------------------------------------------------
| Validate Plant ID
|--------------------------------------------------------------------------
*/

if ($id === false || $id === null || $id <= 0) {

    http_response_code(404);

    $pageTitle = 'Plant Not Found';

    $errorMessage = 'No valid plant ID was provided.';

    $errorFile = __DIR__ . '/plant-error.php';

    if (is_file($errorFile)) {
        require $errorFile;
    } else {
        echo 'Plant not found.';
    }

    exit;
}


/*
|--------------------------------------------------------------------------
| Find Plant
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            campus,
            scientific_name,
            common_name,
            description,
            uses,
            assigned_unit,
            assigned_personnel,
            remarks,
            image
        FROM plants
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([
        $id
    ]);

    $plant = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (Throwable $e) {

    error_log(
        'Public plant page error: ' .
        $e->getMessage() .
        ' in ' .
        $e->getFile() .
        ':' .
        $e->getLine()
    );

    http_response_code(500);

    $pageTitle = 'Unable to Load Plant';

    $errorMessage =
        'We were unable to retrieve this plant record.';

    $errorFile = __DIR__ . '/plant-error.php';

    if (is_file($errorFile)) {
        require $errorFile;
    } else {
        echo 'Unable to load plant information.';
    }

    exit;
}


/*
|--------------------------------------------------------------------------
| Plant Not Found
|--------------------------------------------------------------------------
*/

if (!$plant) {

    http_response_code(404);

    $pageTitle = 'Plant Not Found';

    $errorMessage =
        'No plant record was found for ID ' .
        $id .
        '.';

    $errorFile = __DIR__ . '/plant-error.php';

    if (is_file($errorFile)) {
        require $errorFile;
    } else {
        echo 'Plant not found.';
    }

    exit;
}


/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}


/*
|--------------------------------------------------------------------------
| Page Data
|--------------------------------------------------------------------------
*/

$plantId = (int) ($plant['id'] ?? 0);

$commonName =
    trim((string) ($plant['common_name'] ?? ''));

$scientificName =
    trim((string) ($plant['scientific_name'] ?? ''));

$campus =
    trim((string) ($plant['campus'] ?? ''));

$description =
    trim((string) ($plant['description'] ?? ''));

$uses =
    trim((string) ($plant['uses'] ?? ''));

$assignedUnit =
    trim((string) ($plant['assigned_unit'] ?? ''));

$assignedPersonnel =
    trim((string) ($plant['assigned_personnel'] ?? ''));

$remarks =
    trim((string) ($plant['remarks'] ?? ''));

$image =
    trim((string) ($plant['image'] ?? ''));


/*
|--------------------------------------------------------------------------
| Plant Code
|--------------------------------------------------------------------------
|
| Since your current database does not contain a "code" column,
| we use the plant ID as the public plant code.
|
| Example:
| ID 9 becomes PLANT-0009
|
*/

$plantCode = sprintf(
    'PLANT-%04d',
    $plantId
);


/*
|--------------------------------------------------------------------------
| Page Title
|--------------------------------------------------------------------------
*/

$pageTitle =
    $commonName !== ''
        ? $commonName . ' — Adopt a Plant Program'
        : 'Plant ' . $plantCode . ' — Adopt a Plant Program';

?>
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title><?= e($pageTitle) ?></title>


    <!-- Tailwind -->

    <script src="https://cdn.tailwindcss.com"></script>


    <!-- Lucide -->

    <script src="https://unpkg.com/lucide@latest"></script>


    <!-- Fonts -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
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

        ::selection {
            background: #CFE3D6;
        }

        [data-lucide] {
            display: inline-block;
        }

    </style>

</head>


<body class="font-body text-[#223529]">


<div class="min-h-screen">


    <!-- Header -->

    <header class="bg-[#2F6B4F] text-white">

        <div class="max-w-5xl mx-auto px-5 py-6">

            <div class="flex items-center gap-4">

                <div
                    class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center"
                >

                    <i
                        data-lucide="leaf"
                        style="width:24px;height:24px"
                    ></i>

                </div>


                <div>

                    <p
                        class="font-tag text-[9px] uppercase tracking-[0.18em] text-[#CFE3D6]"
                    >
                        Campus Grounds & Facilities
                    </p>


                    <h1 class="font-display text-2xl">
                        Adopt a Plant Program
                    </h1>

                </div>

            </div>

        </div>

    </header>


    <!-- Main -->

    <main class="max-w-5xl mx-auto px-5 py-8">


        <!-- Plant Card -->

        <div
            class="bg-white border border-[#E4E0D2] rounded-3xl shadow-sm overflow-hidden"
        >


            <!-- Image -->

            <?php if ($image !== ''): ?>

                <div class="w-full bg-[#EFF4EF]">

                    <img
                        src="<?= e($image) ?>"
                        alt="<?= e($commonName ?: 'Plant') ?>"
                        class="w-full max-h-[420px] object-cover"
                        onerror="this.parentElement.style.display='none'"
                    >

                </div>

            <?php endif; ?>


            <div class="p-6 md:p-8">


                <!-- Labels -->

                <div class="flex flex-wrap items-center gap-2 mb-5">

                    <span
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#EFF4EF] text-[#2F6B4F]"
                    >

                        <i
                            data-lucide="leaf"
                            style="width:14px;height:14px"
                        ></i>

                        <span
                            class="font-tag text-[9px] uppercase tracking-wider"
                        >
                            Adopt a Plant Program
                        </span>

                    </span>


                    <span
                        class="inline-flex items-center px-3 py-1.5 rounded-full bg-[#F7F6F0] text-[#48697A] font-tag text-[10px]"
                    >
                        <?= e($plantCode) ?>
                    </span>

                </div>


                <!-- Name -->

                <h2
                    class="font-display text-3xl md:text-4xl text-[#223529]"
                >

                    <?= e(
                        $commonName !== ''
                            ? $commonName
                            : 'Unnamed Plant'
                    ) ?>

                </h2>


                <?php if ($scientificName !== ''): ?>

                    <p
                        class="text-base md:text-lg italic text-[#6E8F5C] mt-2"
                    >
                        <?= e($scientificName) ?>
                    </p>

                <?php endif; ?>


                <!-- Details -->

                <div class="grid md:grid-cols-2 gap-4 mt-8">


                    <!-- Campus -->

                    <?php if ($campus !== ''): ?>

                        <div
                            class="rounded-2xl bg-[#F7F6F0] border border-[#E4E0D2] p-4"
                        >

                            <div class="flex items-center gap-2 mb-2">

                                <i
                                    data-lucide="map-pin"
                                    class="text-[#2F6B4F]"
                                    style="width:17px;height:17px"
                                ></i>

                                <span
                                    class="font-tag text-[9px] uppercase tracking-wider text-[#6B766F]"
                                >
                                    Campus
                                </span>

                            </div>

                            <p class="text-sm font-semibold">
                                <?= e($campus) ?>
                            </p>

                        </div>

                    <?php endif; ?>


                    <!-- Assigned Unit -->

                    <?php if ($assignedUnit !== ''): ?>

                        <div
                            class="rounded-2xl bg-[#F7F6F0] border border-[#E4E0D2] p-4"
                        >

                            <div class="flex items-center gap-2 mb-2">

                                <i
                                    data-lucide="building-2"
                                    class="text-[#2F6B4F]"
                                    style="width:17px;height:17px"
                                ></i>

                                <span
                                    class="font-tag text-[9px] uppercase tracking-wider text-[#6B766F]"
                                >
                                    Assigned Unit
                                </span>

                            </div>

                            <p class="text-sm font-semibold">
                                <?= e($assignedUnit) ?>
                            </p>

                        </div>

                    <?php endif; ?>


                    <!-- Caregiver -->

                    <?php if ($assignedPersonnel !== ''): ?>

                        <div
                            class="rounded-2xl bg-[#F7F6F0] border border-[#E4E0D2] p-4"
                        >

                            <div class="flex items-center gap-2 mb-2">

                                <i
                                    data-lucide="user"
                                    class="text-[#2F6B4F]"
                                    style="width:17px;height:17px"
                                ></i>

                                <span
                                    class="font-tag text-[9px] uppercase tracking-wider text-[#6B766F]"
                                >
                                    Plant Caretaker
                                </span>

                            </div>

                            <p class="text-sm font-semibold">
                                <?= e($assignedPersonnel) ?>
                            </p>

                        </div>

                    <?php endif; ?>


                    <!-- Plant Code -->

                    <div
                        class="rounded-2xl bg-[#F7F6F0] border border-[#E4E0D2] p-4"
                    >

                        <div class="flex items-center gap-2 mb-2">

                            <i
                                data-lucide="qr-code"
                                class="text-[#2F6B4F]"
                                style="width:17px;height:17px"
                            ></i>

                            <span
                                class="font-tag text-[9px] uppercase tracking-wider text-[#6B766F]"
                            >
                                Plant Code
                            </span>

                        </div>

                        <p
                            class="font-tag text-sm font-semibold text-[#2F6B4F]"
                        >
                            <?= e($plantCode) ?>
                        </p>

                    </div>

                </div>


                <!-- Description -->

                <?php if ($description !== ''): ?>

                    <section class="mt-8">

                        <h3
                            class="font-display text-xl text-[#223529] mb-2"
                        >
                            About This Plant
                        </h3>

                        <p
                            class="text-sm leading-7 text-[#5E6962] whitespace-pre-line"
                        >
                            <?= e($description) ?>
                        </p>

                    </section>

                <?php endif; ?>


                <!-- Uses -->

                <?php if ($uses !== ''): ?>

                    <section class="mt-7">

                        <h3
                            class="font-display text-xl text-[#223529] mb-2"
                        >
                            Uses
                        </h3>

                        <p
                            class="text-sm leading-7 text-[#5E6962] whitespace-pre-line"
                        >
                            <?= e($uses) ?>
                        </p>

                    </section>

                <?php endif; ?>


                <!-- Remarks -->

                <?php if ($remarks !== ''): ?>

                    <section class="mt-7">

                        <h3
                            class="font-display text-xl text-[#223529] mb-2"
                        >
                            Remarks
                        </h3>

                        <div
                            class="rounded-2xl bg-[#EFF4EF] border border-[#DCE8DF] p-4"
                        >

                            <p
                                class="text-sm leading-7 text-[#4E5B53] whitespace-pre-line"
                            >
                                <?= e($remarks) ?>
                            </p>

                        </div>

                    </section>

                <?php endif; ?>


            </div>

        </div>


        <!-- Footer -->

        <div class="text-center mt-6">

            <p
                class="font-tag text-[9px] uppercase tracking-[0.15em] text-[#9AA69C]"
            >
                Campus Plant Registry
            </p>

            <p
                class="text-xs text-[#9AA69C] mt-1"
            >
                Public Plant Record · <?= e($plantCode) ?>
            </p>

        </div>

    </main>

</div>


<script>

if (window.lucide) {
    lucide.createIcons();
}

</script>


</body>

</html>