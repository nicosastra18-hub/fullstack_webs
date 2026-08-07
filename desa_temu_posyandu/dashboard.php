<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$countBalita  = $pdo->query("SELECT COUNT(*) FROM balita")->fetchColumn();
$countIbu     = $pdo->query("SELECT COUNT(*) FROM ibu_hamil")->fetchColumn();
$countPetugas = $pdo->query("SELECT COUNT(*) FROM petugas")->fetchColumn();
$countPeriksa = $pdo->query("SELECT COUNT(*) FROM balita WHERE status_gizi != 'Belum Diperiksa'")->fetchColumn();
$countJadwal  = $pdo->query("SELECT COUNT(*) FROM jadwal_kegiatan WHERE tanggal >= CURDATE()")->fetchColumn();
$countImun    = $pdo->query("SELECT COUNT(*) FROM imunisasi WHERE status = 'Sudah'")->fetchColumn();

$jadwalTerdekat = $pdo->query("SELECT * FROM jadwal_kegiatan WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT 3")->fetchAll();

$pageTitle = 'Dashboard Posyandu';
$pageDesc  = 'Pusat kontrol & manajemen data terpadu';
$pageIcon  = 'fa-gauge-high';
include __DIR__ . '/assets/header.php';
?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="stat-card stagger-item bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Balita</span>
            <div class="stat-icon-box icon-var-a w-10 h-10 rounded-xl flex items-center justify-center text-white"><i class="fa-solid fa-child"></i></div>
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mb-1 count-up" data-target="<?= (int)$countBalita ?>">0</div>
        <div class="text-xs font-medium text-green-600 flex items-center gap-1"><i class="fa-solid fa-arrow-trend-up"></i> Terdaftar aktif</div>
    </div>

    <div class="stat-card stagger-item bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ibu Hamil</span>
            <div class="stat-icon-box icon-var-b w-10 h-10 rounded-xl flex items-center justify-center text-white"><i class="fa-solid fa-person-pregnant"></i></div>
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mb-1 count-up" data-target="<?= (int)$countIbu ?>">0</div>
        <div class="text-xs font-medium text-slate-500">Dalam pemantauan</div>
    </div>

    <div class="stat-card stagger-item bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Imunisasi Selesai</span>
            <div class="stat-icon-box icon-var-c w-10 h-10 rounded-xl flex items-center justify-center text-white"><i class="fa-solid fa-syringe"></i></div>
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mb-1 count-up" data-target="<?= (int)$countImun ?>">0</div>
        <div class="text-xs font-medium text-slate-500">Sudah diimunisasi</div>
    </div>

    <div class="stat-card stagger-item bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kader / Petugas</span>
            <div class="stat-icon-box icon-var-d w-10 h-10 rounded-xl flex items-center justify-center text-white"><i class="fa-solid fa-user-shield"></i></div>
        </div>
        <div class="text-3xl font-extrabold text-slate-900 mb-1 count-up" data-target="<?= (int)$countPetugas ?>">0</div>
        <div class="text-xs font-medium text-slate-500">Petugas bertugas</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-6">
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm lg:col-span-2">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-bold text-slate-800 text-sm flex items-center gap-2"><i class="fa-solid fa-calendar-days text-green-600"></i> Jadwal Kegiatan Terdekat</h4>
            <a href="jadwal.php" class="text-xs font-bold text-green-600 hover:text-green-700">Lihat semua →</a>
        </div>
        <?php if (empty($jadwalTerdekat)): ?>
            <p class="text-sm text-slate-400 text-center py-8">Belum ada jadwal kegiatan mendatang.</p>
        <?php else: foreach ($jadwalTerdekat as $j): ?>
            <div class="flex items-center gap-4 p-3.5 rounded-xl hover:bg-slate-50 transition">
                <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex flex-col items-center justify-center shrink-0">
                    <span class="text-[10px] font-bold uppercase"><?= esc(date('M', strtotime($j['tanggal']))) ?></span>
                    <span class="text-sm font-black leading-none"><?= esc(date('d', strtotime($j['tanggal']))) ?></span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-bold text-slate-800 text-sm truncate"><?= esc($j['nama_kegiatan']) ?></div>
                    <div class="text-xs text-slate-400 truncate"><i class="fa-solid fa-location-dot mr-1"></i><?= esc($j['lokasi']) ?> · <?= esc(substr($j['waktu'],0,5)) ?> WIB</div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>

    <a href="ekspor.php" class="stat-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-center items-center text-center gap-3 group">
        <div class="w-14 h-14 rounded-2xl stat-icon-box text-white flex items-center justify-center text-xl transition-all duration-300 group-hover:scale-110 group-hover:rotate-6"><i class="fa-solid fa-file-export"></i></div>
        <div>
            <div class="font-bold text-slate-800 text-sm">Ekspor Laporan</div>
            <div class="text-xs text-slate-400">Unduh data ke CSV / cetak PDF</div>
        </div>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-5">
    <a href="balita.php" class="stat-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4 group">
        <div class="w-12 h-12 rounded-2xl bg-green-600 text-white flex items-center justify-center text-lg transition-all duration-300 group-hover:scale-110 group-hover:rotate-6"><i class="fa-solid fa-child"></i></div>
        <div>
            <div class="font-bold text-slate-800 text-sm">Kelola Data Balita</div>
            <div class="text-xs text-slate-400">Tambah, ubah, atau hapus data balita</div>
        </div>
    </a>
    <a href="imunisasi.php" class="stat-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4 group">
        <div class="w-12 h-12 rounded-2xl bg-orange-600 text-white flex items-center justify-center text-lg transition-all duration-300 group-hover:scale-110 group-hover:-rotate-6"><i class="fa-solid fa-syringe"></i></div>
        <div>
            <div class="font-bold text-slate-800 text-sm">Catat Imunisasi</div>
            <div class="text-xs text-slate-400">Riwayat & jadwal imunisasi balita</div>
        </div>
    </a>
    <a href="jadwal.php" class="stat-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4 group">
        <div class="w-12 h-12 rounded-2xl bg-orange-500 text-white flex items-center justify-center text-lg transition-all duration-300 group-hover:scale-110 group-hover:rotate-6"><i class="fa-solid fa-calendar-days"></i></div>
        <div>
            <div class="font-bold text-slate-800 text-sm">Jadwal Kegiatan</div>
            <div class="text-xs text-slate-400">Atur agenda posyandu bulanan</div>
        </div>
    </a>
</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
