<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    redirect('logout.php');
}

$pageTitle = 'Profil Saya';
$pageDesc  = 'Kelola informasi akun dan kata sandi';
$pageIcon  = 'fa-user-gear';
include __DIR__ . '/assets/header.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Kartu ringkasan profil -->
    <div class="stat-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm text-center lg:col-span-1 h-fit">
        <div class="avatar-chip w-20 h-20 rounded-full flex items-center justify-center font-black text-2xl mx-auto mb-4">
            <?= esc(strtoupper(substr($user['nama'], 0, 1))) ?>
        </div>
        <h3 class="font-extrabold text-slate-800 text-lg"><?= esc($user['nama']) ?></h3>
        <p class="text-xs text-slate-400 mb-3">@<?= esc($user['username']) ?></p>
        <span class="badge-status badge-green"><?= esc($user['role']) ?></span>
        <div class="mt-5 pt-5 border-t border-slate-100 text-left space-y-2">
            <p class="text-xs text-slate-400 flex items-center gap-2"><i class="fa-solid fa-calendar w-4 text-green-600"></i> Bergabung <?= esc(date('d M Y', strtotime($user['created_at']))) ?></p>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <!-- Form update profil -->
        <div class="bg-custom-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <h4 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2"><i class="fa-solid fa-id-card text-green-600"></i> Informasi Akun</h4>
            <form method="POST" action="profil_process.php" class="space-y-4">
                <input type="hidden" name="action" value="update_profil">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" required value="<?= esc($user['nama']) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Username</label>
                    <input type="text" name="username" required value="<?= esc($user['username']) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-anim btn-gradient px-6 py-2.5 text-white rounded-xl text-xs font-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <!-- Form ganti password -->
        <div class="bg-custom-card bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <h4 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2"><i class="fa-solid fa-lock text-orange-500"></i> Ganti Kata Sandi</h4>
            <form method="POST" action="profil_process.php" class="space-y-4">
                <input type="hidden" name="action" value="update_password">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi Saat Ini</label>
                    <input type="password" name="password_lama" required placeholder="Masukkan kata sandi saat ini" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kata Sandi Baru</label>
                        <input type="password" name="password_baru" required minlength="6" placeholder="Minimal 6 karakter" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ulangi Kata Sandi Baru</label>
                        <input type="password" name="password_konfirmasi" required minlength="6" placeholder="Ulangi kata sandi baru" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-green-500 text-sm font-medium">
                    </div>
                </div>
                <p class="text-[11px] text-slate-400"><i class="fa-solid fa-shield-halved mr-1"></i> Kata sandi baru disimpan dalam bentuk terenkripsi (bcrypt), tidak pernah disimpan sebagai teks biasa.</p>
                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-anim px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white rounded-xl text-xs font-bold shadow-md shadow-orange-500/20">Ubah Kata Sandi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/assets/footer.php'; ?>
