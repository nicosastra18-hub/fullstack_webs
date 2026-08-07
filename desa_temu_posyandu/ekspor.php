<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pageTitle = 'Ekspor Laporan';
$pageDesc  = 'Unduh data rekap bulanan ke format digital';
$pageIcon  = 'fa-file-export';
include __DIR__ . '/assets/header.php';
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="stat-card stagger-item bg-custom-card bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm text-center space-y-4">
        <div class="w-14 h-14 rounded-full bg-green-50 text-green-600 flex items-center justify-center mx-auto text-xl">
            <i class="fa-solid fa-child"></i>
        </div>
        <h4 class="font-bold text-slate-800">Data Balita</h4>
        <p class="text-xs text-slate-400 leading-relaxed">Ekspor seluruh data balita beserta status gizinya.</p>
        <a href="export_csv.php?type=balita" class="btn-anim inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md transition text-xs">
            <i class="fa-solid fa-file-csv"></i> Unduh CSV
        </a>
    </div>

    <div class="stat-card stagger-item bg-custom-card bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm text-center space-y-4">
        <div class="w-14 h-14 rounded-full bg-green-50 text-green-600 flex items-center justify-center mx-auto text-xl">
            <i class="fa-solid fa-person-pregnant"></i>
        </div>
        <h4 class="font-bold text-slate-800">Data Ibu Hamil</h4>
        <p class="text-xs text-slate-400 leading-relaxed">Ekspor seluruh data ibu hamil beserta status risikonya.</p>
        <a href="export_csv.php?type=ibu_hamil" class="btn-anim inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md transition text-xs">
            <i class="fa-solid fa-file-csv"></i> Unduh CSV
        </a>
    </div>

    <div class="stat-card stagger-item bg-custom-card bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm text-center space-y-4">
        <div class="w-14 h-14 rounded-full bg-green-50 text-green-600 flex items-center justify-center mx-auto text-xl">
            <i class="fa-solid fa-user-gear"></i>
        </div>
        <h4 class="font-bold text-slate-800">Data Petugas</h4>
        <p class="text-xs text-slate-400 leading-relaxed">Ekspor daftar kader dan petugas posyandu aktif.</p>
        <a href="export_csv.php?type=petugas" class="btn-anim inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md transition text-xs">
            <i class="fa-solid fa-file-csv"></i> Unduh CSV
        </a>
    </div>
</div>

<div class="bg-custom-card bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm mt-6 text-center max-w-xl mx-auto space-y-3">
    <div class="w-14 h-14 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto text-xl">
        <i class="fa-solid fa-print"></i>
    </div>
    <h4 class="font-bold text-slate-800">Cetak Laporan (PDF)</h4>
    <p class="text-xs text-slate-400 leading-relaxed">Buka versi cetak lalu pilih "Simpan sebagai PDF" pada dialog print browser.</p>
    <a href="print_report.php" target="_blank" class="btn-anim inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md transition text-xs">
        <i class="fa-solid fa-file-pdf"></i> Buka Versi Cetak
    </a>
</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
