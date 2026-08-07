<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('imunisasi.php');
}

$action = $_POST['action'] ?? '';
$validStatus = ['Sudah', 'Belum', 'Ditunda'];

try {
    if ($action === 'add') {
        $balitaId = (int)($_POST['balita_id'] ?? 0);
        $jenis    = trim($_POST['jenis_imunisasi'] ?? '');
        $tanggal  = $_POST['tanggal'] ?? '';
        $status   = in_array($_POST['status'] ?? '', $validStatus) ? $_POST['status'] : 'Belum';
        $catatan  = trim($_POST['catatan'] ?? '');

        if ($balitaId <= 0 || $jenis === '' || $tanggal === '') {
            setFlash('error', 'Balita, jenis imunisasi, dan tanggal wajib diisi.');
            redirect('imunisasi.php');
        }

        $stmt = $pdo->prepare("INSERT INTO imunisasi (balita_id, jenis_imunisasi, tanggal, status, catatan) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$balitaId, $jenis, $tanggal, $status, $catatan ?: null]);
        setFlash('success', 'Catatan imunisasi "' . $jenis . '" berhasil ditambahkan.');

    } elseif ($action === 'edit') {
        $id       = (int)($_POST['id'] ?? 0);
        $balitaId = (int)($_POST['balita_id'] ?? 0);
        $jenis    = trim($_POST['jenis_imunisasi'] ?? '');
        $tanggal  = $_POST['tanggal'] ?? '';
        $status   = in_array($_POST['status'] ?? '', $validStatus) ? $_POST['status'] : 'Belum';
        $catatan  = trim($_POST['catatan'] ?? '');

        if ($id <= 0 || $balitaId <= 0 || $jenis === '' || $tanggal === '') {
            setFlash('error', 'Data tidak valid.');
            redirect('imunisasi.php');
        }

        $stmt = $pdo->prepare("UPDATE imunisasi SET balita_id = ?, jenis_imunisasi = ?, tanggal = ?, status = ?, catatan = ? WHERE id = ?");
        $stmt->execute([$balitaId, $jenis, $tanggal, $status, $catatan ?: null, $id]);
        setFlash('success', 'Catatan imunisasi berhasil diperbarui.');

    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM imunisasi WHERE id = ?");
            $stmt->execute([$id]);
            setFlash('success', 'Catatan imunisasi berhasil dihapus.');
        }
    }
} catch (PDOException $e) {
    setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
}

redirect('imunisasi.php');
