<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$countBalita  = $pdo->query("SELECT COUNT(*) FROM balita")->fetchColumn();
$countIbu     = $pdo->query("SELECT COUNT(*) FROM ibu_hamil")->fetchColumn();
$countPetugas = $pdo->query("SELECT COUNT(*) FROM petugas")->fetchColumn();
$countPeriksa = $pdo->query("SELECT COUNT(*) FROM balita WHERE status_gizi != 'Belum Diperiksa'")->fetchColumn();

$pageTitle = 'Dashboard Posyandu';
$pageDesc  = 'Pusat kontrol & manajemen data terpadu';
$pageIcon  = 'fa-gauge-high';
include __DIR__ . '/assets/header.php';
?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="stat-card stagger-item bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Balita</span>
            <div class="stat-icon w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"><i class="fa-solid fa-child"></i></div>
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mb-1 count-up" data-target="<?= (int)$countBalita ?>">0</div>
        <div class="text-xs font-medium text-emerald-600 flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> Terdaftar aktif</div>
    </div>

    <div class="stat-card stagger-item bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ibu Hamil</span>
            <div class="stat-icon w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-person-pregnant"></i></div>
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mb-1 count-up" data-target="<?= (int)$countIbu ?>">0</div>
        <div class="text-xs font-medium text-slate-500">Dalam pemantauan</div>
    </div>

    <div class="stat-card stagger-item bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pemeriksaan Balita</span>
            <div class="stat-icon w-9 h-9 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center"><i class="fa-solid fa-stethoscope"></i></div>
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mb-1 count-up" data-target="<?= (int)$countPeriksa ?>">0</div>
        <div class="text-xs font-medium text-slate-500">Sudah diperiksa</div>
    </div>

    <div class="stat-card stagger-item bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kader / Petugas</span>
            <div class="stat-icon w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center"><i class="fa-solid fa-user-shield"></i></div>
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mb-1 count-up" data-target="<?= (int)$countPetugas ?>">0</div>
        <div class="text-xs font-medium text-slate-500">Petugas bertugas</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-6">
    <a href="balita.php" class="stat-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4 group">
        <div class="w-12 h-12 rounded-2xl bg-teal-600 text-white flex items-center justify-center text-lg transition-all duration-300 group-hover:scale-110 group-hover:rotate-6"><i class="fa-solid fa-child"></i></div>
        <div>
            <div class="font-bold text-slate-800 text-sm">Kelola Data Balita</div>
            <div class="text-xs text-slate-400">Tambah, ubah, atau hapus data balita</div>
        </div>
    </a>
    <a href="ibu_hamil.php" class="stat-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4 group">
        <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-lg transition-all duration-300 group-hover:scale-110 group-hover:-rotate-6"><i class="fa-solid fa-person-pregnant"></i></div>
        <div>
            <div class="font-bold text-slate-800 text-sm">Kelola Ibu Hamil</div>
            <div class="text-xs text-slate-400">Pantau kondisi & risiko kehamilan</div>
        </div>
    </a>
    <a href="ekspor.php" class="stat-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4 group">
        <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-lg transition-all duration-300 group-hover:scale-110 group-hover:rotate-6"><i class="fa-solid fa-file-export"></i></div>
        <div>
            <div class="font-bold text-slate-800 text-sm">Ekspor Laporan</div>
            <div class="text-xs text-slate-400">Unduh data ke CSV / cetak PDF</div>
        </div>
    </a>
</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
