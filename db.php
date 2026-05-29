<?php
// =============================================
// db.php — Koneksi ke MySQL
// Sesuaikan host, user, password jika perlu
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // ganti sesuai user MySQL kamu
define('DB_PASS', '');           // ganti sesuai password MySQL kamu
define('DB_NAME', 'pneumonia_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:20px;background:#fee;color:#c00;border-radius:8px;">
        ❌ Koneksi database gagal: ' . $conn->connect_error . '
        <br><small>Cek konfigurasi di db.php</small>
    </div>');
}

$conn->set_charset('utf8mb4');
