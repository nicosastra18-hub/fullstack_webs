<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('balita.php');
}

$action = $_POST['action'] ?? '';
$validGizi = ['Gizi Baik', 'Gizi Kurang', 'Gizi Buruk', 'Belum Diperiksa'];

try {
    if ($action === 'add') {
        $nama = trim($_POST['nama'] ?? '');
        $usia = (int)($_POST['usia_bulan'] ?? 0);
        $ortu = trim($_POST['nama_ortu'] ?? '');
        $gizi = in_array($_POST['status_gizi'] ?? '', $validGizi) ? $_POST['status_gizi'] : 'Belum Diperiksa';

        if ($nama === '' || $ortu === '') {
            setFlash('error', 'Nama balita dan orang tua wajib diisi.');
            redirect('balita.php');
        }

        $stmt = $pdo->prepare("INSERT INTO balita (nama, usia_bulan, nama_ortu, status_gizi) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nama, $usia, $ortu, $gizi]);
        setFlash('success', 'Data balita "' . $nama . '" berhasil ditambahkan.');

    } elseif ($action === 'edit') {
        $id   = (int)($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $usia = (int)($_POST['usia_bulan'] ?? 0);
        $ortu = trim($_POST['nama_ortu'] ?? '');
        $gizi = in_array($_POST['status_gizi'] ?? '', $validGizi) ? $_POST['status_gizi'] : 'Belum Diperiksa';

        if ($id <= 0 || $nama === '' || $ortu === '') {
            setFlash('error', 'Data tidak valid.');
            redirect('balita.php');
        }

        $stmt = $pdo->prepare("UPDATE balita SET nama = ?, usia_bulan = ?, nama_ortu = ?, status_gizi = ? WHERE id = ?");
        $stmt->execute([$nama, $usia, $ortu, $gizi, $id]);
        setFlash('success', 'Data balita "' . $nama . '" berhasil diperbarui.');

    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM balita WHERE id = ?");
            $stmt->execute([$id]);
            setFlash('success', 'Data balita berhasil dihapus.');
        }
    }
} catch (PDOException $e) {
    setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
}

redirect('balita.php');
