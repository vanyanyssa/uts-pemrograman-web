<?php

require_once 'koneksi.php';

header('Content-Type: application/json');

$id = $_POST['id'] ?? 0;

if (empty($id)) {
    echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
    exit;
}

// Cek apakah kategori masih dipakai di artikel
$stmt = $mysqli->prepare("SELECT COUNT(*) as total FROM artikel WHERE id_kategori = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row['total'] > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Kategori tidak dapat dihapus karena masih digunakan di artikel']);
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM kategori_artikel WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil dihapus']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus kategori']);
}

$stmt->close();
?>