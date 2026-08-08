<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

// Foto login: pakai assets/img/foto.jpg kalau sudah diganti sendiri, kalau belum pakai foto default sementara
$fotoLogin = file_exists(__DIR__ . '/assets/img/foto.jpg')
    ? 'assets/img/foto.jpg'
    : 'https://images.unsplash.com/photo-1560305850-d90e0af2ff18?q=80&w=1200&auto=format&fit=crop';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - <?= APP_NAME ?></title>
    <?php include __DIR__ . '/assets/tw-config.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="antialiased selection:bg-green-500 selection:text-white">

<div class="w-full h-full min-h-screen flex flex-col lg:flex-row">
    <div class="lg:w-1/2 min-h-[280px] bg-cover bg-center flex flex-col justify-between p-12 text-white relative overflow-hidden"
         style="background-image: linear-gradient(135deg, rgba(5,46,22,.82), rgba(10,10,10,.92)), url('<?= esc($fotoLogin) ?>');">
        <div class="hero-grid absolute inset-0 opacity-30"></div>
        <div class="login-visual absolute inset-0"></div>
        <div class="flex items-center gap-3 font-bold text-xl relative z-10">
            <i class="fa-solid fa-heart-pulse text-orange-300 text-2xl"></i> DESA TEMU POSYANDU
        </div>
        <div class="space-y-3 max-w-md relative z-10 fade-in">
            <h2 class="text-3xl font-extrabold leading-snug">Kelola Data Kesehatan Posyandu Lebih Mudah & Cepat.</h2>
            <p class="text-sm text-green-100/80 leading-relaxed">Sistem informasi terpadu berbasis MySQL untuk pencatatan gizi, tumbuh kembang balita, dan layanan ibu hamil.</p>
        </div>
        <div class="text-xs text-green-200/60 relative z-10">
            © <?= date('Y') ?> Posyandu Desa Temu, Simogirang. All rights reserved.
        </div>
    </div>

    <div class="lg:w-1/2 bg-white flex flex-col justify-center items-center p-8 lg:p-16">
        <div class="w-full max-w-md space-y-6 stagger-item">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Selamat Datang</h2>
                <p class="text-slate-400 text-sm mt-1">Silakan masuk menggunakan akun petugas admin.</p>
            </div>

            <?php if ($error): ?>
            <div class="toast-flash flex items-center gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-semibold">
                <i class="fa-solid fa-circle-exclamation"></i> <?= esc($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="login_process.php" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Username</label>
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" name="username" required placeholder="Masukkan username" autocomplete="off"
                               class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500 transition text-sm font-medium">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="password" name="password" required placeholder="Masukkan password" autocomplete="off"
                               class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-green-500 transition text-sm font-medium">
                    </div>
                </div>

                <button type="submit" class="btn-anim w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-green-600/25 transition-all duration-300 transform hover:scale-[1.02] hover:shadow-xl active:scale-95">
                    Masuk ke Dashboard
                </button>

                <a href="index.php" class="btn-anim block text-center w-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold py-3 rounded-xl transition text-sm">
                    ← Kembali ke Halaman Utama
                </a>
            </form>
            <p class="text-[11px] text-slate-400 text-center">Akun default: <b>admin</b> / <b>admin123</b> (ubah setelah instalasi)</p>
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
</script>
</body>
</html>
