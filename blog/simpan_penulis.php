<?php

require_once 'koneksi.php';
header('Content-Type: application/json');

$nama_depan    = trim($_POST['nama_depan'] ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name     = trim($_POST['user_name'] ?? '');
$password      = $_POST['password'] ?? '';
$foto          = $_FILES['foto'] ?? null;

if (empty($nama_depan) || empty($nama_belakang) || empty($user_name) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Nama depan, belakang, username, dan password wajib diisi']);
    exit;
}

// Cek username sudah ada
$stmt = $mysqli->prepare("SELECT id FROM penulis WHERE user_name = ?");
$stmt->bind_param("s", $user_name);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Username sudah digunakan']);
    exit;
}

$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Proses upload foto dengan validasi finfo
$foto_name = 'default.png';
if ($foto && $foto['error'] === 0) {
    $validation = validateImage($foto);
    if (!$validation['status']) {
        echo json_encode(['status' => 'error', 'message' => $validation['message']]);
        exit;
    }

    $foto_name = time() . '_' . basename($foto['name']);
    $target_dir = 'uploads_penulis/';
    $target = $target_dir . $foto_name;

    if (!move_uploaded_file($foto['tmp_name'], $target)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengupload foto']);
        exit;
    }
}

$stmt = $mysqli->prepare("INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nama_depan, $nama_belakang, $user_name, $hashed_password, $foto_name);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Penulis berhasil ditambahkan']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan penulis']);
}

$stmt->close();
?>