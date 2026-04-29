<?php

require_once 'koneksi.php';
header('Content-Type: application/json');

$id = (int)($_POST['id'] ?? 0);

if ($id === 0) {
    echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
    exit;
}

// Cek apakah penulis masih punya artikel
$stmt = $mysqli->prepare("SELECT COUNT(*) as total FROM artikel WHERE id_penulis = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if ($row['total'] > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Penulis tidak dapat dihapus karena masih memiliki artikel']);
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM penulis WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Penulis berhasil dihapus']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus penulis']);
}
$stmt->close();
?>