<?php
// barang.php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM tb_barang WHERE id_barang = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: barang.php'); exit;
}

$q = $mysqli->query("SELECT b.*, k.nama_kategori, r.nama_ruangan FROM tb_barang b LEFT JOIN tb_kategori k ON b.id_kategori=k.id_kategori LEFT JOIN tb_ruangan r ON b.id_ruangan=r.id_ruangan ORDER BY b.id_barang DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Barang - Inventaris</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav_simple.php'; ?>
<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center">
    <h4>Data Barang</h4>
    <a class="btn btn-primary" href="barang_form.php">Tambah Barang</a>
  </div>
  <div class="table-responsive mt-3">
    <table class="table table-striped table-sm">
      <thead><tr><th>#</th><th>Nama Barang</th><th>Kategori</th><th>Jumlah</th><th>Ruangan</th><th>Kondisi</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php $i=1; while($row = $q->fetch_assoc()): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= e($row['nama_barang']) ?></td>
          <td><?= e($row['nama_kategori']) ?></td>
          <td><?= e($row['jumlah']) ?></td>
          <td><?= e($row['nama_ruangan']) ?></td>
          <td><?= e($row['kondisi']) ?></td>
          <td>
            <a class="btn btn-sm btn-warning" href="barang_form.php?id=<?= $row['id_barang'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="barang.php?delete=<?= $row['id_barang'] ?>" onclick="return confirm('Hapus barang?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
