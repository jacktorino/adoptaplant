<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';

require_admin_login();

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Plant Inventory — Adopt a Plant Program</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- QRCode.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <!-- Fonts -->
    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap"
        rel="stylesheet">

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

        .qr-container img,
        .qr-container canvas {
            display: block;
            margin: 0 auto;
        }

        textarea {
            resize: vertical;
        }

        @media print {

            body * {
                visibility: hidden;
                background-color: white;
            }

            #print-area,
            #print-area * {
                visibility: visible;
            }

            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            body.printing-bulk #print-area,
            body.printing-bulk #print-area * {
                visibility: hidden;
            }

            body.printing-bulk #bulk-print-area,
            body.printing-bulk #bulk-print-area * {
                visibility: visible;
            }

            body.printing-bulk #bulk-print-area {
                display: block !important;
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

        }
    </style>

</head>


<body class="font-body text-[#223529]">

    <div class="min-h-screen">


        <!-- =====================================================
         HEADER
    ====================================================== -->

        <header class="bg-[#2F6B4F] text-white">

            <div class="max-w-7xl mx-auto px-6 py-5">

                <div class="flex items-center justify-between gap-4">

                    <div class="flex items-center gap-4">

                        <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center">

                            <i
                                data-lucide="leaf"
                                style="width:24px;height:24px"></i>

                        </div>

                        <div>

                            <h1 class="font-display text-2xl">
                                Adopt a Plant Program
                            </h1>

                            <p class="text-sm text-[#CFE3D6]">
                                Campus Plant Inventory
                            </p>

                        </div>

                    </div>


                    <div class="flex items-center gap-3">

                        <a
                            href="admin-users.php"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition text-sm font-semibold">

                            <i
                                data-lucide="users"
                                style="width:16px;height:16px"></i>

                            Admin Users

                        </a>


                        <a
                            href="admin-logout.php"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition text-sm font-semibold">

                            <i
                                data-lucide="log-out"
                                style="width:16px;height:16px"></i>

                            Logout

                        </a>

                    </div>

                </div>

            </div>

        </header>


        <!-- =====================================================
         MAIN
    ====================================================== -->

        <main class="max-w-7xl mx-auto px-6 py-8">


            <!-- PAGE TITLE -->

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

                <div>

                    <p class="font-tag text-[10px] uppercase tracking-[0.18em] text-[#6E8F5C] mb-2">
                        Administration
                    </p>

                    <h2 class="font-display text-3xl text-[#223529]">
                        Plant Records
                    </h2>

                    <p class="text-sm text-[#6B766F] mt-1">
                        Manage campus plants and their QR identification tags.
                    </p>

                </div>


                <div class="flex flex-wrap items-center gap-3">

                    <button
                        id="print-selected-btn"
                        type="button"
                        disabled
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#D9DED7] text-[#223529] text-sm font-semibold hover:bg-[#F5F7F3] transition disabled:opacity-50 disabled:cursor-not-allowed">

                        <i
                            data-lucide="printer"
                            style="width:16px;height:16px"></i>

                        Print Selected QR Codes
                        (<span id="print-selected-count">0</span>)

                    </button>


                    <button
                        id="add-plant-btn"
                        type="button"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#223529] text-white text-sm font-semibold hover:bg-[#16241C] transition">

                        <i
                            data-lucide="plus"
                            style="width:16px;height:16px"></i>

                        Add Plant

                    </button>


                    <button
                        id="refresh-btn"
                        type="button"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#2F6B4F] text-white text-sm font-semibold hover:bg-[#255A41] transition disabled:opacity-60 disabled:cursor-not-allowed">

                        <i
                            data-lucide="refresh-cw"
                            style="width:16px;height:16px"></i>

                        Refresh

                    </button>

                </div>

            </div>


            <!-- SEARCH -->

            <div class="bg-white border border-[#E4E0D2] rounded-2xl shadow-sm p-4 mb-5">

                <div class="relative">

                    <i
                        data-lucide="search"
                        class="absolute left-3 top-1/2 -translate-y-1/2 text-[#8B9A8F]"
                        style="width:18px;height:18px"></i>

                    <input
                        id="search-input"
                        type="text"
                        placeholder="Search plants by name, campus, assigned unit, or caretaker..."
                        autocomplete="off"
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-[#D9DED7] bg-[#FBFCFA] text-sm outline-none focus:ring-2 focus:ring-[#CFE3D6] focus:border-[#2F6B4F]">

                </div>

            </div>


            <!-- STATUS -->

            <div
                id="status-message"
                class="hidden mb-5 rounded-xl px-4 py-3 text-sm">
            </div>


            <!-- TABLE -->

            <div class="bg-white border border-[#E4E0D2] rounded-2xl shadow-sm overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1050px]">

                        <thead class="bg-[#F7F6F0] border-b border-[#E4E0D2]">

                            <tr>

                                <th class="text-left px-5 py-4 w-10">

                                    <input
                                        type="checkbox"
                                        id="select-all-checkbox"
                                        class="w-4 h-4 rounded border-[#D9DED7] text-[#2F6B4F] focus:ring-[#2F6B4F]"
                                        title="Select all">

                                </th>


                                <th class="text-left px-5 py-4 font-tag text-[10px] uppercase tracking-wider text-[#6B766F]">
                                    Plant
                                </th>


                                <th class="text-left px-5 py-4 font-tag text-[10px] uppercase tracking-wider text-[#6B766F]">
                                    Campus
                                </th>


                                <th class="text-left px-5 py-4 font-tag text-[10px] uppercase tracking-wider text-[#6B766F]">
                                    Assigned Unit
                                </th>


                                <th class="text-left px-5 py-4 font-tag text-[10px] uppercase tracking-wider text-[#6B766F]">
                                    Caregiver
                                </th>


                                <th class="text-right px-5 py-4 font-tag text-[10px] uppercase tracking-wider text-[#6B766F]">
                                    QR Code
                                </th>


                                <th class="text-right px-5 py-4 font-tag text-[10px] uppercase tracking-wider text-[#6B766F]">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody
                            id="plants-table"
                            class="divide-y divide-[#EEEDE7]">
                        </tbody>

                    </table>

                </div>


                <!-- EMPTY STATE -->

                <div
                    id="empty-state"
                    class="hidden py-16 text-center">

                    <div class="flex justify-center mb-4">

                        <div class="w-14 h-14 rounded-full bg-[#EFF4EF] flex items-center justify-center">

                            <i
                                data-lucide="leaf"
                                class="text-[#6E8F5C]"
                                style="width:26px;height:26px"></i>

                        </div>

                    </div>


                    <h3 class="font-display text-xl">
                        No plants found
                    </h3>


                    <p class="text-sm text-[#8B9A8F] mt-1">
                        Try another search term.
                    </p>

                </div>

            </div>

        </main>

    </div>


    <!-- =========================================================
     QR MODAL
========================================================= -->

    <div
        id="qr-modal"
        class="hidden fixed inset-0 z-50">

        <div
            id="qr-backdrop"
            class="absolute inset-0 bg-[#223529]/60 backdrop-blur-sm">
        </div>


        <div class="relative min-h-full flex items-center justify-center p-4">

            <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden">

                <div class="bg-[#2F6B4F] text-white px-6 py-5">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="font-tag text-[10px] uppercase tracking-[0.16em] text-[#CFE3D6]">
                                Plant Identification
                            </p>

                            <h2
                                id="qr-title"
                                class="font-display text-2xl mt-1">
                                QR Code
                            </h2>

                        </div>


                        <button
                            id="close-qr"
                            type="button"
                            class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center">

                            <i
                                data-lucide="x"
                                style="width:19px;height:19px"></i>

                        </button>

                    </div>

                </div>


                <div
                    id="print-area"
                    class="px-6 py-7">

                    <div class="text-center">

                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#EFF4EF] text-[#2F6B4F] mb-4">

                            <i
                                data-lucide="leaf"
                                style="width:14px;height:14px"></i>

                            <span class="font-tag text-[9px] uppercase tracking-wider">
                                Adopt a Plant Program
                            </span>

                        </div>


                        <div
                            id="qr-code"
                            class="qr-container flex justify-center items-center bg-white min-h-[260px]">
                        </div>


                        <div class="mt-5">

                            <p class="font-tag text-[9px] uppercase tracking-[0.15em] text-[#8B9A8F]">
                                QR Code Value
                            </p>

                            <p
                                id="qr-value"
                                class="font-tag text-sm font-semibold text-[#2F6B4F] mt-1 break-all">
                            </p>

                        </div>


                        <h3
                            id="qr-common-name"
                            class="font-display text-xl mt-4 text-[#223529]">
                        </h3>


                        <p
                            id="qr-scientific-name"
                            class="text-sm italic text-[#6E8F5C] mt-1">
                        </p>


                        <p class="text-xs text-[#8B9A8F] mt-5 max-w-xs mx-auto">
                            Scan this QR code to view the public plant record.
                        </p>

                    </div>

                </div>


                <div class="px-6 pb-6">

                    <div class="grid grid-cols-2 gap-3">

                        <button
                            id="download-qr"
                            type="button"
                            class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl border border-[#D9DED7] text-[#2F6B4F] text-sm font-semibold hover:bg-[#F5F7F3] transition">

                            <i
                                data-lucide="download"
                                style="width:16px;height:16px"></i>

                            Download

                        </button>


                        <button
                            id="print-qr"
                            type="button"
                            class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#2F6B4F] text-white text-sm font-semibold hover:bg-[#255A41] transition">

                            <i
                                data-lucide="printer"
                                style="width:16px;height:16px"></i>

                            Print

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- BULK QR PRINT AREA -->

    <div
        id="bulk-print-area"
        style="display:none;">
    </div>


    <!-- =========================================================
     PLANT FORM MODAL
========================================================= -->

    <div
        id="plant-form-modal"
        class="hidden fixed inset-0 z-50">

        <div
            id="plant-form-backdrop"
            class="absolute inset-0 bg-[#223529]/60 backdrop-blur-sm">
        </div>


        <div class="relative min-h-full flex items-center justify-center p-4">

            <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden">

                <!-- FORM HEADER -->

                <div class="bg-[#2F6B4F] text-white px-6 py-5">

                    <div class="flex items-start justify-between">

                        <div>

                            <p class="font-tag text-[10px] uppercase tracking-[0.16em] text-[#CFE3D6]">
                                Plant Record
                            </p>

                            <h2
                                id="plant-form-title"
                                class="font-display text-2xl mt-1">
                                Add Plant
                            </h2>

                        </div>


                        <button
                            id="close-plant-form"
                            type="button"
                            class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center">

                            <i
                                data-lucide="x"
                                style="width:19px;height:19px"></i>

                        </button>

                    </div>

                </div>


                <!-- FORM -->

                <form
                    id="plant-form"
                    class="px-6 py-6 space-y-5 max-h-[75vh] overflow-y-auto">

                    <input
                        type="hidden"
                        id="plant-id"
                        value="">


                    <div
                        id="plant-form-error"
                        class="hidden rounded-lg bg-[#FBEAE7] border border-[#F0C9C0] text-[#B5473A] text-[12.5px] px-3 py-2">
                    </div>


                    <!-- BASIC INFORMATION -->

                    <div>

                        <p class="font-tag text-[10px] uppercase tracking-[0.15em] text-[#6E8F5C] mb-3">
                            Basic Information
                        </p>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">


                            <!-- COMMON NAME -->

                            <div class="md:col-span-2">

                                <label class="block font-tag text-[10px] uppercase text-[#48697A] mb-1">
                                    Common Name
                                </label>

                                <input
                                    id="plant-common-name"
                                    type="text"
                                    required
                                    class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]">

                            </div>


                            <!-- SCIENTIFIC NAME -->

                            <div class="md:col-span-2">

                                <label class="block font-tag text-[10px] uppercase text-[#48697A] mb-1">
                                    Scientific Name
                                </label>

                                <input
                                    id="plant-scientific-name"
                                    type="text"
                                    class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] italic text-[#223529] focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]">

                            </div>


                            <!-- DESCRIPTION -->

                            <div class="md:col-span-2">

                                <label class="block font-tag text-[10px] uppercase text-[#48697A] mb-1">
                                    Description
                                </label>

                                <textarea
                                    id="plant-description"
                                    rows="4"
                                    placeholder="Enter a brief description of the plant..."
                                    class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]"></textarea>

                            </div>


                            <!-- USES -->

                            <div class="md:col-span-2">

                                <label class="block font-tag text-[10px] uppercase text-[#48697A] mb-1">
                                    Uses
                                </label>

                                <textarea
                                    id="plant-uses"
                                    rows="4"
                                    placeholder="Enter the common uses, benefits, or purposes of the plant..."
                                    class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]"></textarea>

                            </div>


                            <!-- CAMPUS -->

                            <div>

                                <label class="block font-tag text-[10px] uppercase text-[#48697A] mb-1">
                                    Campus
                                </label>

                                <select
                                    id="plant-campus"
                                    class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] bg-white focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]">

                                    <option value="">
                                        Select Campus
                                    </option>

                                </select>

                            </div>


                            <!-- ASSIGNED UNIT -->

                            <div>

                                <label class="block font-tag text-[10px] uppercase text-[#48697A] mb-1">
                                    Assigned Unit
                                </label>

                                <select
                                    id="plant-assigned-unit"
                                    class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] bg-white focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]">

                                    <option value="">
                                        Select Assigned Unit
                                    </option>

                                </select>

                            </div>


                            <!-- CARETAKER -->

                            <div class="md:col-span-2">

                                <label class="block font-tag text-[10px] uppercase text-[#48697A] mb-1">
                                    Plant Caretaker
                                </label>

                                <input
                                    id="plant-assigned-personnel"
                                    type="text"
                                    placeholder="Enter the person responsible for this plant"
                                    class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]">

                            </div>

                        </div>

                    </div>


                    <!-- IMAGE -->

                    <div>

                        <p class="font-tag text-[10px] uppercase tracking-[0.15em] text-[#6E8F5C] mb-3">
                            Plant Image
                        </p>


                        <div class="border border-[#DCD8C8] rounded-xl p-4 bg-[#FBFCFA]">

                            <div class="flex flex-wrap gap-3">


                                <!-- UPLOAD -->

                                <label
                                    for="plant-image-file"
                                    class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#2F6B4F] text-white text-sm font-semibold hover:bg-[#255A41] transition">

                                    <i
                                        data-lucide="upload"
                                        style="width:16px;height:16px"></i>

                                    Upload Image

                                </label>


                                <!-- CAMERA -->

                                <button
                                    type="button"
                                    id="capture-image-btn"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-[#D9DED7] text-[#223529] text-sm font-semibold hover:bg-[#F5F7F3] transition">

                                    <i
                                        data-lucide="camera"
                                        style="width:16px;height:16px"></i>

                                    Capture Image

                                </button>


                                <input
                                    type="file"
                                    id="plant-image-file"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="hidden">

                            </div>


                            <p class="text-xs text-[#8B9A8F] mt-3">
                                JPG, PNG or WEBP. Maximum 5 MB.
                            </p>


                            <!-- PREVIEW -->

                            <div
                                id="plant-image-preview"
                                class="hidden mt-4">

                                <div class="relative inline-block">

                                    <img
                                        id="plant-image-preview-img"
                                        src=""
                                        alt="Plant preview"
                                        class="w-48 h-48 object-cover rounded-xl border border-[#D9DED7]">

                                    <button
                                        type="button"
                                        id="remove-plant-image"
                                        class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-[#B5473A] text-white flex items-center justify-center shadow">

                                        <i
                                            data-lucide="x"
                                            style="width:15px;height:15px"></i>

                                    </button>

                                </div>

                            </div>


                            <!-- STORED IMAGE PATH -->

                            <input
                                type="hidden"
                                id="plant-image"
                                value="">

                        </div>

                    </div>


                    <!-- BUTTONS -->

                    <div class="flex items-center gap-3 pt-2">

                        <button
                            type="submit"
                            id="plant-form-submit"
                            class="flex-1 px-4 py-2.5 rounded-lg bg-[#2F6B4F] text-white text-sm font-semibold hover:bg-[#255A41] transition disabled:opacity-60">

                            Save Plant

                        </button>


                        <button
                            type="button"
                            id="cancel-plant-form"
                            class="px-4 py-2.5 rounded-lg border border-[#D9DED7] text-[#223529] text-sm font-semibold hover:bg-[#F5F7F3] transition">

                            Cancel

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <script>
        /* ============================================================
   CONFIGURATION
============================================================ */

        const API_BASE =
            "api/plants.php";

        const PUBLIC_PLANT_URL = "http://172.16.41.5:8080/plant /plant.php"
        //"https://adoptaplant.uvbeams.com/plant.php";


        /* ============================================================
           UNIT AND CAMPUS DATA
        ============================================================ */

        const DEPTS = [
            "CAHS",
            "CAS",
            "CBA",
            "CCJE",
            "COED",
            "CETA",
            "COME",
            "GLS"
        ];

        const OFFICES = [
            "CPAD",
            "QMSO",
            "FMD",
            "ICTD",
            "FAD",
            "HRD",
            "CRI",
            "COMEX",
            "IAD",
            "SASC",
            "ARC",
            "ACD",
            "DPIA",
            "IQA",
            "CIE",
            "CPARC"
        ];

        const ACAD_SUPPORT = [
            "SRMD",
            "SSD",
            "CPAD",
            "CTESD"
        ];

        const SATELLITES = [
            "Main Campus",
            "Pardo Campus",
            "Compostela Campus",
            "Minglanilla Campus",
            "Toledo Campus",
            "Dalaguete Campus"
        ];

        const UNIT_GROUPS = [

            {
                label: "Academic Departments",
                options: DEPTS
            },

            {
                label: "Administrative Offices",
                options: OFFICES
            },

            {
                label: "Academic Support",
                options: ACAD_SUPPORT
            }

        ];


        /* ============================================================
           STATE
        ============================================================ */

        let plants = [];

        let selectedPlant = null;

        let selectedImageFile = null;

        const selectedPlantIds =
            new Set();


        /* ============================================================
           ELEMENTS
        ============================================================ */

        const table =
            document.getElementById(
                "plants-table"
            );

        const emptyState =
            document.getElementById(
                "empty-state"
            );

        const searchInput =
            document.getElementById(
                "search-input"
            );

        const refreshButton =
            document.getElementById(
                "refresh-btn"
            );

        const statusMessage =
            document.getElementById(
                "status-message"
            );

        const qrModal =
            document.getElementById(
                "qr-modal"
            );

        const qrCodeContainer =
            document.getElementById(
                "qr-code"
            );

        const qrValue =
            document.getElementById(
                "qr-value"
            );

        const qrTitle =
            document.getElementById(
                "qr-title"
            );

        const qrCommonName =
            document.getElementById(
                "qr-common-name"
            );

        const qrScientificName =
            document.getElementById(
                "qr-scientific-name"
            );

        const selectAllCheckbox =
            document.getElementById(
                "select-all-checkbox"
            );

        const printSelectedButton =
            document.getElementById(
                "print-selected-btn"
            );

        const printSelectedCount =
            document.getElementById(
                "print-selected-count"
            );

        const bulkPrintArea =
            document.getElementById(
                "bulk-print-area"
            );


        /* ============================================================
           FORM ELEMENTS
        ============================================================ */

        const plantFormModal =
            document.getElementById(
                "plant-form-modal"
            );

        const plantForm =
            document.getElementById(
                "plant-form"
            );

        const plantFormTitle =
            document.getElementById(
                "plant-form-title"
            );

        const plantFormError =
            document.getElementById(
                "plant-form-error"
            );

        const plantFormSubmit =
            document.getElementById(
                "plant-form-submit"
            );

        const plantIdField =
            document.getElementById(
                "plant-id"
            );

        const plantCommonNameField =
            document.getElementById(
                "plant-common-name"
            );

        const plantScientificNameField =
            document.getElementById(
                "plant-scientific-name"
            );

        const plantDescriptionField =
            document.getElementById(
                "plant-description"
            );

        const plantUsesField =
            document.getElementById(
                "plant-uses"
            );

        const plantCampusField =
            document.getElementById(
                "plant-campus"
            );

        const plantAssignedUnitField =
            document.getElementById(
                "plant-assigned-unit"
            );

        const plantAssignedPersonnelField =
            document.getElementById(
                "plant-assigned-personnel"
            );

        const plantImageField =
            document.getElementById(
                "plant-image"
            );

        const plantImageFile =
            document.getElementById(
                "plant-image-file"
            );

        const captureImageButton =
            document.getElementById(
                "capture-image-btn"
            );

        const plantImagePreview =
            document.getElementById(
                "plant-image-preview"
            );

        const plantImagePreviewImg =
            document.getElementById(
                "plant-image-preview-img"
            );

        const removePlantImageButton =
            document.getElementById(
                "remove-plant-image"
            );


        /* ============================================================
           API REQUEST
        ============================================================ */

        async function apiRequest(
            method,
            options = {}
        ) {

            const {
                id,
                body
            } = options;

            const url =
                id !== undefined &&
                id !== null ?
                `${API_BASE}?id=${encodeURIComponent(id)}` :
                API_BASE;

            const requestOptions = {

                method,

                credentials: "same-origin",

                headers: {
                    "Accept": "application/json"
                }

            };

            if (body !== undefined) {

                if (body instanceof FormData) {

                    requestOptions.body =
                        body;

                } else {

                    requestOptions.headers[
                            "Content-Type"
                        ] =
                        "application/json";

                    requestOptions.body =
                        JSON.stringify(body);

                }

            }

            let response;

            try {

                response =
                    await fetch(
                        url,
                        requestOptions
                    );

            } catch (error) {

                console.error(
                    error
                );

                throw new Error(
                    "Unable to connect to the plant API."
                );

            }

            const text =
                await response.text();

            let data = {};

            try {

                data =
                    text ?
                    JSON.parse(text) : {};

            } catch (error) {

                console.error(
                    "Invalid JSON:",
                    text
                );

                throw new Error(
                    `The server returned an invalid response (${response.status}).`
                );

            }

            if (!response.ok) {

                if (
                    response.status === 401
                ) {

                    throw new Error(
                        "Your admin session has expired. Please log in again."
                    );

                }

                throw new Error(
                    data.error ||
                    `Request failed (${response.status}).`
                );

            }

            return data;

        }


        /* ============================================================
           STATUS
        ============================================================ */

        function showStatus(
            message,
            type = "success"
        ) {

            statusMessage.className =
                "mb-5 rounded-xl px-4 py-3 text-sm";

            if (
                type === "error"
            ) {

                statusMessage.classList.add(
                    "bg-red-50",
                    "text-red-700",
                    "border",
                    "border-red-200"
                );

            } else {

                statusMessage.classList.add(
                    "bg-green-50",
                    "text-green-700",
                    "border",
                    "border-green-200"
                );

            }

            statusMessage.textContent =
                message;

            statusMessage.classList.remove(
                "hidden"
            );

            window.setTimeout(
                () => {

                    statusMessage.classList.add(
                        "hidden"
                    );

                },
                4000
            );

        }


        /* ============================================================
           ESCAPE HTML
        ============================================================ */

        function escapeHtml(value) {

            if (
                value === null ||
                value === undefined
            ) {

                return "";

            }

            return String(value)
                .replaceAll(
                    "&",
                    "&amp;"
                )
                .replaceAll(
                    "<",
                    "&lt;"
                )
                .replaceAll(
                    ">",
                    "&gt;"
                )
                .replaceAll(
                    '"',
                    "&quot;"
                )
                .replaceAll(
                    "'",
                    "&#039;"
                );

        }


        /* ============================================================
           OPTIONS
        ============================================================ */

        function populateCampusOptions() {

            plantCampusField.innerHTML = `
        <option value="">
            Select Campus
        </option>
    `;

            SATELLITES.forEach(
                campus => {

                    const option =
                        document.createElement(
                            "option"
                        );

                    option.value =
                        campus;

                    option.textContent =
                        campus;

                    plantCampusField.appendChild(
                        option
                    );

                }
            );

        }


        function populateAssignedUnitOptions() {

            plantAssignedUnitField.innerHTML = `
        <option value="">
            Select Assigned Unit
        </option>
    `;

            UNIT_GROUPS.forEach(
                group => {

                    const optgroup =
                        document.createElement(
                            "optgroup"
                        );

                    optgroup.label =
                        group.label;

                    group.options.forEach(
                        unit => {

                            const option =
                                document.createElement(
                                    "option"
                                );

                            option.value =
                                unit;

                            option.textContent =
                                unit;

                            optgroup.appendChild(
                                option
                            );

                        }
                    );

                    plantAssignedUnitField.appendChild(
                        optgroup
                    );

                }
            );

        }


        function ensureSelectValue(
            select,
            value
        ) {

            if (!value) {

                select.value = "";

                return;

            }

            const existingOption =
                Array.from(
                    select.options
                ).find(
                    option =>
                    option.value === value
                );

            if (!existingOption) {

                const option =
                    document.createElement(
                        "option"
                    );

                option.value =
                    value;

                option.textContent =
                    `${value} (Existing Value)`;

                select.appendChild(
                    option
                );

            }

            select.value =
                value;

        }


        /* ============================================================
           LOADING
        ============================================================ */

        function showLoadingState() {

            table.innerHTML = `

        <tr>

            <td
                colspan="7"
                class="px-5 py-12 text-center">

                <div class="flex justify-center">

                    <i
                        data-lucide="loader-2"
                        class="animate-spin text-[#6E8F5C]"
                        style="width:24px;height:24px">
                    </i>

                </div>

                <p class="text-sm text-[#8B9A8F] mt-3">
                    Loading plant records...
                </p>

            </td>

        </tr>

    `;

            emptyState.classList.add(
                "hidden"
            );

            lucide.createIcons();

        }


        /* ============================================================
           ERROR STATE
        ============================================================ */

        function showErrorState(
            message
        ) {

            table.innerHTML = `

        <tr>

            <td
                colspan="7"
                class="px-5 py-12 text-center">

                <i
                    data-lucide="alert-triangle"
                    class="mx-auto text-[#B5473A]"
                    style="width:28px;height:28px">
                </i>

                <p class="font-semibold text-[#223529] mt-3">
                    Failed to load plants
                </p>

                <p class="text-sm text-[#8B9A8F] mt-1">
                    ${escapeHtml(message)}
                </p>

                <button
                    type="button"
                    onclick="loadPlants()"
                    class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2F6B4F] text-white text-sm font-semibold hover:bg-[#255A41] transition">

                    Try Again

                </button>

            </td>

        </tr>

    `;

            emptyState.classList.add(
                "hidden"
            );

            lucide.createIcons();

        }


        /* ============================================================
           LOAD PLANTS
        ============================================================ */

        async function loadPlants() {

            showLoadingState();

            try {

                const response =
                    await apiRequest(
                        "GET"
                    );

                if (
                    Array.isArray(response)
                ) {

                    plants =
                        response;

                } else if (
                    response &&
                    Array.isArray(
                        response.plants
                    )
                ) {

                    plants =
                        response.plants;

                } else {

                    throw new Error(
                        response?.error ||
                        "The plants API did not return a valid list."
                    );

                }

                const currentIds =
                    new Set(
                        plants.map(
                            plant =>
                            Number(plant.id)
                        )
                    );

                Array.from(
                    selectedPlantIds
                ).forEach(
                    id => {

                        if (
                            !currentIds.has(id)
                        ) {

                            selectedPlantIds.delete(
                                id
                            );

                        }

                    }
                );

                renderPlants();

            } catch (error) {

                console.error(
                    error
                );

                plants = [];

                showErrorState(
                    error instanceof Error ?
                    error.message :
                    "Unable to load plant records."
                );

            }

        }


        /* ============================================================
           SEARCH
        ============================================================ */

        function getFilteredPlants() {

            const search =
                searchInput.value
                .trim()
                .toLowerCase();

            return plants.filter(
                plant => {

                    const searchable = [

                            plant.commonName,
                            plant.scientificName,
                            plant.description,
                            plant.uses,
                            plant.campus,
                            plant.assignedUnit,
                            plant.assignedPersonnel

                        ]
                        .filter(Boolean)
                        .join(" ")
                        .toLowerCase();

                    return searchable.includes(
                        search
                    );

                }
            );

        }


        /* ============================================================
           SELECTION
        ============================================================ */

        function togglePlantSelection(
            plantId,
            checked
        ) {

            const id =
                Number(plantId);

            if (checked) {

                selectedPlantIds.add(
                    id
                );

            } else {

                selectedPlantIds.delete(
                    id
                );

            }

            updateSelectionControls(
                getFilteredPlants()
            );

        }


        function updateSelectionControls(
            filteredPlants
        ) {

            printSelectedCount.textContent =
                String(
                    selectedPlantIds.size
                );

            printSelectedButton.disabled =
                selectedPlantIds.size === 0;

            if (!selectAllCheckbox) {
                return;
            }

            if (
                filteredPlants.length === 0
            ) {

                selectAllCheckbox.checked =
                    false;

                selectAllCheckbox.indeterminate =
                    false;

                return;

            }

            const selectedVisibleCount =
                filteredPlants.filter(
                    plant =>
                    selectedPlantIds.has(
                        Number(plant.id)
                    )
                ).length;

            selectAllCheckbox.checked =
                selectedVisibleCount ===
                filteredPlants.length;

            selectAllCheckbox.indeterminate =
                selectedVisibleCount > 0 &&
                selectedVisibleCount <
                filteredPlants.length;

        }


        selectAllCheckbox.addEventListener(
            "change",
            event => {

                const checked =
                    event.target.checked;

                const filteredPlants =
                    getFilteredPlants();

                filteredPlants.forEach(
                    plant => {

                        const id =
                            Number(plant.id);

                        if (checked) {

                            selectedPlantIds.add(
                                id
                            );

                        } else {

                            selectedPlantIds.delete(
                                id
                            );

                        }

                    }
                );

                renderPlants();

            }
        );


        /* ============================================================
           RENDER
        ============================================================ */

        function renderPlants() {

            const filtered =
                getFilteredPlants();

            if (
                filtered.length === 0
            ) {

                table.innerHTML = "";

                emptyState.classList.remove(
                    "hidden"
                );

                lucide.createIcons();

                updateSelectionControls(
                    filtered
                );

                return;

            }

            emptyState.classList.add(
                "hidden"
            );

            table.innerHTML =
                filtered
                .map(
                    plant => {

                        const plantId =
                            Number(
                                plant.id
                            );

                        const isChecked =
                            selectedPlantIds.has(
                                plantId
                            );

                        let image;

                        if (
                            plant.image
                        ) {

                            image = `

                            <img
                                src="${escapeHtml(plant.image)}"
                                alt="${escapeHtml(plant.commonName || "Plant")}"
                                class="w-12 h-12 object-cover rounded-xl border border-[#E4E0D2]"
                                onerror="this.onerror=null;this.src='';this.style.display='none';">

                        `;

                        } else {

                            image = `

                            <div class="w-12 h-12 rounded-xl bg-[#EFF4EF] flex items-center justify-center">

                                <i
                                    data-lucide="leaf"
                                    class="text-[#6E8F5C]"
                                    style="width:20px;height:20px">
                                </i>

                            </div>

                        `;

                        }

                        return `

                        <tr class="hover:bg-[#FBFCFA] transition">

                            <td class="px-5 py-4">

                                <input
                                    type="checkbox"
                                    class="w-4 h-4 rounded border-[#D9DED7] text-[#2F6B4F] focus:ring-[#2F6B4F]"
                                    ${isChecked ? "checked" : ""}
                                    onchange="togglePlantSelection(${plantId}, this.checked)">

                            </td>


                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    ${image}

                                    <div>

                                        <p class="font-semibold text-sm text-[#223529]">

                                            ${escapeHtml(
                                                plant.commonName ||
                                                "Unnamed Plant"
                                            )}

                                        </p>

                                        <p class="text-xs italic text-[#8B9A8F] mt-0.5">

                                            ${escapeHtml(
                                                plant.scientificName ||
                                                ""
                                            )}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            <td class="px-5 py-4">

                                <span class="text-sm text-[#4E5B53]">

                                    ${escapeHtml(
                                        plant.campus ||
                                        "—"
                                    )}

                                </span>

                            </td>


                            <td class="px-5 py-4">

                                <span class="text-sm text-[#4E5B53]">

                                    ${escapeHtml(
                                        plant.assignedUnit ||
                                        "—"
                                    )}

                                </span>

                            </td>


                            <td class="px-5 py-4">

                                <span class="text-sm text-[#4E5B53]">

                                    ${escapeHtml(
                                        plant.assignedPersonnel ||
                                        "—"
                                    )}

                                </span>

                            </td>


                            <td class="px-5 py-4 text-right">

                                <button
                                    type="button"
                                    onclick="openQrModal(${plantId})"
                                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#2F6B4F] text-white text-xs font-semibold hover:bg-[#255A41] transition">

                                    <i
                                        data-lucide="qr-code"
                                        style="width:15px;height:15px">
                                    </i>

                                    View QR

                                </button>

                            </td>


                            <td class="px-5 py-4 text-right">

                                <div class="inline-flex items-center gap-2">

                                    <button
                                        type="button"
                                        onclick="openEditModal(${plantId})"
                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-[#D9DED7] text-[#223529] text-xs font-semibold hover:bg-[#F5F7F3] transition">

                                        <i
                                            data-lucide="pencil"
                                            style="width:14px;height:14px">
                                        </i>

                                        Edit

                                    </button>


                                    <button
                                        type="button"
                                        onclick="confirmDeletePlant(${plantId})"
                                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-[#F0C9C0] text-[#B5473A] text-xs font-semibold hover:bg-[#FBEAE7] transition">

                                        <i
                                            data-lucide="trash-2"
                                            style="width:14px;height:14px">
                                        </i>

                                        Delete

                                    </button>

                                </div>

                            </td>

                        </tr>

                    `;

                    }
                )
                .join("");

            lucide.createIcons();

            updateSelectionControls(
                filtered
            );

        }


        /* ============================================================
           QR MODAL
        ============================================================ */

        function openQrModal(
            plantId
        ) {

            selectedPlant =
                plants.find(
                    plant =>
                    Number(plant.id) ===
                    Number(plantId)
                );

            if (!selectedPlant) {

                showStatus(
                    "Plant record could not be found.",
                    "error"
                );

                return;

            }

            const qrText =
                `${PUBLIC_PLANT_URL}?id=${encodeURIComponent(selectedPlant.id)}`;

            qrTitle.textContent =
                `Plant #${selectedPlant.id}`;

            qrValue.textContent =
                qrText;

            qrCommonName.textContent =
                selectedPlant.commonName ||
                "Plant";

            qrScientificName.textContent =
                selectedPlant.scientificName ||
                "";

            qrCodeContainer.innerHTML =
                "";

            new QRCode(
                qrCodeContainer, {
                    text: qrText,
                    width: 250,
                    height: 250,
                    colorDark: "#223529",
                    colorLight: "#FFFFFF",
                    correctLevel: QRCode.CorrectLevel.H
                }
            );

            qrModal.classList.remove(
                "hidden"
            );

            document.body.classList.add(
                "overflow-hidden"
            );

            lucide.createIcons();

        }


        function closeQrModal() {

            qrModal.classList.add(
                "hidden"
            );

            document.body.classList.remove(
                "overflow-hidden"
            );

            selectedPlant = null;

        }


        document
            .getElementById("close-qr")
            .addEventListener(
                "click",
                closeQrModal
            );


        document
            .getElementById("qr-backdrop")
            .addEventListener(
                "click",
                closeQrModal
            );


        /* ============================================================
           DOWNLOAD QR
        ============================================================ */

        document
            .getElementById("download-qr")
            .addEventListener(
                "click",
                () => {

                    if (!selectedPlant) {
                        return;
                    }

                    const canvas =
                        qrCodeContainer.querySelector(
                            "canvas"
                        );

                    const image =
                        qrCodeContainer.querySelector(
                            "img"
                        );

                    let dataUrl =
                        null;

                    if (canvas) {

                        dataUrl =
                            canvas.toDataURL(
                                "image/png"
                            );

                    } else if (image) {

                        dataUrl =
                            image.src;

                    }

                    if (!dataUrl) {

                        showStatus(
                            "QR code is not ready yet.",
                            "error"
                        );

                        return;

                    }

                    const link =
                        document.createElement(
                            "a"
                        );

                    link.href =
                        dataUrl;

                    link.download =
                        `plant-qr-${selectedPlant.id}.png`;

                    document.body.appendChild(
                        link
                    );

                    link.click();

                    link.remove();

                }
            );


        /* ============================================================
           PRINT SINGLE QR
        ============================================================ */

        document
            .getElementById("print-qr")
            .addEventListener(
                "click",
                () => {

                    if (!selectedPlant) {
                        return;
                    }

                    window.print();

                }
            );


        /* ============================================================
           BULK PRINT
        ============================================================ */

        async function printSelectedQrCodes() {

            const selected =
                plants.filter(
                    plant =>
                    selectedPlantIds.has(
                        Number(plant.id)
                    )
                );

            if (
                selected.length === 0
            ) {

                showStatus(
                    "Select at least one plant to print.",
                    "error"
                );

                return;

            }

            bulkPrintArea.innerHTML =
                "";

            const grid =
                document.createElement(
                    "div"
                );

            grid.style.display =
                "grid";

            grid.style.gridTemplateColumns =
                "repeat(3, 1fr)";

            grid.style.gap =
                "28px";

            grid.style.padding =
                "24px";


            selected.forEach(
                plant => {

                    const card =
                        document.createElement(
                            "div"
                        );

                    card.style.textAlign =
                        "center";

                    card.style.breakInside =
                        "avoid";

                    card.style.pageBreakInside =
                        "avoid";


                    const qrHolder =
                        document.createElement(
                            "div"
                        );

                    qrHolder.style.display =
                        "flex";

                    qrHolder.style.justifyContent =
                        "center";


                    const caretakerLabel =
                        document.createElement(
                            "p"
                        );

                    caretakerLabel.style.marginTop =
                        "8px";

                    caretakerLabel.style.fontSize =
                        "13px";

                    caretakerLabel.style.fontWeight =
                        "600";

                    caretakerLabel.style.fontFamily =
                        "Inter, sans-serif";

                    caretakerLabel.style.color =
                        "#223529";

                    caretakerLabel.textContent =
                        plant.assignedPersonnel ||
                        "Unassigned";


                    card.appendChild(
                        qrHolder
                    );

                    card.appendChild(
                        caretakerLabel
                    );

                    grid.appendChild(
                        card
                    );


                    const qrText =
                        `${PUBLIC_PLANT_URL}?id=${encodeURIComponent(plant.id)}`;


                    new QRCode(
                        qrHolder, {
                            text: qrText,
                            width: 160,
                            height: 160,
                            colorDark: "#223529",
                            colorLight: "#FFFFFF",
                            correctLevel: QRCode.CorrectLevel.H
                        }
                    );

                }
            );


            bulkPrintArea.appendChild(
                grid
            );

            document.body.classList.add(
                "printing-bulk"
            );


            await new Promise(
                resolve =>
                window.setTimeout(
                    resolve,
                    150
                )
            );


            window.print();


            document.body.classList.remove(
                "printing-bulk"
            );

            bulkPrintArea.innerHTML =
                "";

        }


        printSelectedButton.addEventListener(
            "click",
            printSelectedQrCodes
        );


        /* ============================================================
           IMAGE PREVIEW
        ============================================================ */

        function showImagePreview(
            src
        ) {

            if (!src) {

                plantImagePreview.classList.add(
                    "hidden"
                );

                plantImagePreviewImg.src =
                    "";

                return;

            }

            plantImagePreviewImg.src =
                src;

            plantImagePreview.classList.remove(
                "hidden"
            );

            lucide.createIcons();

        }


        function clearImageSelection() {

            selectedImageFile =
                null;

            plantImageFile.value =
                "";

            plantImageField.value =
                "";

            plantImagePreview.classList.add(
                "hidden"
            );

            plantImagePreviewImg.src =
                "";

        }


        plantImageFile.addEventListener(
            "change",
            event => {

                const file =
                    event.target.files?.[0];

                if (!file) {
                    return;
                }

                if (
                    !file.type.startsWith(
                        "image/"
                    )
                ) {

                    showStatus(
                        "Please select a valid image file.",
                        "error"
                    );

                    plantImageFile.value =
                        "";

                    return;

                }

                if (
                    file.size >
                    5 * 1024 * 1024
                ) {

                    showStatus(
                        "Image must be 5 MB or smaller.",
                        "error"
                    );

                    plantImageFile.value =
                        "";

                    return;

                }

                selectedImageFile =
                    file;

                const reader =
                    new FileReader();

                reader.onload =
                    event => {

                        showImagePreview(
                            event.target.result
                        );

                    };

                reader.readAsDataURL(
                    file
                );

            }
        );


        /* ============================================================
           REMOVE IMAGE
        ============================================================ */

        removePlantImageButton.addEventListener(
            "click",
            () => {

                clearImageSelection();

            }
        );


        /* ============================================================
           CAMERA
        ============================================================ */

        captureImageButton.addEventListener(
            "click",
            async () => {

                if (
                    !navigator.mediaDevices ||
                    !navigator.mediaDevices.getUserMedia
                ) {

                    showStatus(
                        "Camera capture is not supported on this device/browser.",
                        "error"
                    );

                    return;

                }


                let stream = null;


                try {

                    stream =
                        await navigator.mediaDevices.getUserMedia({

                            video: {
                                facingMode: {
                                    ideal: "environment"
                                }
                            }

                        });


                    const cameraModal =
                        document.createElement(
                            "div"
                        );

                    cameraModal.className =
                        "fixed inset-0 z-[70] bg-[#223529]/80 backdrop-blur-sm flex items-center justify-center p-4";


                    cameraModal.innerHTML = `

                <div class="w-full max-w-lg bg-white rounded-3xl overflow-hidden shadow-2xl">

                    <div class="bg-[#2F6B4F] text-white px-5 py-4 flex items-center justify-between">

                        <div>

                            <p class="font-tag text-[10px] uppercase tracking-wider text-[#CFE3D6]">
                                Camera
                            </p>

                            <h3 class="font-display text-xl">
                                Capture Plant Image
                            </h3>

                        </div>


                        <button
                            type="button"
                            id="close-camera"
                            class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center">

                            <i
                                data-lucide="x"
                                style="width:18px;height:18px">
                            </i>

                        </button>

                    </div>


                    <div class="p-5">

                        <div class="bg-black rounded-2xl overflow-hidden">

                            <video
                                id="camera-video"
                                autoplay
                                playsinline
                                muted
                                class="w-full aspect-video object-cover">
                            </video>

                        </div>


                        <button
                            type="button"
                            id="take-photo"
                            class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#2F6B4F] text-white text-sm font-semibold hover:bg-[#255A41] transition">

                            <i
                                data-lucide="camera"
                                style="width:18px;height:18px">
                            </i>

                            Take Photo

                        </button>

                    </div>

                </div>

            `;


                    document.body.appendChild(
                        cameraModal
                    );


                    const video =
                        cameraModal.querySelector(
                            "#camera-video"
                        );

                    video.srcObject =
                        stream;


                    const closeCamera =
                        () => {

                            if (stream) {

                                stream
                                    .getTracks()
                                    .forEach(
                                        track =>
                                        track.stop()
                                    );

                            }

                            cameraModal.remove();

                        };


                    cameraModal
                        .querySelector(
                            "#close-camera"
                        )
                        .addEventListener(
                            "click",
                            closeCamera
                        );


                    cameraModal
                        .querySelector(
                            "#take-photo"
                        )
                        .addEventListener(
                            "click",
                            () => {

                                if (
                                    !video.videoWidth ||
                                    !video.videoHeight
                                ) {

                                    showStatus(
                                        "Camera is not ready yet.",
                                        "error"
                                    );

                                    return;

                                }


                                const canvas =
                                    document.createElement(
                                        "canvas"
                                    );


                                canvas.width =
                                    video.videoWidth;

                                canvas.height =
                                    video.videoHeight;


                                const context =
                                    canvas.getContext(
                                        "2d"
                                    );


                                context.drawImage(
                                    video,
                                    0,
                                    0,
                                    canvas.width,
                                    canvas.height
                                );


                                canvas.toBlob(
                                    blob => {

                                        if (!blob) {

                                            showStatus(
                                                "Unable to capture image.",
                                                "error"
                                            );

                                            return;

                                        }


                                        selectedImageFile =
                                            new File(
                                                [
                                                    blob
                                                ],
                                                `plant-${Date.now()}.jpg`, {
                                                    type: "image/jpeg"
                                                }
                                            );


                                        showImagePreview(
                                            canvas.toDataURL(
                                                "image/jpeg",
                                                0.9
                                            )
                                        );


                                        closeCamera();

                                    },
                                    "image/jpeg",
                                    0.9
                                );

                            }
                        );


                    lucide.createIcons();

                } catch (error) {

                    console.error(
                        "Camera error:",
                        error
                    );


                    if (stream) {

                        stream
                            .getTracks()
                            .forEach(
                                track =>
                                track.stop()
                            );

                    }


                    showStatus(
                        "Unable to access the camera. Please allow camera permission.",
                        "error"
                    );

                }

            }
        );


        /* ============================================================
           FORM RESET
        ============================================================ */

        function resetPlantForm() {

            plantForm.reset();

            plantIdField.value =
                "";

            plantDescriptionField.value =
                "";

            plantUsesField.value =
                "";

            clearImageSelection();

            plantFormError.classList.add(
                "hidden"
            );

            plantFormError.textContent =
                "";

        }


        /* ============================================================
           FORM MODAL
        ============================================================ */

        function openPlantFormModal() {

            plantFormModal.classList.remove(
                "hidden"
            );

            document.body.classList.add(
                "overflow-hidden"
            );

            lucide.createIcons();

        }


        function closePlantFormModal() {

            plantFormModal.classList.add(
                "hidden"
            );

            document.body.classList.remove(
                "overflow-hidden"
            );

            resetPlantForm();

        }


        /* ============================================================
           ADD
        ============================================================ */

        function openAddModal() {

            resetPlantForm();

            plantFormTitle.textContent =
                "Add Plant";

            plantFormSubmit.textContent =
                "Save Plant";

            openPlantFormModal();

            plantCommonNameField.focus();

        }


        /* ============================================================
           EDIT
        ============================================================ */

        function openEditModal(
            plantId
        ) {

            const plant =
                plants.find(
                    p =>
                    Number(p.id) ===
                    Number(plantId)
                );

            if (!plant) {

                showStatus(
                    "Plant record could not be found.",
                    "error"
                );

                return;

            }


            resetPlantForm();


            plantFormTitle.textContent =
                "Edit Plant";

            plantFormSubmit.textContent =
                "Update Plant";


            plantIdField.value =
                plant.id;


            plantCommonNameField.value =
                plant.commonName || "";


            plantScientificNameField.value =
                plant.scientificName || "";


            plantDescriptionField.value =
                plant.description || "";


            plantUsesField.value =
                plant.uses || "";


            ensureSelectValue(
                plantCampusField,
                plant.campus || ""
            );


            ensureSelectValue(
                plantAssignedUnitField,
                plant.assignedUnit || ""
            );


            plantAssignedPersonnelField.value =
                plant.assignedPersonnel || "";


            plantImageField.value =
                plant.image || "";


            if (
                plant.image
            ) {

                showImagePreview(
                    plant.image
                );

            }


            openPlantFormModal();

            plantCommonNameField.focus();

        }


        /* ============================================================
           FORM BUTTONS
        ============================================================ */

        document
            .getElementById(
                "add-plant-btn"
            )
            .addEventListener(
                "click",
                openAddModal
            );


        document
            .getElementById(
                "close-plant-form"
            )
            .addEventListener(
                "click",
                closePlantFormModal
            );


        document
            .getElementById(
                "cancel-plant-form"
            )
            .addEventListener(
                "click",
                closePlantFormModal
            );


        document
            .getElementById(
                "plant-form-backdrop"
            )
            .addEventListener(
                "click",
                closePlantFormModal
            );


        /* ============================================================
           SAVE / UPDATE
        ============================================================ */

        plantForm.addEventListener(
            "submit",
            async event => {

                event.preventDefault();


                plantFormError.classList.add(
                    "hidden"
                );


                const commonName =
                    plantCommonNameField.value.trim();


                if (!commonName) {

                    plantFormError.textContent =
                        "Common name is required.";

                    plantFormError.classList.remove(
                        "hidden"
                    );

                    return;

                }


                const existingId =
                    plantIdField.value;


                plantFormSubmit.disabled =
                    true;

                plantFormSubmit.textContent =
                    existingId ?
                    "Updating..." :
                    "Saving...";


                try {

                    const formData =
                        new FormData();


                    formData.append(
                        "commonName",
                        commonName
                    );


                    formData.append(
                        "scientificName",
                        plantScientificNameField.value.trim()
                    );


                    formData.append(
                        "description",
                        plantDescriptionField.value.trim()
                    );


                    formData.append(
                        "uses",
                        plantUsesField.value.trim()
                    );


                    formData.append(
                        "campus",
                        plantCampusField.value.trim()
                    );


                    formData.append(
                        "assignedUnit",
                        plantAssignedUnitField.value.trim()
                    );


                    formData.append(
                        "assignedPersonnel",
                        plantAssignedPersonnelField.value.trim()
                    );


                    formData.append(
                        "existingImage",
                        plantImageField.value.trim()
                    );


                    if (
                        selectedImageFile
                    ) {

                        formData.append(
                            "image",
                            selectedImageFile
                        );

                    }


                    const response =
                        await apiRequest(
                            "POST", {
                                id: existingId ?
                                    existingId : undefined,

                                body: formData
                            }
                        );


                    showStatus(
                        existingId ?
                        "Plant updated successfully." :
                        "Plant created successfully."
                    );


                    closePlantFormModal();


                    await loadPlants();


                } catch (error) {

                    console.error(
                        "Save error:",
                        error
                    );


                    plantFormError.textContent =
                        error instanceof Error ?
                        error.message :
                        "Unable to save plant record.";


                    plantFormError.classList.remove(
                        "hidden"
                    );


                } finally {

                    plantFormSubmit.disabled =
                        false;


                    plantFormSubmit.textContent =
                        existingId ?
                        "Update Plant" :
                        "Save Plant";

                }

            }
        );


        /* ============================================================
           DELETE
        ============================================================ */

        async function confirmDeletePlant(
            plantId
        ) {

            const plant =
                plants.find(
                    p =>
                    Number(p.id) ===
                    Number(plantId)
                );


            const label =
                plant ?
                (
                    plant.commonName ||
                    `Plant #${plant.id}`
                ) :
                "this plant";


            const confirmed =
                window.confirm(
                    `Delete ${label}? This cannot be undone.`
                );


            if (!confirmed) {
                return;
            }


            try {

                await apiRequest(
                    "DELETE", {
                        id: plantId
                    }
                );


                selectedPlantIds.delete(
                    Number(plantId)
                );


                showStatus(
                    "Plant deleted successfully."
                );


                await loadPlants();


            } catch (error) {

                showStatus(
                    error instanceof Error ?
                    error.message :
                    "Unable to delete plant record.",
                    "error"
                );

            }

        }


        /* ============================================================
           SEARCH
        ============================================================ */

        searchInput.addEventListener(
            "input",
            renderPlants
        );


        /* ============================================================
           REFRESH
        ============================================================ */

        refreshButton.addEventListener(
            "click",
            async () => {

                refreshButton.disabled =
                    true;


                refreshButton.innerHTML = `

            <i
                data-lucide="loader-2"
                class="animate-spin"
                style="width:16px;height:16px">
            </i>

            Loading...

        `;


                lucide.createIcons();


                try {

                    await loadPlants();

                } finally {

                    refreshButton.disabled =
                        false;


                    refreshButton.innerHTML = `

                <i
                    data-lucide="refresh-cw"
                    style="width:16px;height:16px">
                </i>

                Refresh

            `;


                    lucide.createIcons();

                }

            }
        );


        /* ============================================================
           ESCAPE KEY
        ============================================================ */

        document.addEventListener(
            "keydown",
            event => {

                if (
                    event.key !==
                    "Escape"
                ) {

                    return;

                }


                if (
                    !qrModal.classList.contains(
                        "hidden"
                    )
                ) {

                    closeQrModal();

                }


                if (
                    !plantFormModal.classList.contains(
                        "hidden"
                    )
                ) {

                    closePlantFormModal();

                }

            }
        );


        /* ============================================================
           INITIALIZE
        ============================================================ */

        populateCampusOptions();

        populateAssignedUnitOptions();

        lucide.createIcons();

        loadPlants();
    </script>

</body>

</html>