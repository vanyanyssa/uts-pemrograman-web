<?php

require_once 'koneksi.php';

header('Content-Type: application/json');

$sql = "SELECT id, nama_kategori, keterangan FROM kategori_artikel ORDER BY nama_kategori ASC";
$result = $mysqli->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>