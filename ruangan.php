<?php
// ruangan.php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nama_ruangan'])) {
    $nama = $_POST['nama_ruangan'];
    $stmt = $mysqli->prepare("INSERT INTO tb_ruangan (nama_ruangan) VALUES (?)");
    $stmt->bind_param('s', $nama);
    $stmt->execute();
    header('Location: ruangan.php'); exit;
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM tb_ruangan WHERE id_ruangan = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: ruangan.php'); exit;
}
$ruangan = $mysqli->query("SELECT * FROM tb_ruangan ORDER BY id_ruangan DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Ruangan - Inventaris</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav_simple.php'; ?>
<div class="container my-4">
  <h4>Ruangan</h4>
  <form method="post" class="row g-2 mb-3">
    <div class="col-auto"><input name="nama_ruangan" class="form-control" placeholder="Nama ruangan" required></div>
    <div class="col-auto"><button class="btn btn-success">Tambah</button></div>
  </form>
  <table class="table table-sm">
    <thead><tr><th>#</th><th>Nama</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $i=1; while($r=$ruangan->fetch_assoc()): ?>
      <tr>
        <td><?= $i++ ?></td>
        <td><?= e($r['nama_ruangan']) ?></td>
        <td><a class="btn btn-danger btn-sm" href="ruangan.php?delete=<?= $r['id_ruangan'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
