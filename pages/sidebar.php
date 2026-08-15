<?php
if (!isset($user) && isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
}
$role = isset($user['role']) ? $user['role'] : '';
?>
<div class="sidebar <?= $role ?>">
    <a href="dashboard.php" class="logo" style="display:block;text-align:center;margin-bottom:30px;text-decoration:none;color:inherit;font-size:2em;font-weight:bold;letter-spacing:1px;">sintech</a>
    <form action="produk.php" method="get">
        <input type="text" name="cari" placeholder="Cari Barang...">
    </form>
    <?php if($role == 'admin'): ?>
        <a href="restock.php">Restock</a>
    <?php endif; ?>
    <a href="riwayat.php">Riwayat Transaksi</a>
    <a href="laporan.php">Laporan Stok</a>
    <?php if($role == 'admin'): ?>
        <a href="tambah_produk.php">Tambah Produk</a>
        <a href="user.php">User</a>
    <?php endif; ?>
    <a href="logout.php">Logout</a>
</div> 