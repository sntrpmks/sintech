<?php
session_start();
if (!isset($_SESSION['login'])) header("Location: login.php");
$user = $_SESSION['user'];
include '../config/db.php';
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
    <title>Dashboard - Sintech</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <?php if($user['role'] == 'admin'): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php endif; ?>
    <style>
        .dashboard-header {background:linear-gradient(120deg,#197278 60%,#43b5a0 100%);color:#fff;padding:32px 36px 24px 36px;border-radius:18px;margin-bottom:32px;box-shadow:0 2px 16px rgba(25,114,120,0.10);}
        .dashboard-header h1 {margin:0 0 8px 0;letter-spacing:1px;}
        .dashboard-header p {margin:0;font-size:1.1em;}
        .filter-kategori {margin-bottom:24px;}
        .filter-kategori select {padding:8px 14px;border-radius:8px;border:1px solid #e0e0e0;font-size:1em;}
        
        <?php if($user['role'] == 'admin'): ?>
        .chart-container {background:#fff;padding:24px;border-radius:16px;box-shadow:0 2px 16px rgba(25,114,120,0.10);margin:32px 0;}
        .chart-container h3 {margin:0 0 16px 0;color:#197278;}
        .chart-options {margin-bottom:20px;}
        .chart-options button {padding:8px 16px;margin-right:10px;border:none;border-radius:6px;cursor:pointer;background:#f0f0f0;transition:all 0.3s;}
        .chart-options button.active {background:#197278;color:#fff;}
        .top-products {margin-top:32px;}
        .top-products h3 {color:#197278;margin-bottom:16px;}
        .top-products table {width:100%;border-collapse:separate;border-spacing:0;}
        .top-products th {background:#197278;color:#fff;padding:12px 15px;text-align:left;}
        .top-products td {padding:10px 15px;border-bottom:1px solid #eee;}
        .top-products tr:last-child td {border-bottom:none;}
        .top-products tr:nth-child(even) {background:#f9f9f9;}
        <?php endif; ?>
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="content">
    <div class="dashboard-header">
        <h1>Selamat Datang, <?= htmlspecialchars($user['username']) ?></h1>
        <p>Website Penjualan Komponen Komputer</p>
    </div>

    <h2>Daftar Komponen Komputer</h2>
    <form method="get" class="filter-kategori">
        <label for="kategori">Filter Kategori: </label>
        <select name="kategori" id="kategori" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            <?php foreach($kategoriList as $kat): ?>
                <option value="<?= $kat ?>" <?= $filter==$kat?'selected':'' ?>><?= ucfirst($kat) ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if($user['role']=='admin'): ?>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th>
        </tr>
        <?php while($d = mysqli_fetch_assoc($q)): ?>
        <tr>
            <td><img src="../assets/img/<?= $d['gambar'] ?>" width="60"></td>
            <td><?= htmlspecialchars($d['nama']) ?></td>
            <td><?= ucfirst($d['kategori']) ?></td>
            <td>Rp. <?= number_format($d['harga']) ?></td>
            <td><?= $d['stok'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="chart-container">
        <h3>Grafik Penjualan</h3>
        <div class="chart-options">
            <button onclick="showChart('kategori')" class="active" id="btnKategori">Per Kategori</button>
            <button onclick="showChart('hari')" id="btnHari">Per Hari</button>
            <div id="hari-filter" style="display: none; margin-top: 10px;">
                <label for="bulan">Bulan:</label>
                <select name="bulan" id="bulan">
                    <?php
                        $namaBulan = [
                            'Januari', 'Februari', 'Maret', 'April',
                            'Mei', 'Juni', 'Juli', 'Agustus',
                            'September', 'Oktober', 'November', 'Desember'
                        ];
                        $currentMonth = date('m');
                        for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= sprintf('%02d', $i) ?>" <?= $currentMonth == sprintf('%02d', $i) ? 'selected' : '' ?>><?= $namaBulan[$i-1] ?></option>
                    <?php endfor; ?>
                </select>
                <label for="tahun" style="margin-left: 10px;">Tahun:</label>
                <select name="tahun" id="tahun">
                    <?php $currentYear = date('Y'); for ($i=$currentYear; $i>=$currentYear-5; $i--): ?>
                        <option value="<?= $i ?>" <?= $currentYear == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div id="kategori-filter" style="display: block; margin-top: 10px;">
                <label for="bulan-kat">Bulan:</label>
                <select name="bulan-kat" id="bulan-kat">
                    <?php
                        $namaBulan = [
                            'Januari', 'Februari', 'Maret', 'April',
                            'Mei', 'Juni', 'Juli', 'Agustus',
                            'September', 'Oktober', 'November', 'Desember'
                        ];
                        $currentMonth = date('m');
                        for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= sprintf('%02d', $i) ?>" <?= $currentMonth == sprintf('%02d', $i) ? 'selected' : '' ?>><?= $namaBulan[$i-1] ?></option>
                    <?php endfor; ?>
                </select>
                <label for="tahun-kat" style="margin-left: 10px;">Tahun:</label>
                <select name="tahun-kat" id="tahun-kat">
                    <?php $currentYear = date('Y'); for ($i=$currentYear; $i>=$currentYear-5; $i--): ?>
                        <option value="<?= $i ?>" <?= $currentYear == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <canvas id="salesChart"></canvas>
    </div>

    <div class="top-products">
        <h3>Produk Terlaris</h3>
        <table>
            <tr>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Total Terjual</th>
            </tr>
            <?php
            $q_top = mysqli_query($koneksi, "SELECT p.nama, p.kategori, SUM(dt.qty) as total_terjual 
                FROM detail_transaksi dt 
                JOIN produk p ON dt.produk_id = p.id 
                GROUP BY p.id 
                ORDER BY total_terjual DESC 
                LIMIT 5");
            while($top = mysqli_fetch_assoc($q_top)):
            ?>
            <tr>
                <td><?= htmlspecialchars($top['nama']) ?></td>
                <td><?= ucfirst($top['kategori']) ?></td>
                <td><?= number_format($top['total_terjual']) ?> unit</td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <script>
    let salesChart;
    const kategoriColors = [
        'rgba(25, 114, 120, 0.8)',
        'rgba(67, 181, 160, 0.8)',
        'rgba(144, 190, 109, 0.8)',
        'rgba(255, 183, 77, 0.8)',
        'rgba(255, 138, 101, 0.8)',
        'rgba(255, 87, 34, 0.8)',
        'rgba(156, 39, 176, 0.8)',
        'rgba(103, 58, 183, 0.8)',
        'rgba(33, 150, 243, 0.8)'
    ];

    showChart('kategori');

    document.getElementById('bulan').addEventListener('change', () => showChart('hari'));
    document.getElementById('tahun').addEventListener('change', () => showChart('hari'));
    document.getElementById('bulan-kat').addEventListener('change', () => showChart('kategori'));
    document.getElementById('tahun-kat').addEventListener('change', () => showChart('kategori'));

    function showChart(type) {
        const ctx = document.getElementById('salesChart').getContext('2d');
        if (salesChart) {
            salesChart.destroy();
        }

        const hariFilter = document.getElementById('hari-filter');
        const kategoriFilter = document.getElementById('kategori-filter');

        if (type === 'kategori') {
            document.getElementById('btnKategori').classList.add('active');
            document.getElementById('btnHari').classList.remove('active');
            hariFilter.style.display = 'none';
            kategoriFilter.style.display = 'block';

            const selectedBulan = document.getElementById('bulan-kat').value;
            const selectedTahun = document.getElementById('tahun-kat').value;

            fetch(`get_penjualan_per_kategori.php?bulan=${selectedBulan}&tahun=${selectedTahun}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        console.error('Error fetching data:', data.error);
                        return;
                    }

                    salesChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Total Penjualan per Kategori',
                                data: data.data,
                                backgroundColor: kategoriColors,
                                borderColor: kategoriColors.map(color => color.replace('0.8', '1')),
                                borderWidth: 1,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                title: {
                                    display: true,
                                    text: 'Total Penjualan per Kategori'
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return 'Rp. ' + value.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            }
                        }
                    });
                });
        } else {
            document.getElementById('btnHari').classList.add('active');
            document.getElementById('btnKategori').classList.remove('active');
            hariFilter.style.display = 'block';
            kategoriFilter.style.display = 'none';

            const selectedBulan = document.getElementById('bulan').value;
            const selectedTahun = document.getElementById('tahun').value;

            fetch(`get_penjualan_per_hari.php?bulan=${selectedBulan}&tahun=${selectedTahun}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        console.error('Error fetching data:', data.error);
                        return;
                    }

                    salesChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                label: 'Total Penjualan per Hari',
                                data: data.data,
                                borderColor: '#197278',
                                backgroundColor: 'rgba(25, 114, 120, 0.1)',
                                tension: 0.4,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                title: {
                                    display: true,
                                    text: 'Total Penjualan per Hari'
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return 'Rp. ' + value.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            }
                        }
                    });
                });
        }
    }
    </script>

    <?php else: ?>
    <div class="card-grid">
    <?php mysqli_data_seek($q, 0); while($d = mysqli_fetch_assoc($q)): ?>
        <div class="card">
            <img src="../assets/img/<?= $d['gambar'] ?>" alt="<?= htmlspecialchars($d['nama']) ?>">
            <b><?= htmlspecialchars($d['nama']) ?></b>
            <span>Rp. <?= number_format($d['harga']) ?></span>
            <div class="stok">Stok: <?= $d['stok'] ?></div>
            <div style="font-size:0.97em;color:#888;margin-bottom:8px;">Kategori: <?= ucfirst($d['kategori']) ?></div>
            <form method="post" action="transaksi.php" class="aksi">
                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                <input type="number" name="qty" min="1" max="<?= $d['stok'] ?>" value="1" style="width:60px;">
                <button name="tambah">Proses</button>
            </form>
        </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html> 