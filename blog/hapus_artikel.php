<?php

require_once 'koneksi.php';
header('Content-Type: application/json');

$id = (int)($_POST['id'] ?? 0);

if ($id === 0) {
    echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
    exit;
}

// Ambil nama gambar sebelum dihapus
$stmt = $mysqli->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row && $row['gambar'] && $row['gambar'] !== '') {
    $file = 'uploads_artikel/' . $row['gambar'];
    if (file_exists($file)) {
        unlink($file);
    }
}

$stmt = $mysqli->prepare("DELETE FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Artikel berhasil dihapus']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus artikel']);
}
$stmt->close();
?>