<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';

require_admin_login();

$currentAdminId = (int) ($_SESSION['admin_id'] ?? 0);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Users — Adopt a Plant Program</title>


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


    <!-- HEADER -->

    <header class="bg-[#2F6B4F] text-white">

        <div class="max-w-5xl mx-auto px-6 py-5">

            <div class="flex items-center justify-between gap-4">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-xl bg-white/10 flex items-center justify-center">

                        <i
                            data-lucide="shield"
                            style="width:24px;height:24px"
                        ></i>

                    </div>

                    <div>

                        <h1 class="font-display text-2xl">
                            Admin Users
                        </h1>

                        <p class="text-sm text-[#CFE3D6]">
                            Manage who can access the admin panel
                        </p>

                    </div>

                </div>

                <div class="flex items-center gap-3">

                    <a
                        href="admin.php"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition text-sm font-semibold"
                    >
                        <i
                            data-lucide="leaf"
                            style="width:16px;height:16px"
                        ></i>

                        Plants
                    </a>

                    <a
                        href="admin-logout.php"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 transition text-sm font-semibold"
                    >
                        <i
                            data-lucide="log-out"
                            style="width:16px;height:16px"
                        ></i>

                        Logout
                    </a>

                </div>

            </div>

        </div>

    </header>


    <!-- MAIN -->

    <main class="max-w-5xl mx-auto px-6 py-8">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

            <div>

                <p class="font-tag text-[10px] uppercase tracking-[0.18em] text-[#6E8F5C] mb-2">
                    Administration
                </p>

                <h2 class="font-display text-3xl text-[#223529]">
                    Admin Accounts
                </h2>

                <p class="text-sm text-[#6B766F] mt-1">
                    Create, edit, and remove administrator logins.
                </p>

            </div>

            <button
                id="add-admin-btn"
                type="button"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#223529] text-white text-sm font-semibold hover:bg-[#16241C] transition"
            >

                <i
                    data-lucide="user-plus"
                    style="width:16px;height:16px"
                ></i>

                Add Admin User

            </button>

        </div>


        <!-- STATUS -->

        <div
            id="status-message"
            class="hidden mb-5 rounded-xl px-4 py-3 text-sm"
        ></div>


        <!-- TABLE -->

        <div class="bg-white border border-[#E4E0D2] rounded-2xl shadow-sm overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[600px]">

                    <thead class="bg-[#F7F6F0] border-b border-[#E4E0D2]">

                        <tr>

                            <th class="text-left px-5 py-4 font-tag text-[10px] uppercase tracking-wider text-[#6B766F]">
                                Username
                            </th>

                            <th class="text-left px-5 py-4 font-tag text-[10px] uppercase tracking-wider text-[#6B766F]">
                                Created
                            </th>

                            <th class="text-right px-5 py-4 font-tag text-[10px] uppercase tracking-wider text-[#6B766F]">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody id="admins-table" class="divide-y divide-[#EEEDE7]"></tbody>

                </table>

            </div>

            <div id="empty-state" class="hidden py-16 text-center">

                <div class="flex justify-center mb-4">

                    <div class="w-14 h-14 rounded-full bg-[#EFF4EF] flex items-center justify-center">

                        <i
                            data-lucide="users"
                            class="text-[#6E8F5C]"
                            style="width:26px;height:26px"
                        ></i>

                    </div>

                </div>

                <h3 class="font-display text-xl">
                    No admin users found
                </h3>

            </div>

        </div>

    </main>

</div>


<!-- ADMIN FORM MODAL -->

<div id="admin-form-modal" class="hidden fixed inset-0 z-50">

    <div id="admin-form-backdrop" class="absolute inset-0 bg-[#223529]/60 backdrop-blur-sm"></div>

    <div class="relative min-h-full flex items-center justify-center p-4">

        <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden">

            <div class="bg-[#2F6B4F] text-white px-6 py-5">

                <div class="flex items-start justify-between">

                    <div>

                        <p class="font-tag text-[10px] uppercase tracking-[0.16em] text-[#CFE3D6]">
                            Admin Account
                        </p>

                        <h2 id="admin-form-title" class="font-display text-2xl mt-1">
                            Add Admin User
                        </h2>

                    </div>

                    <button
                        id="close-admin-form"
                        type="button"
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center"
                        aria-label="Close form"
                    >
                        <i data-lucide="x" style="width:19px;height:19px"></i>
                    </button>

                </div>

            </div>

            <form id="admin-form" class="px-6 py-6 space-y-4">

                <input type="hidden" id="admin-id" value="">

                <div
                    id="admin-form-error"
                    class="hidden rounded-lg bg-[#FBEAE7] border border-[#F0C9C0] text-[#B5473A] text-[12.5px] px-3 py-2"
                ></div>

                <div>
                    <label class="block font-tag text-[10px] uppercase text-[#48697A] mb-1">
                        Username *
                    </label>
                    <input
                        id="admin-username"
                        type="text"
                        required
                        autocomplete="off"
                        class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]"
                    >
                </div>

                <div>
                    <label class="block font-tag text-[10px] uppercase text-[#48697A] mb-1">
                        Password <span id="admin-password-hint" class="normal-case text-[#8B9A8F]">*</span>
                    </label>
                    <input
                        id="admin-password"
                        type="password"
                        autocomplete="new-password"
                        class="w-full border border-[#DCD8C8] rounded-lg px-3 py-2.5 text-[14px] text-[#223529] focus:outline-none focus:ring-2 focus:ring-[#2F6B4F]"
                        placeholder="Minimum 8 characters"
                    >
                    <p class="text-xs text-[#8B9A8F] mt-1">
                        Leave blank when editing to keep the current password.
                    </p>
                </div>

                <div class="flex items-center gap-3 pt-2">

                    <button
                        type="submit"
                        id="admin-form-submit"
                        class="flex-1 px-4 py-2.5 rounded-lg bg-[#2F6B4F] text-white text-sm font-semibold hover:bg-[#255A41] transition disabled:opacity-60"
                    >
                        Save Admin
                    </button>

                    <button
                        type="button"
                        id="cancel-admin-form"
                        class="px-4 py-2.5 rounded-lg border border-[#D9DED7] text-[#223529] text-sm font-semibold hover:bg-[#F5F7F3] transition"
                    >
                        Cancel
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

const CURRENT_ADMIN_ID = <?= json_encode($currentAdminId) ?>;

const API_BASE = "/api/admins.php";

let admins = [];


async function apiRequest(method, options = {}) {

    const { id, body } = options;

    const url = id !== undefined && id !== null
        ? `${API_BASE}?id=${encodeURIComponent(id)}`
        : API_BASE;

    const requestOptions = {
        method,
        credentials: "same-origin",
        headers: { "Accept": "application/json" },
    };

    if (body !== undefined) {
        requestOptions.headers["Content-Type"] = "application/json";
        requestOptions.body = JSON.stringify(body);
    }

    let response;

    try {
        response = await fetch(url, requestOptions);
    } catch (error) {
        throw new Error("Unable to connect to the admin users API.");
    }

    const text = await response.text();

    let data = {};

    try {
        data = text ? JSON.parse(text) : {};
    } catch (error) {
        throw new Error(`The server returned an invalid response (${response.status}).`);
    }

    if (!response.ok) {

        if (response.status === 401) {
            throw new Error("Your admin session has expired. Please log in again.");
        }

        throw new Error(data.error || `Request failed (${response.status}).`);
    }

    return data;
}


function escapeHtml(value) {

    if (value === null || value === undefined) {
        return "";
    }

    return String(value)
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}


function showStatus(message, type = "success") {

    const el = document.getElementById("status-message");

    el.className = "mb-5 rounded-xl px-4 py-3 text-sm";

    if (type === "error") {
        el.classList.add("bg-red-50", "text-red-700", "border", "border-red-200");
    } else {
        el.classList.add("bg-green-50", "text-green-700", "border", "border-green-200");
    }

    el.textContent = message;

    window.setTimeout(() => el.classList.add("hidden"), 4000);
}


function formatDate(value) {

    if (!value) {
        return "—";
    }

    const date = new Date(value.replace(" ", "T"));

    if (isNaN(date.getTime())) {
        return escapeHtml(value);
    }

    return date.toLocaleDateString(undefined, {
        year: "numeric",
        month: "short",
        day: "numeric",
    });
}


async function loadAdmins() {

    const table = document.getElementById("admins-table");
    const emptyState = document.getElementById("empty-state");

    table.innerHTML = `
        <tr>
            <td colspan="3" class="px-5 py-12 text-center">
                <div class="flex justify-center">
                    <i data-lucide="loader-2" class="animate-spin text-[#6E8F5C]" style="width:24px;height:24px"></i>
                </div>
                <p class="text-sm text-[#8B9A8F] mt-3">Loading admin users...</p>
            </td>
        </tr>
    `;

    emptyState.classList.add("hidden");

    lucide.createIcons();

    try {

        const response = await apiRequest("GET");

        if (!Array.isArray(response)) {
            throw new Error(response?.error || "The admins API did not return a list.");
        }

        admins = response;

        renderAdmins();

    } catch (error) {

        admins = [];

        table.innerHTML = `
            <tr>
                <td colspan="3" class="px-5 py-12 text-center">
                    <i data-lucide="alert-triangle" class="mx-auto text-[#B5473A]" style="width:28px;height:28px"></i>
                    <p class="font-semibold text-[#223529] mt-3">Failed to load admin users</p>
                    <p class="text-sm text-[#8B9A8F] mt-1">${escapeHtml(error.message)}</p>
                    <button
                        type="button"
                        onclick="loadAdmins()"
                        class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#2F6B4F] text-white text-sm font-semibold hover:bg-[#255A41] transition"
                    >
                        <i data-lucide="refresh-cw" style="width:15px;height:15px"></i>
                        Try Again
                    </button>
                </td>
            </tr>
        `;

        lucide.createIcons();
    }
}


function renderAdmins() {

    const table = document.getElementById("admins-table");
    const emptyState = document.getElementById("empty-state");

    if (admins.length === 0) {
        table.innerHTML = "";
        emptyState.classList.remove("hidden");
        lucide.createIcons();
        return;
    }

    emptyState.classList.add("hidden");

    table.innerHTML = admins.map(admin => {

        const isSelf = Number(admin.id) === Number(CURRENT_ADMIN_ID);

        return `
            <tr class="hover:bg-[#FBFCFA] transition">

                <td class="px-5 py-4">
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-sm text-[#223529]">${escapeHtml(admin.username)}</span>
                        ${isSelf ? '<span class="font-tag text-[9px] uppercase px-2 py-0.5 rounded-full bg-[#EFF4EF] text-[#2F6B4F]">You</span>' : ''}
                    </div>
                </td>

                <td class="px-5 py-4">
                    <span class="text-sm text-[#4E5B53]">${formatDate(admin.createdAt)}</span>
                </td>

                <td class="px-5 py-4 text-right">
                    <div class="inline-flex items-center gap-2">

                        <button
                            type="button"
                            onclick="openEditAdminModal(${Number(admin.id)})"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-[#D9DED7] text-[#223529] text-xs font-semibold hover:bg-[#F5F7F3] transition"
                        >
                            <i data-lucide="pencil" style="width:14px;height:14px"></i>
                            Edit
                        </button>

                        <button
                            type="button"
                            onclick="confirmDeleteAdmin(${Number(admin.id)})"
                            ${isSelf ? "disabled title=\"You can't delete the account you're logged in as.\"" : ""}
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-[#F0C9C0] text-[#B5473A] text-xs font-semibold hover:bg-[#FBEAE7] transition disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent"
                        >
                            <i data-lucide="trash-2" style="width:14px;height:14px"></i>
                            Delete
                        </button>

                    </div>
                </td>

            </tr>
        `;

    }).join("");

    lucide.createIcons();
}


/* ============================================================
   ADMIN FORM MODAL
============================================================ */

const adminFormModal = document.getElementById("admin-form-modal");
const adminForm = document.getElementById("admin-form");
const adminFormTitle = document.getElementById("admin-form-title");
const adminFormError = document.getElementById("admin-form-error");
const adminFormSubmit = document.getElementById("admin-form-submit");
const adminIdField = document.getElementById("admin-id");
const adminUsernameField = document.getElementById("admin-username");
const adminPasswordField = document.getElementById("admin-password");
const adminPasswordHint = document.getElementById("admin-password-hint");


function resetAdminForm() {
    adminForm.reset();
    adminIdField.value = "";
    adminFormError.classList.add("hidden");
    adminFormError.textContent = "";
}


function openAdminFormModal() {
    adminFormModal.classList.remove("hidden");
    document.body.classList.add("overflow-hidden");
    lucide.createIcons();
}


function closeAdminFormModal() {
    adminFormModal.classList.add("hidden");
    document.body.classList.remove("overflow-hidden");
    resetAdminForm();
}


function openAddAdminModal() {
    resetAdminForm();
    adminFormTitle.textContent = "Add Admin User";
    adminFormSubmit.textContent = "Save Admin";
    adminPasswordField.required = true;
    adminPasswordHint.textContent = "*";
    openAdminFormModal();
    adminUsernameField.focus();
}


function openEditAdminModal(adminId) {

    const admin = admins.find(a => Number(a.id) === Number(adminId));

    if (!admin) {
        showStatus("Admin user could not be found.", "error");
        return;
    }

    resetAdminForm();

    adminFormTitle.textContent = "Edit Admin User";
    adminFormSubmit.textContent = "Update Admin";
    adminPasswordField.required = false;
    adminPasswordHint.textContent = "(optional)";

    adminIdField.value = admin.id;
    adminUsernameField.value = admin.username || "";

    openAdminFormModal();
    adminUsernameField.focus();
}


document.getElementById("add-admin-btn").addEventListener("click", openAddAdminModal);
document.getElementById("close-admin-form").addEventListener("click", closeAdminFormModal);
document.getElementById("cancel-admin-form").addEventListener("click", closeAdminFormModal);
document.getElementById("admin-form-backdrop").addEventListener("click", closeAdminFormModal);

document.addEventListener("keydown", event => {
    if (event.key === "Escape" && !adminFormModal.classList.contains("hidden")) {
        closeAdminFormModal();
    }
});


adminForm.addEventListener("submit", async event => {

    event.preventDefault();

    adminFormError.classList.add("hidden");

    const existingId = adminIdField.value;

    const payload = {
        username: adminUsernameField.value.trim(),
        password: adminPasswordField.value,
    };

    if (!existingId && payload.password.length < 8) {
        adminFormError.textContent = "Password must be at least 8 characters long.";
        adminFormError.classList.remove("hidden");
        return;
    }

    adminFormSubmit.disabled = true;
    adminFormSubmit.textContent = "Saving...";

    try {

        if (existingId) {
            await apiRequest("PUT", { id: existingId, body: payload });
            showStatus("Admin user updated successfully.");
        } else {
            await apiRequest("POST", { body: payload });
            showStatus("Admin user created successfully.");
        }

        closeAdminFormModal();
        await loadAdmins();

    } catch (error) {

        adminFormError.textContent = error.message || "Unable to save admin user.";
        adminFormError.classList.remove("hidden");

    } finally {

        adminFormSubmit.disabled = false;
        adminFormSubmit.textContent = existingId ? "Update Admin" : "Save Admin";
    }

});


async function confirmDeleteAdmin(adminId) {

    if (Number(adminId) === Number(CURRENT_ADMIN_ID)) {
        showStatus("You can't delete the account you're logged in as.", "error");
        return;
    }

    const admin = admins.find(a => Number(a.id) === Number(adminId));

    const label = admin ? admin.username : "this admin user";

    if (!window.confirm(`Delete ${label}? This cannot be undone.`)) {
        return;
    }

    try {

        await apiRequest("DELETE", { id: adminId });

        showStatus("Admin user deleted successfully.");

        await loadAdmins();

    } catch (error) {

        showStatus(error.message || "Unable to delete admin user.", "error");
    }
}


/* ============================================================
   INITIALIZE
============================================================ */

lucide.createIcons();

loadAdmins();

</script>

</body>

</html>
