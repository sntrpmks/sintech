<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Akses ditolak.']);
    exit;
}

include '../config/db.php';

header('Content-Type: application/json');

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

if (!is_numeric($bulan) || $bulan < 1 || $bulan > 12 || !is_numeric($tahun) || $tahun < 1900 || $tahun > 2100) {
    http_response_code(400);
    echo json_encode(['error' => 'Bulan atau tahun tidak valid.']);
    exit;
}

$kategoriList = ['Processor', 'RAM', 'Graphics Card', 'Motherboard', 'Power Supply', 'Casing', 'Storage', 'Software', 'Lainnya'];
$data = [];

foreach($kategoriList as $kat) {
    $q = mysqli_query($koneksi, "SELECT SUM(dt.qty * p.harga) as total 
        FROM detail_transaksi dt 
        JOIN produk p ON dt.produk_id = p.id 
        JOIN transaksi t ON dt.transaksi_id = t.id
        WHERE p.kategori = '$kat' 
        AND MONTH(t.tanggal) = '$bulan' 
        AND YEAR(t.tanggal) = '$tahun'");
    
    $result = mysqli_fetch_assoc($q);
    $data[] = (float)($result['total'] ?? 0);
}

echo json_encode([
    'labels' => $kategoriList,
    'data' => $data
]);

mysqli_close($koneksi);
?> 