<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['user']['role']!='admin') header("Location: login.php");
include '../config/db.php';
$kategoriList = ['Processor', 'RAM', 'Graphics Card', 'Motherboard', 'Power Supply', 'Casing', 'Storage', 'Software', 'Lainnya'];
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori = $_POST['kategori'];
    $gambar = $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/".$gambar);
    mysqli_query($koneksi, "INSERT INTO produk (nama, harga, stok, gambar, kategori) VALUES ('$nama', '$harga', '$stok', '$gambar', '$kategori')");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .tambah-card {background:#fff;padding:32px 36px;border-radius:16px;box-shadow:0 2px 16px rgba(25,114,120,0.10);max-width:420px;margin-bottom:24px;}
        .tambah-card h2 {margin-top:0;margin-bottom:18px;color:#197278;}
        .tambah-card input[type=text], .tambah-card input[type=number], .tambah-card input[type=file], .tambah-card select {width:100%;margin-bottom:16px;padding:11px;border-radius:8px;border:1px solid #e0e0e0;}
        .tambah-card button {width:100%;padding:12px 0;border-radius:8px;background:#197278;color:#fff;border:none;font-weight:bold;font-size:1.1em;letter-spacing:1px;transition:background .2s;}
        .tambah-card button:hover {background:#1251a3;}
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="content">
    <div class="tambah-card">
    <h2>Tambah Komponen Komputer</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="Nama Produk" required>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach($kategoriList as $kat): ?>
                <option value="<?= $kat ?>"><?= ucfirst($kat) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <input type="file" name="gambar" required>
        <button name="simpan">Simpan</button>
    </form>
    </div>
</div>
</body>
</html> 