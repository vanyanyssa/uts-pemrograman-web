<?php

require_once 'koneksi.php';
header('Content-Type: application/json');

$id            = (int)($_POST['id'] ?? 0);
$nama_depan    = trim($_POST['nama_depan'] ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name     = trim($_POST['user_name'] ?? '');
$password      = $_POST['password'] ?? '';
$foto          = $_FILES['foto'] ?? null;

if (empty($nama_depan) || empty($nama_belakang) || empty($user_name) || $id === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

// Validasi dan upload foto baru jika ada
$foto_name = null;
if ($foto && $foto['error'] === 0) {
    $validation = validateImage($foto);
    if (!$validation['status']) {
        echo json_encode(['status' => 'error', 'message' => $validation['message']]);
        exit;
    }

    $foto_name = time() . '_' . basename($foto['name']);
    $target = 'uploads_penulis/' . $foto_name;

    if (!move_uploaded_file($foto['tmp_name'], $target)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengupload foto']);
        exit;
    }
}

// Update data
if (!empty($password)) {
    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $sql = "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=COALESCE(?, foto) WHERE id=?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sssssi", $nama_depan, $nama_belakang, $user_name, $hashed, $foto_name, $id);
} else {
    $sql = "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, foto=COALESCE(?, foto) WHERE id=?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ssssi", $nama_depan, $nama_belakang, $user_name, $foto_name, $id);
}

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Data penulis berhasil diperbarui']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui data penulis']);
}

$stmt->close();
?>