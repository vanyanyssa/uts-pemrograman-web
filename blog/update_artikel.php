<?php

require_once 'koneksi.php';
header('Content-Type: application/json');

$id          = (int)($_POST['id'] ?? 0);
$id_penulis  = (int)($_POST['id_penulis'] ?? 0);
$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$judul       = trim($_POST['judul'] ?? '');
$isi         = trim($_POST['isi'] ?? '');
$gambar      = $_FILES['gambar'] ?? null;

if ($id === 0 || empty($judul) || empty($isi) || $id_penulis === 0 || $id_kategori === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

// Jika ada gambar baru, validasi dan upload
$gambar_name = null;
if ($gambar && $gambar['error'] === 0) {
    $validation = validateImage($gambar);   // dari koneksi.php
    if (!$validation['status']) {
        echo json_encode(['status' => 'error', 'message' => $validation['message']]);
        exit;
    }
    $gambar_name = time() . '_' . basename($gambar['name']);
    move_uploaded_file($gambar['tmp_name'], 'uploads_artikel/' . $gambar_name);
}

if ($gambar_name) {
    $sql = "UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("iisssi", $id_penulis, $id_kategori, $judul, $isi, $gambar_name, $id);
} else {
    $sql = "UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=? WHERE id=?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("iissi", $id_penulis, $id_kategori, $judul, $isi, $id);
}

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Artikel berhasil diperbarui']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui artikel']);
}
$stmt->close();
?>