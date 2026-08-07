<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('ibu_hamil.php');
}

$action = $_POST['action'] ?? '';
$validRisiko = ['Normal', 'Risiko Tinggi'];

try {
    if ($action === 'add') {
        $nama   = trim($_POST['nama'] ?? '');
        $usia   = trim($_POST['usia_kehamilan'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $risiko = in_array($_POST['status_risiko'] ?? '', $validRisiko) ? $_POST['status_risiko'] : 'Normal';

        if ($nama === '' || $usia === '' || $alamat === '') {
            setFlash('error', 'Semua kolom wajib diisi.');
            redirect('ibu_hamil.php');
        }

        $stmt = $pdo->prepare("INSERT INTO ibu_hamil (nama, usia_kehamilan, alamat, status_risiko) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nama, $usia, $alamat, $risiko]);
        setFlash('success', 'Data ibu hamil "' . $nama . '" berhasil ditambahkan.');

    } elseif ($action === 'edit') {
        $id     = (int)($_POST['id'] ?? 0);
        $nama   = trim($_POST['nama'] ?? '');
        $usia   = trim($_POST['usia_kehamilan'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $risiko = in_array($_POST['status_risiko'] ?? '', $validRisiko) ? $_POST['status_risiko'] : 'Normal';

        if ($id <= 0 || $nama === '' || $usia === '' || $alamat === '') {
            setFlash('error', 'Data tidak valid.');
            redirect('ibu_hamil.php');
        }

        $stmt = $pdo->prepare("UPDATE ibu_hamil SET nama = ?, usia_kehamilan = ?, alamat = ?, status_risiko = ? WHERE id = ?");
        $stmt->execute([$nama, $usia, $alamat, $risiko, $id]);
        setFlash('success', 'Data ibu hamil "' . $nama . '" berhasil diperbarui.');

    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM ibu_hamil WHERE id = ?");
            $stmt->execute([$id]);
            setFlash('success', 'Data ibu hamil berhasil dihapus.');
        }
    }
} catch (PDOException $e) {
    setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
}

redirect('ibu_hamil.php');
