<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Kalau sudah login, langsung lempar ke dashboard
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$countBalita  = $pdo->query("SELECT COUNT(*) FROM balita")->fetchColumn();
$countIbu     = $pdo->query("SELECT COUNT(*) FROM ibu_hamil")->fetchColumn();
$countPetugas = $pdo->query("SELECT COUNT(*) FROM petugas")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <?php include __DIR__ . '/assets/tw-config.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="antialiased selection:bg-green-500 selection:text-white">

<div class="flex flex-col min-h-screen bg-gradient-to-br from-green-950 via-emerald-900 to-green-900 text-white relative overflow-hidden animated-gradient-bg">

    <div class="hero-grid absolute inset-0 opacity-40"></div>

    <div class="hero-blob absolute -top-24 -right-24 w-96 h-96 bg-orange-400/10 rounded-full blur-3xl"></div>
    <div class="hero-blob absolute bottom-0 -left-24 w-96 h-96 bg-emerald-300/10 rounded-full blur-3xl" style="animation-delay:1.5s"></div>

    <nav class="flex justify-between items-center px-8 md:px-16 py-6 border-b border-white/10 relative z-10 fade-in">
        <div class="flex items-center gap-3 font-extrabold text-2xl tracking-tight">
            <div class="w-10 h-10 rounded-xl bg-orange-400/20 border border-orange-300/40 flex items-center justify-center animate-float hover:animate-wiggle">
                <i class="fa-solid fa-heart-pulse text-orange-300 text-xl animate-pulse"></i>
            </div>
            <span>DESA TEMU</span>
        </div>
        <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-green-50">
            <a href="#" class="hover:text-orange-300 transition duration-200">Beranda</a>
            <a href="#" class="hover:text-orange-300 transition duration-200">Layanan</a>
            <a href="#" class="hover:text-orange-300 transition duration-200">Berita</a>
            <a href="#" class="hover:text-orange-300 transition duration-200">Kontak</a>
        </div>
        <a href="login.php" class="btn-anim bg-orange-400 hover:bg-orange-300 text-black font-bold px-6 py-2.5 rounded-xl shadow-lg shadow-orange-400/20 transition transform hover:-translate-y-0.5 active:scale-95 text-sm">
            <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk Sistem
        </a>
    </nav>

    <div class="flex-1 flex flex-col lg:flex-row justify-between items-center px-8 md:px-20 py-16 gap-12 relative z-10">
        <div class="max-w-xl space-y-6 stagger-item">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/10 border border-white/20 text-orange-300 backdrop-blur-md">
                <i class="fa-solid fa-star text-orange-300"></i> Sistem Informasi Posyandu Modern
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight tracking-tight">
                Layanan Kesehatan <br><span class="text-orange-300 drop-shadow-md">Ibu & Anak Terpadu</span>
            </h1>
            <p class="text-green-100 text-base leading-relaxed opacity-90">
                Pantau tumbuh kembang balita, imunisasi, dan riwayat kesehatan ibu hamil secara digital, cepat, akurat, dan terintegrasi di Posyandu DDESA TEMU, Simogirang.
            </p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="login.php" class="btn-anim bg-orange-400 hover:bg-orange-300 text-black font-bold px-7 py-3.5 rounded-xl shadow-xl shadow-orange-400/20 transition-all duration-300 transform hover:scale-105 hover:rotate-1 active:scale-95 flex items-center gap-2">
                    <i class="fa-solid fa-gauge-high"></i> Buka Dashboard
                </a>
            </div>
        </div>

        <div class="bg-white/10 backdrop-blur-xl border border-white/20 text-slate-800 p-8 rounded-3xl shadow-2xl w-full max-w-md space-y-6 stagger-item hover:shadow-orange-400/10 transition-shadow duration-500">
            <h3 class="text-white font-bold text-lg flex items-center justify-between">
                <span><i class="fa-solid fa-chart-line text-orange-300 me-2"></i> Ringkasan Data</span>
                <span class="text-xs bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 font-medium px-2.5 py-1 rounded-full">Realtime</span>
            </h3>
            <div class="grid grid-cols-3 gap-3">
                <div class="stat-card bg-white/90 p-4 rounded-2xl text-center shadow-md">
                    <i class="fa-solid fa-child stat-icon text-green-600 text-2xl mb-1 transition-transform duration-300 hover:scale-125"></i>
                    <div class="text-2xl font-black text-slate-800 count-up" data-target="<?= (int)$countBalita ?>">0</div>
                    <div class="text-[11px] font-semibold text-slate-500">Balita</div>
                </div>
                <div class="stat-card bg-white/90 p-4 rounded-2xl text-center shadow-md">
                    <i class="fa-solid fa-person-pregnant stat-icon text-green-600 text-2xl mb-1 transition-transform duration-300 hover:scale-125"></i>
                    <div class="text-2xl font-black text-slate-800 count-up" data-target="<?= (int)$countIbu ?>">0</div>
                    <div class="text-[11px] font-semibold text-slate-500">Ibu Hamil</div>
                </div>
                <div class="stat-card bg-white/90 p-4 rounded-2xl text-center shadow-md">
                    <i class="fa-solid fa-user-doctor stat-icon text-green-600 text-2xl mb-1 transition-transform duration-300 hover:scale-125"></i>
                    <div class="text-2xl font-black text-slate-800 count-up" data-target="<?= (int)$countPetugas ?>">0</div>
                    <div class="text-[11px] font-semibold text-slate-500">Kader</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-anim').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            ripple.className = 'ripple-span';
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    });
    function animateCountUp() {
        document.querySelectorAll('.count-up').forEach(el => {
            const target = parseInt(el.dataset.target, 10) || 0;
            let current = 0;
            const step = Math.max(1, Math.ceil(target / 30));
            const timer = setInterval(() => {
                current += step;
                if (current >= target) { current = target; clearInterval(timer); }
                el.innerText = current;
            }, 25);
        });
    }
    document.addEventListener('DOMContentLoaded', animateCountUp);
</script>
</body>
</html>
