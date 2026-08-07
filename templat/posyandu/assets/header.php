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
<body class="text-slate-800 antialiased selection:bg-teal-500 selection:text-white">

<!-- app-shell: sidebar & topbar diam, cuma konten yang scroll -->
<div class="app-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="main-scroll flex-1 p-6 md:p-10 page-fade">

        <div class="topbar flex justify-between items-center mb-8 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center text-teal-600">
                    <i class="fa-solid <?= esc($pageIcon) ?> text-lg"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold tracking-tight"><?= esc($pageTitle) ?></h2>
                    <p class="text-xs text-slate-400"><?= esc($pageDesc) ?></p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:flex items-center gap-2 text-xs font-semibold text-slate-500 bg-slate-50 px-3 py-2 rounded-xl border border-slate-200">
                    <i class="fa-solid fa-circle-user text-teal-600"></i>
                    <?= esc($_SESSION['user_nama'] ?? 'Petugas') ?>
                </span>
                <button onclick="toggleTheme()" class="btn-anim bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2">
                    <i class="fa-solid fa-moon"></i> <span class="hidden md:inline">Dark / Light</span>
                </button>
            </div>
        </div>

        <?php if ($flash): ?>
        <div class="toast-flash mb-6 flex items-center gap-3 px-5 py-4 rounded-2xl border text-sm font-semibold
             <?= $flash['type'] === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-rose-50 border-rose-200 text-rose-700' ?>">
            <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <?= esc($flash['message']) ?>
        </div>
        <?php endif; ?>
