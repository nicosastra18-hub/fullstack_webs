<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('profil.php');
}

$action = $_POST['action'] ?? '';
$userId = $_SESSION['user_id'];

try {
    if ($action === 'update_profil') {
        $nama     = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');

        if ($nama === '' || $username === '') {
            setFlash('error', 'Nama dan username wajib diisi.');
            redirect('profil.php');
        }

        // Pastikan username tidak dipakai user lain
        $cek = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $cek->execute([$username, $userId]);
        if ($cek->fetch()) {
            setFlash('error', 'Username "' . $username . '" sudah dipakai akun lain.');
            redirect('profil.php');
        }

        $stmt = $pdo->prepare("UPDATE users SET nama = ?, username = ? WHERE id = ?");
        $stmt->execute([$nama, $username, $userId]);

        $_SESSION['user_nama'] = $nama;
        setFlash('success', 'Profil berhasil diperbarui.');

    } elseif ($action === 'update_password') {
        $passwordLama   = $_POST['password_lama'] ?? '';
        $passwordBaru   = $_POST['password_baru'] ?? '';
        $passwordKonfirmasi = $_POST['password_konfirmasi'] ?? '';

        if ($passwordLama === '' || $passwordBaru === '' || $passwordKonfirmasi === '') {
            setFlash('error', 'Semua kolom kata sandi wajib diisi.');
            redirect('profil.php');
        }

        if (strlen($passwordBaru) < 6) {
            setFlash('error', 'Kata sandi baru minimal 6 karakter.');
            redirect('profil.php');
        }

        if ($passwordBaru !== $passwordKonfirmasi) {
            setFlash('error', 'Konfirmasi kata sandi baru tidak cocok.');
            redirect('profil.php');
        }

        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $current = $stmt->fetch();

        if (!$current || !password_verify($passwordLama, $current['password'])) {
            setFlash('error', 'Kata sandi saat ini salah.');
            redirect('profil.php');
        }

        // Hash pakai bcrypt (password_hash default algorithm = bcrypt)
        $hashBaru = password_hash($passwordBaru, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashBaru, $userId]);

        setFlash('success', 'Kata sandi berhasil diubah.');
    }
} catch (PDOException $e) {
    setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
}

redirect('profil.php');
