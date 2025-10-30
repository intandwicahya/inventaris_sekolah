<?php
// index.php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user'])) {
    header('Location: login.php'); exit;
}

// fetch stats
$count_barang = $mysqli->query("SELECT COUNT(*) AS c FROM tb_barang")->fetch_assoc()['c'];
$count_kategori = $mysqli->query("SELECT COUNT(*) AS c FROM tb_kategori")->fetch_assoc()['c'];
$count_ruangan = $mysqli->query("SELECT COUNT(*) AS c FROM tb_ruangan")->fetch_assoc()['c'];
$count_pinjam = $mysqli->query("SELECT COUNT(*) AS c FROM tb_peminjaman WHERE status='Dipinjam'")->fetch_assoc()['c'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - Inventaris</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Inventaris Sekolah</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="kategori.php">Kategori</a></li>
        <li class="nav-item"><a class="nav-link" href="ruangan.php">Ruangan</a></li>
        <li class="nav-item"><a class="nav-link" href="barang.php">Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="peminjaman.php">Peminjaman</a></li>
        <li class="nav-item"><a class="nav-link" href="laporan.php">Laporan</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?= e($_SESSION['user']['username']) ?>)</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container my-4">
  <div class="row g-3">
    <div class="col-md-3">
      <div class="card p-3">
        <h6>Jumlah Barang</h6>
        <h3><?= e($count_barang) ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3">
        <h6>Kategori</h6>
        <h3><?= e($count_kategori) ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3">
        <h6>Ruangan</h6>
        <h3><?= e($count_ruangan) ?></h3>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3">
        <h6>Peminjaman Aktif</h6>
        <h3><?= e($count_pinjam) ?></h3>
      </div>
    </div>
  </div>

  <div class="mt-4">
    <h5>Barang Terbaru</h5>
    <div class="table-responsive">
      <table class="table table-sm table-striped">
        <thead><tr><th>#</th><th>Nama</th><th>Kategori</th><th>Jumlah</th><th>Ruangan</th><th>Kondisi</th></tr></thead>
        <tbody>
        <?php
        $q = $mysqli->query("SELECT b.*, k.nama_kategori, r.nama_ruangan FROM tb_barang b LEFT JOIN tb_kategori k ON b.id_kategori=k.id_kategori LEFT JOIN tb_ruangan r ON b.id_ruangan=r.id_ruangan ORDER BY b.id_barang DESC LIMIT 8");
        $i=1;
        while($row = $q->fetch_assoc()):
        ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= e($row['nama_barang']) ?></td>
            <td><?= e($row['nama_kategori']) ?></td>
            <td><?= e($row['jumlah']) ?></td>
            <td><?= e($row['nama_ruangan']) ?></td>
            <td><?= e($row['kondisi']) ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
</body>
</html>
