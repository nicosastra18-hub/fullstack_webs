<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('jadwal.php');
}

$action = $_POST['action'] ?? '';

try {
    if ($action === 'add') {
        $nama    = trim($_POST['nama_kegiatan'] ?? '');
        $tanggal = $_POST['tanggal'] ?? '';
        $waktu   = $_POST['waktu'] ?? '';
        $lokasi  = trim($_POST['lokasi'] ?? '');
        $ket     = trim($_POST['keterangan'] ?? '');

        if ($nama === '' || $tanggal === '' || $waktu === '' || $lokasi === '') {
            setFlash('error', 'Nama kegiatan, tanggal, waktu, dan lokasi wajib diisi.');
            redirect('jadwal.php');
        }

        $stmt = $pdo->prepare("INSERT INTO jadwal_kegiatan (nama_kegiatan, tanggal, waktu, lokasi, keterangan) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nama, $tanggal, $waktu, $lokasi, $ket ?: null]);
        setFlash('success', 'Kegiatan "' . $nama . '" berhasil ditambahkan.');

    } elseif ($action === 'edit') {
        $id      = (int)($_POST['id'] ?? 0);
        $nama    = trim($_POST['nama_kegiatan'] ?? '');
        $tanggal = $_POST['tanggal'] ?? '';
        $waktu   = $_POST['waktu'] ?? '';
        $lokasi  = trim($_POST['lokasi'] ?? '');
        $ket     = trim($_POST['keterangan'] ?? '');

        if ($id <= 0 || $nama === '' || $tanggal === '' || $waktu === '' || $lokasi === '') {
            setFlash('error', 'Data tidak valid.');
            redirect('jadwal.php');
        }

        $stmt = $pdo->prepare("UPDATE jadwal_kegiatan SET nama_kegiatan = ?, tanggal = ?, waktu = ?, lokasi = ?, keterangan = ? WHERE id = ?");
        $stmt->execute([$nama, $tanggal, $waktu, $lokasi, $ket ?: null, $id]);
        setFlash('success', 'Jadwal "' . $nama . '" berhasil diperbarui.');

    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM jadwal_kegiatan WHERE id = ?");
            $stmt->execute([$id]);
            setFlash('success', 'Jadwal kegiatan berhasil dihapus.');
        }
    }
} catch (PDOException $e) {
    setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
}

redirect('jadwal.php');
