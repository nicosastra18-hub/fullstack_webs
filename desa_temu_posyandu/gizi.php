<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$rows = $pdo->query("SELECT status_gizi, COUNT(*) as jumlah FROM balita GROUP BY status_gizi")->fetchAll();
$counts = ['Gizi Baik' => 0, 'Gizi Kurang' => 0, 'Gizi Buruk' => 0, 'Belum Diperiksa' => 0];
foreach ($rows as $r) {
    $counts[$r['status_gizi']] = (int)$r['jumlah'];
}
$total = array_sum($counts);
function pct($n, $total) { return $total > 0 ? round($n / $total * 100, 1) : 0; }

$pageTitle = 'Laporan Status Gizi';
$pageDesc  = 'Visualisasi statistik gizi balita';
$pageIcon  = 'fa-chart-pie';
include __DIR__ . '/assets/header.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-custom-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col items-center justify-center lg:col-span-1">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-6">Persentase Status Gizi</h4>
        <div class="w-56 h-56 relative flex items-center justify-center">
            <canvas id="giziChart"></canvas>
            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                <span class="text-3xl font-black text-slate-800"><?= $total ?></span>
                <span class="text-[10px] font-bold text-slate-400 uppercase">Total Balita</span>
            </div>
        </div>
    </div>

    <div class="bg-custom-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm lg:col-span-2 flex flex-col justify-center space-y-4">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Rincian Jumlah Balita</h4>

        <div class="stagger-item flex items-center justify-between p-4 bg-emerald-50/60 rounded-xl border border-emerald-100">
            <div class="flex items-center gap-3">
                <div class="w-3.5 h-3.5 rounded-full bg-emerald-500"></div>
                <span class="font-bold text-slate-800 text-sm">Gizi Baik</span>
            </div>
            <span class="font-black text-emerald-700 text-base"><?= $counts['Gizi Baik'] ?> Balita (<?= pct($counts['Gizi Baik'], $total) ?>%)</span>
        </div>

        <div class="stagger-item flex items-center justify-between p-4 bg-amber-50/60 rounded-xl border border-amber-100">
            <div class="flex items-center gap-3">
                <div class="w-3.5 h-3.5 rounded-full bg-amber-400"></div>
                <span class="font-bold text-slate-800 text-sm">Gizi Kurang</span>
            </div>
            <span class="font-black text-amber-700 text-base"><?= $counts['Gizi Kurang'] ?> Balita (<?= pct($counts['Gizi Kurang'], $total) ?>%)</span>
        </div>

        <div class="stagger-item flex items-center justify-between p-4 bg-rose-50/60 rounded-xl border border-rose-100">
            <div class="flex items-center gap-3">
                <div class="w-3.5 h-3.5 rounded-full bg-rose-500"></div>
                <span class="font-bold text-slate-800 text-sm">Gizi Buruk</span>
            </div>
            <span class="font-black text-rose-700 text-base"><?= $counts['Gizi Buruk'] ?> Balita (<?= pct($counts['Gizi Buruk'], $total) ?>%)</span>
        </div>

        <div class="stagger-item flex items-center justify-between p-4 bg-slate-100/60 rounded-xl border border-slate-200">
            <div class="flex items-center gap-3">
                <div class="w-3.5 h-3.5 rounded-full bg-slate-400"></div>
                <span class="font-bold text-slate-800 text-sm">Belum Diperiksa</span>
            </div>
            <span class="font-black text-slate-700 text-base"><?= $counts['Belum Diperiksa'] ?> Balita (<?= pct($counts['Belum Diperiksa'], $total) ?>%)</span>
        </div>
    </div>
</div>

<?php
$extraScript = "<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('giziChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Gizi Baik', 'Gizi Kurang', 'Gizi Buruk', 'Belum Diperiksa'],
            datasets: [{
                data: [{$counts['Gizi Baik']}, {$counts['Gizi Kurang']}, {$counts['Gizi Buruk']}, {$counts['Belum Diperiksa']}],
                backgroundColor: ['#10b981', '#f59e0b', '#f43f5e', '#94a3b8'],
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { animateScale: true, animateRotate: true, duration: 900, easing: 'easeOutQuart' },
            plugins: { legend: { display: false } },
            cutout: '72%'
        }
    });
});
</script>";
include __DIR__ . '/assets/footer.php';
?>
