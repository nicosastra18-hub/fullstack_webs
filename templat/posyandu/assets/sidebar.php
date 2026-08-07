<?php
$current = basename($_SERVER['PHP_SELF']);
function navActive($file, $current) {
    return $file === $current ? 'sidebar-item active flex items-center gap-3.5 px-4 py-3 text-sm font-semibold cursor-pointer'
                               : 'sidebar-item flex items-center gap-3.5 px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl cursor-pointer';
}
?>
<div class="sidebar w-72 bg-white border-r border-slate-200/80 flex flex-col shrink-0 p-4">
    <div class="p-4 mb-4 font-extrabold text-xl text-slate-800 flex items-center gap-3 border-b border-slate-100 pb-5">
        <div class="w-9 h-9 rounded-xl bg-teal-600 flex items-center justify-center text-white shadow-md shadow-teal-600/30 logo-pulse">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>
        <span class="tracking-tight">SI PINTAR</span>
    </div>

    <ul class="space-y-1.5 flex-1">
        <li><a href="dashboard.php" class="<?= navActive('dashboard.php', $current) ?>"><i class="fa-solid fa-house text-base w-5"></i> Dashboard</a></li>
        <li><a href="balita.php" class="<?= navActive('balita.php', $current) ?>"><i class="fa-solid fa-child text-base w-5"></i> Data Balita</a></li>
        <li><a href="ibu_hamil.php" class="<?= navActive('ibu_hamil.php', $current) ?>"><i class="fa-solid fa-person-pregnant text-base w-5"></i> Data Ibu Hamil</a></li>
        <li><a href="gizi.php" class="<?= navActive('gizi.php', $current) ?>"><i class="fa-solid fa-chart-pie text-base w-5"></i> Laporan Gizi</a></li>
        <li><a href="petugas.php" class="<?= navActive('petugas.php', $current) ?>"><i class="fa-solid fa-user-gear text-base w-5"></i> Kelola Petugas</a></li>
        <li><a href="ekspor.php" class="<?= navActive('ekspor.php', $current) ?>"><i class="fa-solid fa-file-export text-base w-5"></i> Ekspor Data</a></li>
    </ul>

    <div class="pt-4 border-t border-slate-100">
        <a href="logout.php" onclick="return confirm('Keluar dari sistem?');" class="flex items-center gap-3 px-4 py-3 text-sm font-semibold text-rose-600 hover:bg-rose-50 rounded-xl cursor-pointer transition">
            <i class="fa-solid fa-right-from-bracket text-base w-5"></i> Keluar Sistem
        </a>
    </div>
</div>
