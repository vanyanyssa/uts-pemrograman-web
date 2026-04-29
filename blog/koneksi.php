<?php
// koneksi.php
$host = 'localhost';
$user = 'root';
$pass = '';           
$db   = 'db_blog';

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");

// ==================== VALIDASI GAMBAR DENGAN FINFO ====================
function validateImage($file) {
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        return ['status' => false, 'message' => 'Tidak ada file yang diupload'];
    }

    // Cek ukuran maksimal 2MB
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['status' => false, 'message' => 'Ukuran file maksimal 2 MB'];
    }

    // Validasi tipe file menggunakan finfo (WAJIB sesuai soal)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg', 'image/png', 'image/gif'];

    if (!in_array($mime, $allowed)) {
        return ['status' => false, 'message' => 'Hanya file JPG, JPEG, PNG, dan GIF yang diizinkan'];
    }

    return ['status' => true];
}
?>