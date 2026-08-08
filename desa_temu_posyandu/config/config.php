<?php
/**
 * config/config.php
 * Konfigurasi koneksi database MySQL — fleksibel untuk localhost, hosting, atau cloud DB.
 *
 * Cara pakai:
 * - Localhost/XAMPP: biarkan default di bawah, tidak perlu ubah apa-apa.
 * - Hosting/cloud (Railway, Aiven, Clever Cloud, cPanel, dll): copy .env.example
 *   jadi .env, isi kredensialnya. Config ini otomatis membacanya.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Ambil environment variable atau baca dari file .env, fallback ke default */
function env_or($key, $default) {
    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return $value;
    }
    static $envFile = null;
    if ($envFile === null) {
        $envFile = [];
        $path = __DIR__ . '/../.env';
        if (file_exists($path)) {
            foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }
                [$k, $v] = explode('=', $line, 2);
                $envFile[trim($k)] = trim($v);
            }
        }
    }
    return $envFile[$key] ?? $default;
}

// ==== KONFIGURASI DATABASE (otomatis: .env > environment var > default localhost) ====
define('DB_HOST', env_or('DB_HOST', 'localhost'));
define('DB_PORT', env_or('DB_PORT', '3306'));
define('DB_NAME', env_or('DB_NAME', 'desa_temu_posyandu'));
define('DB_USER', env_or('DB_USER', 'root'));
define('DB_PASS', env_or('DB_PASS', ''));

// ==== KONFIGURASI APLIKASI ====
define('APP_NAME', 'DESA TEMU POSYANDU');
define('BASE_URL', env_or('APP_URL', 'http://localhost/desa-temu-posyandu'));

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("
        <div style='font-family:sans-serif;max-width:600px;margin:60px auto;padding:24px;
                    border:1px solid #f43f5e;background:#fff1f2;border-radius:12px;color:#881337'>
            <h2 style='margin-top:0'>Koneksi Database Gagal</h2>
            <p>Pastikan MySQL sudah menyala dan database <b>" . DB_NAME . "</b> sudah di-import.</p>
            <p style='font-size:13px;color:#9f1239'>Detail: " . htmlspecialchars($e->getMessage()) . "</p>
            <p style='font-size:13px'>Cek kredensial di file <code>.env</code> (copy dari <code>.env.example</code>),
               atau import <code>database/desa_temu_posyandu.sql</code> lewat phpMyAdmin terlebih dahulu.</p>
        </div>
    ");
}
