<?php
/**
 * assets/header.php
 * Head + layout shell untuk semua halaman dashboard (setelah login).
 * Variabel yang bisa di-set sebelum include: $pageTitle, $pageDesc, $pageIcon
 */
$pageTitle = $pageTitle ?? 'Dashboard';
$pageDesc  = $pageDesc  ?? 'Pusat kontrol & manajemen data terpadu';
$pageIcon  = $pageIcon  ?? 'fa-gauge-high';
$flash     = getFlash();
$userNama  = $_SESSION['user_nama'] ?? 'Petugas';
$userInitial = strtoupper(substr($userNama, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?> - <?= APP_NAME ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include __DIR__ . '/tw-config.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="text-slate-800 antialiased selection:bg-green-500 selection:text-white">

<!-- app-shell: sidebar & topbar diam, cuma konten yang scroll -->
<div class="app-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="main-scroll flex-1 p-6 md:p-10 page-fade">

        <div class="topbar flex flex-wrap gap-4 justify-between items-center mb-8 bg-white p-4 md:p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="stat-icon-box w-11 h-11 rounded-xl flex items-center justify-center text-white shrink-0">
                    <i class="fa-solid <?= esc($pageIcon) ?> text-lg"></i>
                </div>
                <div>
                    <h2 class="text-lg md:text-xl font-bold tracking-tight leading-tight"><?= esc($pageTitle) ?></h2>
                    <p class="text-xs text-slate-400"><?= esc($pageDesc) ?></p>
                </div>
            </div>

            <div class="flex items-center gap-3 ml-auto">
                <div class="relative hidden lg:block">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" placeholder="Cari cepat..." class="search-input pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:outline-none w-52 transition">
                </div>

                <button class="notif-btn relative btn-anim w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                    <i class="fa-solid fa-bell text-sm"></i>
                    <span class="notif-dot absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500"></span>
                </button>

                <button onclick="toggleTheme()" class="btn-anim w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                    <i class="fa-solid fa-moon text-sm"></i>
                </button>

                <a href="profil.php" class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-slate-200 hover:opacity-80 transition">
                    <div class="avatar-chip w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm"><?= esc($userInitial) ?></div>
                    <div class="leading-tight">
                        <div class="text-xs font-bold text-slate-800"><?= esc($userNama) ?></div>
                        <div class="text-[10px] text-slate-400"><?= esc($_SESSION['user_role'] ?? 'Kader') ?></div>
                    </div>
                </a>
            </div>
        </div>

        <?php if ($flash): ?>
        <div class="toast-flash mb-6 flex items-center gap-3 px-5 py-4 rounded-2xl border text-sm font-semibold
             <?= $flash['type'] === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-rose-50 border-rose-200 text-rose-700' ?>">
            <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <?= esc($flash['message']) ?>
        </div>
        <?php endif; ?>
