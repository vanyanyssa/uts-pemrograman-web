<?php

require_once 'koneksi.php';

header('Content-Type: application/json');

$id = $_GET['id'] ?? 0;

$stmt = $mysqli->prepare("SELECT id, nama_kategori, keterangan FROM kategori_artikel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode($data ?: ['status' => 'error', 'message' => 'Data tidak ditemukan']);
$stmt->close();
?>