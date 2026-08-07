<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$type = $_GET['type'] ?? '';
$allowed = ['balita', 'ibu_hamil', 'petugas'];
if (!in_array($type, $allowed)) {
    die('Jenis data tidak valid.');
}

$filename = $type . '_' . date('Y-m-d') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
// BOM supaya karakter terbaca benar di Excel
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

if ($type === 'balita') {
    fputcsv($output, ['No', 'Nama Balita', 'Usia (Bulan)', 'Nama Orang Tua', 'Status Gizi']);
    $rows = $pdo->query("SELECT * FROM balita ORDER BY id ASC")->fetchAll();
    $no = 1;
    foreach ($rows as $r) {
        fputcsv($output, [$no++, $r['nama'], $r['usia_bulan'], $r['nama_ortu'], $r['status_gizi']]);
    }
} elseif ($type === 'ibu_hamil') {
    fputcsv($output, ['No', 'Nama Ibu', 'Usia Kehamilan', 'Alamat', 'Status Risiko']);
    $rows = $pdo->query("SELECT * FROM ibu_hamil ORDER BY id ASC")->fetchAll();
    $no = 1;
    foreach ($rows as $r) {
        fputcsv($output, [$no++, $r['nama'], $r['usia_kehamilan'], $r['alamat'], $r['status_risiko']]);
    }
} elseif ($type === 'petugas') {
    fputcsv($output, ['No', 'Nama Petugas', 'Jabatan', 'No. Telepon']);
    $rows = $pdo->query("SELECT * FROM petugas ORDER BY id ASC")->fetchAll();
    $no = 1;
    foreach ($rows as $r) {
        fputcsv($output, [$no++, $r['nama'], $r['jabatan'], $r['telepon']]);
    }
}

fclose($output);
exit;
