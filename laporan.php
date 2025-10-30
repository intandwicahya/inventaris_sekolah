<?php
// laporan.php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

$q = $mysqli->query("SELECT b.*, k.nama_kategori, r.nama_ruangan FROM tb_barang b LEFT JOIN tb_kategori k ON b.id_kategori=k.id_kategori LEFT JOIN tb_ruangan r ON b.id_ruangan=r.id_ruangan ORDER BY b.nama_barang ASC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Laporan - Inventaris</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav_simple.php'; ?>
<div class="container my-4">
  <div class="d-flex justify-content-between">
    <h4>Laporan Inventaris</h4>
    <button class="btn btn-secondary" onclick="window.print()">Cetak</button>
  </div>
  <table class="table table-sm table-bordered mt-3">
    <thead><tr><th>#</th><th>Nama</th><th>Kategori</th><th>Jumlah</th><th>Ruangan</th><th>Kondisi</th><th>Tanggal Masuk</th></tr></thead>
    <tbody>
      <?php $i=1; while($row=$q->fetch_assoc()): ?>
      <tr>
        <td><?= $i++ ?></td>
        <td><?= e($row['nama_barang']) ?></td>
        <td><?= e($row['nama_kategori']) ?></td>
        <td><?= e($row['jumlah']) ?></td>
        <td><?= e($row['nama_ruangan']) ?></td>
        <td><?= e($row['kondisi']) ?></td>
        <td><?= e($row['tanggal_masuk']) ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
