<?php
// kategori.php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

$action = $_GET['action'] ?? '';
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_kategori'] ?? '';
    $stmt = $mysqli->prepare("INSERT INTO tb_kategori (nama_kategori) VALUES (?)");
    $stmt->bind_param('s', $nama);
    $stmt->execute();
    header('Location: kategori.php');
    exit;
}
if ($action === 'delete') {
    $id = intval($_GET['id']);
    $stmt = $mysqli->prepare("DELETE FROM tb_kategori WHERE id_kategori = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: kategori.php');
    exit;
}
$kategori = $mysqli->query("SELECT * FROM tb_kategori ORDER BY id_kategori DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Kategori - Inventaris</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav_simple.php' ?? null; ?>
<div class="container my-4">
  <h4>Kategori</h4>
  <form method="post" action="kategori.php?action=add" class="row g-2 mb-3">
    <div class="col-auto"><input name="nama_kategori" class="form-control" placeholder="Nama kategori" required></div>
    <div class="col-auto"><button class="btn btn-success">Tambah</button></div>
  </form>
  <table class="table table-sm table-striped">
    <thead><tr><th>#</th><th>Nama</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $i=1; while($row=$kategori->fetch_assoc()): ?>
      <tr>
        <td><?= $i++ ?></td>
        <td><?= e($row['nama_kategori']) ?></td>
        <td>
          <a class="btn btn-danger btn-sm" href="kategori.php?action=delete&id=<?= $row['id_kategori'] ?>" onclick="return confirm('Hapus kategori?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
