<?php
session_start();
if (!isset($_SESSION['login']) || !isset($_SESSION['nota'])) header("Location: transaksi.php");
include '../config/db.php';
$id = $_SESSION['nota'];
$q = mysqli_query($koneksi, "SELECT t.*, u.username FROM transaksi t JOIN user u ON t.user_id=u.id WHERE t.id='$id'");
$trans = mysqli_fetch_assoc($q);
$q2 = mysqli_query($koneksi, "SELECT d.*, p.nama, p.harga FROM detail_transaksi d JOIN produk p ON d.produk_id=p.id WHERE d.transaksi_id='$id'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nota Transaksi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .nota-box {max-width:420px;margin:20px auto;background:#fff;padding:20px 28px;border-radius:0;box-shadow:none;font-family: 'Courier New', Courier, monospace; font-size: 12px;}
        .nota-header {text-align:center;margin-bottom:15px;}
        .nota-header h2 {margin:0;color:#000;font-size:1.3em;}
        .nota-header small {color:#555;display: block; margin-top: 3px;}
        .nota-table {width:100%;margin:15px 0 8px 0;border-collapse:collapse;}
        .nota-table th, .nota-table td {padding:4px 0;text-align:left;}
        .nota-table th {border-bottom: 1px dashed #555;}
        .nota-table td {border-bottom: none;}
        .nota-footer {margin-top:15px;text-align:right;}
        .nota-footer .kembalian {font-size:1.1em;font-weight:bold;}
        .nota-footer .uang {font-size:1em;}
        .nota-footer hr {margin:8px 0;border-top: 1px dashed #555;}
        .nota-action { margin-top: 20px; text-align: center; }
        @media print {
            body {background:#fff;margin:0;padding:10px;}
            .sidebar, .content h2, .nota-action {display:none;}
            .nota-box {box-shadow:none;margin:0;padding:0;}
            .nota-table th, .nota-table td {border-bottom: 1px dashed #000;}
            .nota-table th {border-bottom: 1px dashed #000;}
            .nota-footer hr {border-top: 1px dashed #000;}
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="content">
    <div class="nota-box">
        <div class="nota-header">
            <h2>SINTECH COMPUTER</h2>
            <small>Jl. Bhayangkara No. 12, Wonosobo, Jawa Tengah.</small>
            <small>Telp: (0286) 321219</small>
            <div style="margin: 10px 0; border-top: 1px dashed #555;"></div>
            <b>NOTA PEMBELIAN</b><br>
            <small>No: <?= $trans['id'] ?></small><br>
            <small>Tanggal: <?= date('d-m-Y H:i', strtotime($trans['tanggal'])) ?></small><br>
            <small>Kasir: <?= isset($_SESSION['nama_kasir']) ? htmlspecialchars($_SESSION['nama_kasir']) : $trans['username'] ?></small>
            <div style="margin: 10px 0; border-top: 1px dashed #555;"></div>
        </div>
        <table class="nota-table">
            <tr><th>Barang</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Harga</th><th style="text-align:right;">Subtotal</th></tr>
            <?php while($d = mysqli_fetch_assoc($q2)): ?>
            <tr>
                <td><?= htmlspecialchars($d['nama']) ?></td>
                <td style="text-align:center;"><?= $d['qty'] ?></td>
                <td style="text-align:right;"><?= number_format($d['harga']) ?></td>
                <td style="text-align:right;"><?= number_format($d['subtotal']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <div style="margin: 8px 0; border-top: 1px dashed #555;"></div>
        <div class="nota-footer">
            <b>Total: Rp. <?= number_format($trans['total']) ?></b><br>
            <span class="uang">Uang Diberikan: Rp. <?= isset($_SESSION['uang_diberikan']) ? number_format($_SESSION['uang_diberikan']) : 0 ?></span><br>
            <span class="kembalian">Kembalian: Rp. <?= isset($_SESSION['kembalian']) ? number_format($_SESSION['kembalian']) : 0 ?></span>
        </div>
        <div style="margin: 15px 0; border-top: 1px dashed #555;"></div>
        <div class="nota-action">
            <button onclick="window.print()">Cetak Nota</button>
            <a href="transaksi.php" style="margin-left:10px;">Transaksi Baru</a>
        </div>
    </div>
</div>
</body>
</html>
<?php unset($_SESSION['nota'], $_SESSION['uang_diberikan'], $_SESSION['kembalian'], $_SESSION['nama_kasir']); ?> 