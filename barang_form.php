<?php
// barang_form.php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

$id = intval($_GET['id'] ?? 0);
$edit = false;
$nama_barang = $jumlah = $kondisi = $id_kategori = $id_ruangan = $tanggal_masuk = '';

if ($id) {
    $stmt = $mysqli->prepare("SELECT * FROM tb_barang WHERE id_barang = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows) {
        $edit = true;
        $row = $res->fetch_assoc();
        $nama_barang = $row['nama_barang'];
        $jumlah = $row['jumlah'];
        $kondisi = $row['kondisi'];
        $id_kategori = $row['id_kategori'];
        $id_ruangan = $row['id_ruangan'];
        $tanggal_masuk = $row['tanggal_masuk'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $jumlah = intval($_POST['jumlah']);
    $kondisi = $_POST['kondisi'];
    $id_kategori = intval($_POST['id_kategori']) ?: null;
    $id_ruangan = intval($_POST['id_ruangan']) ?: null;
    $tanggal_masuk = $_POST['tanggal_masuk'] ?: null;

    if ($edit) {
        $stmt = $mysqli->prepare("UPDATE tb_barang SET nama_barang=?, id_kategori=?, jumlah=?, kondisi=?, id_ruangan=?, tanggal_masuk=? WHERE id_barang = ?");
        $stmt->bind_param('siisssi', $nama_barang, $id_kategori, $jumlah, $kondisi, $id_ruangan, $tanggal_masuk, $id);
        $stmt->execute();
    } else {
        $stmt = $mysqli->prepare("INSERT INTO tb_barang (nama_barang, id_kategori, jumlah, kondisi, id_ruangan, tanggal_masuk) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param('siisss', $nama_barang, $id_kategori, $jumlah, $kondisi, $id_ruangan, $tanggal_masuk);
        $stmt->execute();
    }
    header('Location: barang.php'); exit;
}

$kats = $mysqli->query("SELECT * FROM tb_kategori");
$ruangs = $mysqli->query("SELECT * FROM tb_ruangan");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title><?= $edit ? 'Edit' : 'Tambah' ?> Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav_simple.php'; ?>
<div class="container my-4">
  <h4><?= $edit ? 'Edit' : 'Tambah' ?> Barang</h4>
  <form method="post" class="row g-3">
    <div class="col-md-6">
      <label>Nama Barang</label>
      <input name="nama_barang" class="form-control" required value="<?= e($nama_barang) ?>">
    </div>
    <div class="col-md-2">
      <label>Jumlah</label>
      <input name="jumlah" type="number" class="form-control" required value="<?= e($jumlah) ?>">
    </div>
    <div class="col-md-4">
      <label>Kondisi</label>
      <select name="kondisi" class="form-control">
        <option <?= $kondisi=='Baik' ? 'selected' : '' ?>>Baik</option>
        <option <?= $kondisi=='Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
        <option <?= $kondisi=='Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
      </select>
    </div>
    <div class="col-md-4">
      <label>Kategori</label>
      <select name="id_kategori" class="form-control">
        <option value="">-- Pilih --</option>
        <?php while($k=$kats->fetch_assoc()): ?>
        <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori']==$id_kategori ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label>Ruangan</label>
      <select name="id_ruangan" class="form-control">
        <option value="">-- Pilih --</option>
        <?php while($r=$ruangs->fetch_assoc()): ?>
        <option value="<?= $r['id_ruangan'] ?>" <?= $r['id_ruangan']==$id_ruangan ? 'selected' : '' ?>><?= e($r['nama_ruangan']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label>Tanggal Masuk</label>
      <input name="tanggal_masuk" type="date" class="form-control" value="<?= e($tanggal_masuk) ?>">
    </div>
    <div class="col-12">
      <button class="btn btn-primary"><?= $edit ? 'Simpan Perubahan' : 'Tambah Barang' ?></button>
      <a class="btn btn-secondary" href="barang.php">Batal</a>
    </div>
  </form>
</div>
</body>
</html>
