<?php
/**
 * includes/functions.php
 * Kumpulan fungsi bantu yang dipakai di seluruh halaman.
 */

function esc($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/** Badge warna untuk status gizi balita */
function badgeGizi($status) {
    $map = [
        'Gizi Baik'        => 'emerald',
        'Gizi Kurang'      => 'amber',
        'Gizi Buruk'       => 'rose',
        'Belum Diperiksa'  => 'slate',
    ];
    $color = $map[$status] ?? 'slate';
    return "<span class=\"badge-status badge-{$color}\">" . esc($status) . "</span>";
}

/** Badge warna untuk status risiko kehamilan */
function badgeRisiko($status) {
    $color = $status === 'Risiko Tinggi' ? 'amber' : 'emerald';
    $pulse = $status === 'Risiko Tinggi' ? ' animate-pulse' : '';
    return "<span class=\"badge-status badge-{$color}{$pulse}\">" . esc($status) . "</span>";
}
