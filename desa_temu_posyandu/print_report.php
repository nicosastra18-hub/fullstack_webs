<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$balita   = $pdo->query("SELECT * FROM balita ORDER BY id ASC")->fetchAll();
$ibuHamil = $pdo->query("SELECT * FROM ibu_hamil ORDER BY id ASC")->fetchAll();
$petugas  = $pdo->query("SELECT * FROM petugas ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Posyandu - Cetak</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; color: #1e293b; }
        h1 { font-size: 20px; margin-bottom: 2px; }
        p.sub { color: #64748b; font-size: 12px; margin-top: 0; margin-bottom: 20px; }
        h2 { font-size: 14px; background: #0f766e; color: #fff; padding: 8px 12px; border-radius: 6px; margin-top: 28px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 10px; text-align: left; }
        th { background: #f1f5f9; }
        .print-btn { margin-bottom: 20px; padding: 10px 18px; background:#0d9488; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:bold; }
        @media print { .print-btn { display: none; } }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>
    <h1>Laporan Data Posyandu</h1>
    <p class="sub">Dicetak pada <?= date('d F Y, H:i') ?> WIB — DDESA TEMU POSYANDU</p>

    <h2>Data Balita</h2>
    <table>
        <thead><tr><th>No</th><th>Nama Balita</th><th>Usia</th><th>Orang Tua</th><th>Status Gizi</th></tr></thead>
        <tbody>
        <?php $no = 1; foreach ($balita as $r): ?>
            <tr><td><?= $no++ ?></td><td><?= esc($r['nama']) ?></td><td><?= (int)$r['usia_bulan'] ?> Bulan</td><td><?= esc($r['nama_ortu']) ?></td><td><?= esc($r['status_gizi']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Data Ibu Hamil</h2>
    <table>
        <thead><tr><th>No</th><th>Nama Ibu</th><th>Usia Kehamilan</th><th>Alamat</th><th>Status Risiko</th></tr></thead>
        <tbody>
        <?php $no = 1; foreach ($ibuHamil as $r): ?>
            <tr><td><?= $no++ ?></td><td><?= esc($r['nama']) ?></td><td><?= esc($r['usia_kehamilan']) ?></td><td><?= esc($r['alamat']) ?></td><td><?= esc($r['status_risiko']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Data Petugas</h2>
    <table>
        <thead><tr><th>No</th><th>Nama Petugas</th><th>Jabatan</th><th>No. Telepon</th></tr></thead>
        <tbody>
        <?php $no = 1; foreach ($petugas as $r): ?>
            <tr><td><?= $no++ ?></td><td><?= esc($r['nama']) ?></td><td><?= esc($r['jabatan']) ?></td><td><?= esc($r['telepon']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
