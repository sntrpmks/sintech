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

$days_in_month = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
$labels = range(1, $days_in_month);
$data = [];

for ($i = 1; $i <= $days_in_month; $i++) {
    $date = sprintf('%04d-%02d-%02d', $tahun, $bulan, $i);
    $q = mysqli_query($koneksi, "SELECT SUM(total) as total FROM transaksi WHERE DATE(tanggal) = '$date'");
    $result = mysqli_fetch_assoc($q);
    $data[] = (float)($result['total'] ?? 0);
}

echo json_encode([
    'labels' => $labels,
    'data' => $data
]);

mysqli_close($koneksi);
?> 