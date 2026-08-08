<?php
$current = basename($_SERVER['PHP_SELF']);
function navActive($file, $current) {
    return $file === $current
        ? 'sidebar-item active flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold cursor-pointer'
        : 'sidebar-item flex items-center gap-3 px-3.5 py-2.5 text-sm font-semibold cursor-pointer';
}
?>
<div class="sidebar w-64 flex flex-col shrink-0 p-3.5">
    <div class="px-2 pt-2 pb-4 mb-1 flex items-center gap-3 border-b border-white/10">
        <div class="w-10 h-10 rounded-full sidebar-logo-box flex items-center justify-center text-white logo-pulse shrink-0 ring-2 ring-white/20">
            <span class="font-black text-sm tracking-tight">DT</span>
        </div>
        <div class="leading-tight">
            <span class="sidebar-brand-text font-extrabold text-base tracking-tight block">Desa Temu</span>
            <span class="text-[10px] font-semibold text-white/40 uppercase tracking-wider">Posyandu Digital</span>
        </div>
    </div>

    <div class="flex-1 flex flex-col justify-center gap-1">
        <p class="sidebar-section-label">Utama</p>
        <ul class="space-y-1">
            <li><a href="dashboard.php" class="<?= navActive('dashboard.php', $current) ?>"><i class="fa-solid fa-house text-sm w-4"></i> Dashboard</a></li>
            <li><a href="jadwal.php" class="<?= navActive('jadwal.php', $current) ?>"><i class="fa-solid fa-calendar-days text-sm w-4"></i> Jadwal Kegiatan</a></li>
        </ul>

        <p class="sidebar-section-label">Data Kesehatan</p>
        <ul class="space-y-1">
            <li><a href="balita.php" class="<?= navActive('balita.php', $current) ?>"><i class="fa-solid fa-child text-sm w-4"></i> Data Balita</a></li>
            <li><a href="imunisasi.php" class="<?= navActive('imunisasi.php', $current) ?>"><i class="fa-solid fa-syringe text-sm w-4"></i> Imunisasi</a></li>
            <li><a href="ibu_hamil.php" class="<?= navActive('ibu_hamil.php', $current) ?>"><i class="fa-solid fa-person-pregnant text-sm w-4"></i> Data Ibu Hamil</a></li>
            <li><a href="gizi.php" class="<?= navActive('gizi.php', $current) ?>"><i class="fa-solid fa-chart-pie text-sm w-4"></i> Laporan Gizi</a></li>
        </ul>

        <p class="sidebar-section-label">Administrasi</p>
        <ul class="space-y-1">
            <li><a href="petugas.php" class="<?= navActive('petugas.php', $current) ?>"><i class="fa-solid fa-user-gear text-sm w-4"></i> Kelola Petugas</a></li>
            <li><a href="ekspor.php" class="<?= navActive('ekspor.php', $current) ?>"><i class="fa-solid fa-file-export text-sm w-4"></i> Ekspor Data</a></li>
            <li><a href="profil.php" class="<?= navActive('profil.php', $current) ?>"><i class="fa-solid fa-circle-user text-sm w-4"></i> Profil Saya</a></li>
        </ul>
    </div>

    <div class="pt-3 mt-1 sidebar-divider border-t">
        <a href="logout.php" onclick="return confirm('Keluar dari sistem?');" class="sidebar-logout flex items-center gap-2.5 px-3.5 py-2.5 text-sm font-semibold rounded-xl cursor-pointer">
            <i class="fa-solid fa-right-from-bracket text-sm w-4"></i> Keluar Sistem
        </a>
    </div>
</div>
