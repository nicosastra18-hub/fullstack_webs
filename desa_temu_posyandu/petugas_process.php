<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('petugas.php');
}

$action = $_POST['action'] ?? '';

try {
    if ($action === 'add') {
        $nama    = trim($_POST['nama'] ?? '');
        $jabatan = trim($_POST['jabatan'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $dusun   = trim($_POST['dusun'] ?? '');
        $desa    = trim($_POST['desa'] ?? '') ?: 'Temu';

        if ($nama === '' || $jabatan === '' || $telepon === '') {
            setFlash('error', 'Nama, jabatan, dan telepon wajib diisi.');
            redirect('petugas.php');
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Format email tidak valid.');
            redirect('petugas.php');
        }

        $stmt = $pdo->prepare("INSERT INTO petugas (nama, jabatan, telepon, email, dusun, desa) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nama, $jabatan, $telepon, $email ?: null, $dusun ?: null, $desa]);
        setFlash('success', 'Petugas "' . $nama . '" berhasil ditambahkan.');

    } elseif ($action === 'edit') {
        $id      = (int)($_POST['id'] ?? 0);
        $nama    = trim($_POST['nama'] ?? '');
        $jabatan = trim($_POST['jabatan'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $dusun   = trim($_POST['dusun'] ?? '');
        $desa    = trim($_POST['desa'] ?? '') ?: 'Temu';

        if ($id <= 0 || $nama === '' || $jabatan === '' || $telepon === '') {
            setFlash('error', 'Data tidak valid.');
            redirect('petugas.php');
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Format email tidak valid.');
            redirect('petugas.php');
        }

        $stmt = $pdo->prepare("UPDATE petugas SET nama = ?, jabatan = ?, telepon = ?, email = ?, dusun = ?, desa = ? WHERE id = ?");
        $stmt->execute([$nama, $jabatan, $telepon, $email ?: null, $dusun ?: null, $desa, $id]);
        setFlash('success', 'Data petugas "' . $nama . '" berhasil diperbarui.');

    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM petugas WHERE id = ?");
            $stmt->execute([$id]);
            setFlash('success', 'Data petugas berhasil dihapus.');
        }
    }
} catch (PDOException $e) {
    setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
}

redirect('petugas.php');
