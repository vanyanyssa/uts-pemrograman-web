<?php

require_once 'koneksi.php';

header('Content-Type: application/json');

$sql = "SELECT 
            p.id, 
            p.nama_depan, 
            p.nama_belakang, 
            p.user_name, 
            p.password,
            p.foto,
            COUNT(a.id) AS jumlah_artikel
        FROM penulis p
        LEFT JOIN artikel a ON p.id = a.id_penulis
        GROUP BY p.id, p.nama_depan, p.nama_belakang, p.user_name, p.password, p.foto
        ORDER BY p.nama_depan ASC";

$result = $mysqli->query($sql);

if (!$result) {
    echo json_encode(['status' => 'error', 'message' => 'Query gagal: ' . $mysqli->error]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>