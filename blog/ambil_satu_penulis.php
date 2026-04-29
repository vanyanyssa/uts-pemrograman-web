<?php

require_once 'koneksi.php';
header('Content-Type: application/json');

$id = (int)($_GET['id'] ?? 0);

$stmt = $mysqli->prepare("SELECT id, nama_depan, nama_belakang, user_name, foto FROM penulis WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode($data ?: ['status' => 'error', 'message' => 'Data tidak ditemukan']);
$stmt->close();
?>