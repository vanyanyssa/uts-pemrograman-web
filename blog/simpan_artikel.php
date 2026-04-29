<?php

require_once 'koneksi.php';
header('Content-Type: application/json');

date_default_timezone_set('Asia/Jakarta');

// Generate hari_tanggal
$hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

$sekarang = new DateTime();
$hari_tanggal = $hari[$sekarang->format('w')] . ", " . 
                $sekarang->format('j') . " " . 
                $bulan[(int)$sekarang->format('n')] . " " . 
                $sekarang->format('Y') . " | " . 
                $sekarang->format('H:i');

$id_penulis  = (int)($_POST['id_penulis'] ?? 0);
$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$judul       = trim($_POST['judul'] ?? '');
$isi         = trim($_POST['isi'] ?? '');
$gambar      = $_FILES['gambar'] ?? null;

if (empty($judul) || empty($isi) || $id_penulis === 0 || $id_kategori === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Judul, isi, penulis, dan kategori wajib diisi']);
    exit;
}

if (!$gambar || $gambar['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'message' => 'Gambar artikel wajib diunggah']);
    exit;
}

// Validasi gambar dengan finfo
$validation = validateImage($gambar);
if (!$validation['status']) {
    echo json_encode(['status' => 'error', 'message' => $validation['message']]);
    exit;
}

$gambar_name = time() . '_' . basename($gambar['name']);
$target = 'uploads_artikel/' . $gambar_name;

if (!move_uploaded_file($gambar['tmp_name'], $target)) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengupload gambar artikel']);
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iissss", $id_penulis, $id_kategori, $judul, $isi, $gambar_name, $hari_tanggal);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Artikel berhasil ditambahkan']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan artikel']);
}
$stmt->close();
?>