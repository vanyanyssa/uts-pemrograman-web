<?php

require_once 'koneksi.php';

header('Content-Type: application/json');

$nama_kategori = trim($_POST['nama_kategori'] ?? '');
$keterangan    = trim($_POST['keterangan'] ?? '');

if (empty($nama_kategori)) {
    echo json_encode(['status' => 'error', 'message' => 'Nama kategori wajib diisi']);
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
$stmt->bind_param("ss", $nama_kategori, $keterangan);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil ditambahkan']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menambahkan kategori']);
}

$stmt->close();
?>