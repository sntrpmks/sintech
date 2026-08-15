<?php
session_start();
if (!isset($_SESSION['login'])) header("Location: login.php");
include '../config/db.php';
if (isset($_GET['hapus']) && $_SESSION['user']['role'] == 'admin') {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM detail_transaksi WHERE produk_id='$id'");
    mysqli_query($koneksi, "DELETE FROM produk WHERE id='$id'");
    header("Location: laporan.php");
    exit;
}
$q = mysqli_query($koneksi, "SELECT * FROM produk");
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Barang</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .laporan-card {background:#fff;padding:32px 36px;border-radius:16px;box-shadow:0 2px 16px rgba(25,114,120,0.10);max-width:700px;margin-bottom:24px;}
        .laporan-card h2 {margin-top:0;margin-bottom:18px;color:#197278;}
        .laporan-card table {width:100%;margin-top:10px;border-collapse: separate; border-spacing: 0;}
        .laporan-card th {background:#197278;color:#fff;font-weight:bold;text-align:left;padding:12px 15px;}
        .laporan-card td {padding:10px 15px;text-align:left;border-bottom:1px solid #eee;}
        .laporan-card th:first-child { border-top-left-radius: 10px; }
        .laporan-card th:last-child { border-top-right-radius: 10px; }
        .laporan-card tr:last-child td { border-bottom: none; }
        .laporan-card tr:nth-child(even) { background:#f9f9f9; }
        .btn-hapus {background:#e74c3c;color:#fff;padding:6px 12px;border:none;border-radius:6px;cursor:pointer;font-weight:normal;transition:background .2s;font-size:0.9em;}
        .btn-hapus:hover {background:#b71c1c;}
        .btn-edit {background:#197278;color:#fff;padding:6px 12px;border:none;border-radius:6px;cursor:pointer;font-weight:normal;transition:background .2s;font-size:0.9em;}
        .btn-edit:hover {background:#1251a3;}
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="content">
    <div class="laporan-card">
    <h2>Laporan Stok Barang</h2>
    <table border="0" cellpadding="0" cellspacing="0">
        <thead>
            <tr><th>No</th><th>Nama Barang</th><th>Harga</th><th>Stok</th><?php if($user['role']=='admin') echo '<th>Aksi</th>'; ?></tr>
        </thead>
        <tbody>
        <?php $no=1; while($d = mysqli_fetch_assoc($q)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama'] ?></td>
            <td>Rp. <?= number_format($d['harga']) ?></td>
            <td><?= $d['stok'] ?></td>
            <?php if($user['role']=='admin'): ?>
            <td>
                <div style="display:flex; gap: 4px;">
                    <a href="edit_produk.php?id=<?= $d['id'] ?>" class="btn-edit">Edit</a>
                    <a href="laporan.php?hapus=<?= $d['id'] ?>" class="btn-hapus" onclick="return confirm('Hapus barang ini?')">Hapus</a>
                </div>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html> 