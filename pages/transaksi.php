<?php
session_start();
if (!isset($_SESSION['login'])) header("Location: login.php");
include '../config/db.php';
$user = $_SESSION['user'];
$error = '';

if (isset($_POST['tambah']) && isset($_POST['id']) && isset($_POST['qty'])) {
    $_SESSION['cart'][$_POST['id']] = $_POST['qty'];
}

if (isset($_GET['hapus']) && isset($_GET['id'])) {
    unset($_SESSION['cart'][$_GET['id']]);
    header("Location: transaksi.php");
    exit();
}

$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $qty) {
        $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
        $d = mysqli_fetch_assoc($q);
        $total += $d['harga'] * $qty;
    }
}

if (isset($_POST['bayar'])) {
    $user_id = $user['id'];
    $nama_kasir = isset($_POST['nama_kasir']) ? $_POST['nama_kasir'] : $user['username'];
    $_SESSION['nama_kasir'] = $nama_kasir;
    $uang_diberikan = isset($_POST['uang_diberikan']) ? (int)$_POST['uang_diberikan'] : 0;
    if ($uang_diberikan < $total) {
        $error = 'Uang yang diberikan kurang dari total belanja!';
    } else {
        $kembalian = $uang_diberikan - $total;
        $_SESSION['uang_diberikan'] = $uang_diberikan;
        $_SESSION['kembalian'] = $kembalian;
        mysqli_query($koneksi, "INSERT INTO transaksi (user_id, nama_kasir, tanggal, total) VALUES ('$user_id', '$nama_kasir', NOW(), '$total')");
        $transaksi_id = mysqli_insert_id($koneksi);
        foreach ($_SESSION['cart'] as $id => $qty) {
            $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
            $d = mysqli_fetch_assoc($q);
            $subtotal = $d['harga'] * $qty;
            mysqli_query($koneksi, "INSERT INTO detail_transaksi (transaksi_id, produk_id, qty, subtotal) VALUES ('$transaksi_id', '$id', '$qty', '$subtotal')");
            mysqli_query($koneksi, "UPDATE produk SET stok = stok - $qty WHERE id='$id'");
        }
        $_SESSION['nota'] = $transaksi_id;
        unset($_SESSION['cart']);
        header("Location: nota.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaksi - Sintech</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .transaksi-container { display: flex; gap: 24px; flex-wrap: wrap; }
        .produk-select-card, .keranjang-card { background:#fff;padding:24px 32px;border-radius:16px;box-shadow:0 2px 16px rgba(25,114,120,0.10); margin-bottom:24px; }
        .produk-select-card { max-width: 400px; }
        .keranjang-card { flex-grow: 1; max-width: 600px; }
        .produk-select-card form { display: flex; flex-direction: column; gap: 12px; }
        .produk-select-card label { font-weight: bold; margin-bottom: 4px; color: #555; }
        .produk-select-card select, .produk-select-card input[type=number] { padding: 10px 14px; border-radius: 8px; border: 1px solid #e0e0e0; font-size: 1em; }
        .produk-select-card button { padding: 10px 18px; border-radius: 8px; background:#1976d2; color:#fff; border:none; font-weight:bold; cursor:pointer; transition:background .2s; font-size: 1em; margin-top: 8px; }
        .produk-select-card button:hover { background:#1251a3; }

        .keranjang-card h3 { margin-top:0; margin-bottom: 16px; color:#197278; }
        .keranjang-card table { width:100%; margin-top:10px; border-collapse: separate; border-spacing: 0; }
        .keranjang-card th { background:#197278; color:#fff;font-weight:bold;text-align:left;padding:12px 15px; }
        .keranjang-card td { padding:10px 15px; text-align:left; border-bottom:1px solid #eee; }
        .keranjang-card th:first-child { border-top-left-radius: 10px; }
        .keranjang-card th:last-child { border-top-right-radius: 10px; }
        .keranjang-card tr:last-child td { border-bottom: none; }
        .keranjang-card tr:nth-child(even) { background:#f9f9f9; }

        .error-msg {color:#fff;background:#e74c3c;padding:10px 16px;border-radius:8px;margin-bottom:16px;display:inline-block;}
        
        .payment-section { margin-top: 24px; padding-top: 20px; border-top: 1px solid #eee;}
        .payment-section .uang-box { margin-bottom: 16px; }
        .payment-section .uang-box label { font-weight:bold; color: #555; display: block; margin-bottom: 6px; }
        .payment-section .uang-box input[type=text], .payment-section .uang-box input[type=number] { padding: 10px 14px; border-radius: 8px; border: 1px solid #e0e0e0; font-size: 1em; width: 100%; max-width: 250px; }
        .payment-section .uang-box input[readonly] { background: #f0f0f0; }
        .payment-section button { padding: 12px 24px; border-radius: 8px; background:#28a745; color:#fff; border:none; font-weight:bold; font-size:1.1em; cursor:pointer; transition:background .2s; }
        .payment-section button:hover { background:#218838; }
        .total-display { font-size: 1.4em; font-weight: bold; color: #197278; margin-bottom: 20px; text-align: right; }

        .btn-hapus {background:#e74c3c;color:#fff;padding:6px 12px;border:none;border-radius:6px;cursor:pointer;font-weight:normal;transition:background .2s;font-size:0.9em;text-decoration:none;display:inline-block;}
        .btn-hapus:hover {background:#b71c1c;}
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="content">
    <h2>Transaksi Penjualan</h2>
    <div class="transaksi-container">

        <div class="produk-select-card">
            <form method="post">
                <label for="produk_id">Pilih Produk:</label>
                <select name="id" id="produk_id">
                    <?php
                    $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0");
                    while($d = mysqli_fetch_assoc($q)):
                    ?>
                    <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nama']) ?> (Stok: <?= $d['stok'] ?>)</option>
                    <?php endwhile; ?>
                </select>
                <label for="qty">Jumlah:</label>
                <input type="number" name="qty" id="qty" min="1" value="1">
                <button name="tambah">Tambah ke Keranjang</button>
            </form>
        </div>

        <div class="keranjang-card">
            <h3>Keranjang Belanja</h3>
            <?php if($error): ?><div class="error-msg"><?= $error ?></div><?php endif; ?>
            <form method="post" class="payment-section">
                <div class="uang-box">
                    <label for="nama_kasir">Nama Kasir: </label>
                    <input type="text" name="nama_kasir" id="nama_kasir" value="<?= isset($_POST['nama_kasir']) ? htmlspecialchars($_POST['nama_kasir']) : htmlspecialchars($user['username']) ?>" required>
                </div>

                <table border="0" cellpadding="0" cellspacing="0">
                    <thead>
                        <tr><th>Nama</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php
                    $total = 0;
                    if (!empty($_SESSION['cart'])):
                    foreach ($_SESSION['cart'] as $id => $qty):
                        $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
                        $d = mysqli_fetch_assoc($q);
                        $subtotal = $d['harga'] * $qty;
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($d['nama']) ?></td>
                        <td><?= $qty ?></td>
                        <td>Rp. <?= number_format($d['harga']) ?></td>
                        <td>Rp. <?= number_format($subtotal) ?></td>
                        <td>
                            <a href="?hapus=1&id=<?= $id ?>" class="btn-hapus" onclick="return confirm('Hapus item ini dari keranjang?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" style="text-align:center;">Keranjang kosong</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
                
                <div class="total-display">Total: Rp. <?= number_format($total) ?></div>

                <div class="uang-box">
                    <label for="uang_diberikan">Uang Diberikan: </label>
                    <input type="number" name="uang_diberikan" id="uang_diberikan" min="0" required placeholder="Masukkan uang pembeli">
                </div>
                <button name="bayar">Bayar & Cetak Nota</button>
            </form>
        </div>
    </div>
</div>
</body>
</html> 