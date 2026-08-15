<?php
session_start();
if (!isset($_SESSION['login'])) header("Location: login.php");
include '../config/db.php';
$user = $_SESSION['user'];
$kategoriList = ['Processor', 'RAM', 'Graphics Card', 'Motherboard', 'Power Supply', 'Casing', 'Storage', 'Software', 'Lainnya'];
$filter = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$where = $filter ? "WHERE kategori='$filter'" : '';
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
if ($cari) {
    $where .= ($where ? ' AND ' : 'WHERE ') . "nama LIKE '%$cari%'";
}
$q = mysqli_query($koneksi, "SELECT * FROM produk $where");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Produk - Sintech</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .produk-container {background:#fff;padding:32px 36px;border-radius:16px;box-shadow:0 2px 16px rgba(25,114,120,0.10);margin-bottom:24px;}
        .produk-container h2 {margin-top:0;margin-bottom:18px;color:#197278;}
        
        .filter-section {margin-bottom:24px;display:flex;gap:16px;align-items:center;flex-wrap:wrap;}
        .filter-section select {padding:8px 14px;border-radius:8px;border:1px solid #e0e0e0;font-size:1em;}
        .filter-section input[type=text] {padding:8px 14px;border-radius:8px;border:1px solid #e0e0e0;font-size:1em;min-width:200px;}
        .filter-section button {padding:8px 16px;border-radius:8px;background:#197278;color:#fff;border:none;cursor:pointer;transition:background .2s;}
        .filter-section button:hover {background:#1251a3;}
        
        .btn-tambah {display:inline-block;padding:10px 20px;background:#197278;color:#fff;text-decoration:none;border-radius:8px;margin-bottom:16px;transition:background .2s;}
        .btn-tambah:hover {background:#1251a3;}
        
        .produk-table {width:100%;border-collapse:separate;border-spacing:0;}
        .produk-table th {background:#197278;color:#fff;font-weight:bold;text-align:left;padding:12px 15px;}
        .produk-table td {padding:10px 15px;text-align:left;border-bottom:1px solid #eee;}
        .produk-table th:first-child {border-top-left-radius:10px;}
        .produk-table th:last-child {border-top-right-radius:10px;}
        .produk-table tr:last-child td {border-bottom:none;}
        .produk-table tr:nth-child(even) {background:#f9f9f9;}
        
        .btn-aksi {display:inline-block;padding:6px 12px;border-radius:6px;color:#fff;text-decoration:none;margin-right:4px;font-size:0.9em;}
        .btn-edit {background:#197278;}
        .btn-edit:hover {background:#1251a3;}
        .btn-hapus {background:#e74c3c;}
        .btn-hapus:hover {background:#c0392b;}
        
        .card-grid {display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:24px;margin-top:24px;}
        .card {background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 16px rgba(25,114,120,0.10);transition:transform .2s;}
        .card:hover {transform:translateY(-4px);}
        .card img {width:100%;height:200px;object-fit:cover;}
        .card-content {padding:16px;}
        .card b {display:block;font-size:1.1em;margin-bottom:8px;color:#333;}
        .card span {display:block;color:#197278;font-weight:bold;font-size:1.2em;margin-bottom:8px;}
        .card .stok {color:#666;font-size:0.9em;margin-bottom:4px;}
        .card .kategori {color:#888;font-size:0.9em;margin-bottom:12px;}
        
        .btn-proses {display:block;width:100%;padding:10px;background:#197278;color:#fff;text-decoration:none;border-radius:8px;text-align:center;font-weight:bold;transition:background .2s;}
        .btn-proses:hover {background:#1251a3;}
        .btn-proses.disabled {background:#ccc;cursor:not-allowed;}
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="content">
    <div class="produk-container">
        <h2>Daftar Komponen Komputer</h2>
        
        <?php if($user['role']=='admin'): ?>
            <div class="filter-section">
                <select name="kategori" id="kategori" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php foreach($kategoriList as $kat): ?>
                        <option value="<?= $kat ?>" <?= $filter==$kat?'selected':'' ?>><?= ucfirst($kat) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="cari" placeholder="Cari Barang..." value="<?= htmlspecialchars($cari) ?>">
                <button type="submit">Cari</button>
            </div>
            <a href="tambah_produk.php" class="btn-tambah">+ Tambah Produk</a>
            <table class="produk-table">
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
                <?php while($d = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td><img src="../assets/img/<?= $d['gambar'] ?>" width="60" style="border-radius:4px;"></td>
                    <td><?= htmlspecialchars($d['nama']) ?></td>
                    <td><?= ucfirst($d['kategori']) ?></td>
                    <td>Rp. <?= number_format($d['harga']) ?></td>
                    <td><?= $d['stok'] ?></td>
                    <td>
                        <a href="edit_produk.php?id=<?= $d['id'] ?>" class="btn-aksi btn-edit">Edit</a>
                        <a href="hapus_produk.php?id=<?= $d['id'] ?>" class="btn-aksi btn-hapus" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <div class="card-grid">
            <?php while($d = mysqli_fetch_assoc($q)): ?>
                <div class="card">
                    <img src="../assets/img/<?= $d['gambar'] ?>" alt="<?= htmlspecialchars($d['nama']) ?>">
                    <div class="card-content">
                        <b><?= htmlspecialchars($d['nama']) ?></b>
                        <span>Rp. <?= number_format($d['harga']) ?></span>
                        <div class="stok">Stok: <?= $d['stok'] ?></div>
                        <div class="kategori">Kategori: <?= ucfirst($d['kategori']) ?></div>
                        <?php if($d['stok'] > 0): ?>
                            <a href="transaksi.php?id=<?= $d['id'] ?>" class="btn-proses">Proses</a>
                        <?php else: ?>
                            <a class="btn-proses disabled">Stok Habis</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html> 