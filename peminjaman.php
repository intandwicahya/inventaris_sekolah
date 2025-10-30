<?php
// peminjaman.php
session_start();
require 'koneksi.php';
if (!isset($_SESSION['user'])) header('Location: login.php');

// handle add
if (isset($_POST['pinjam'])) {
    $id_barang = intval($_POST['id_barang']);
    $nama_peminjam = $mysqli->real_escape_string($_POST['nama_peminjam']);
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'] ?: null;
    $stmt = $mysqli->prepare("INSERT INTO tb_peminjaman (id_barang, nama_peminjam, tanggal_pinjam, tanggal_kembali, status) VALUES (?,?,?,?, 'Dipinjam')");
    $stmt->bind_param('isss', $id_barang, $nama_peminjam, $tanggal_pinjam, $tanggal_kembali);
    $stmt->execute();

    // kurangi stok barang
    $stmt2 = $mysqli->prepare("UPDATE tb_barang SET jumlah = jumlah - 1 WHERE id_barang = ? AND jumlah>0");
    $stmt2->bind_param('i', $id_barang);
    $stmt2->execute();

    header('Location: peminjaman.php'); exit;
}

// handle kembali
if (isset($_GET['kembali'])) {
    $id = intval($_GET['kembali']);
    $stmt = $mysqli->prepare("UPDATE tb_peminjaman SET status='Dikembalikan', tanggal_kembali = CURDATE() WHERE id_peminjaman = ?");
    $stmt->bind_param('i',$id);
    $stmt->execute();

    // tambahkan stok kembali (asumsi 1 unit)
    $res = $mysqli->query("SELECT id_barang FROM tb_peminjaman WHERE id_peminjaman = $id");
    $idb = $res->fetch_assoc()['id_barang'];
    if ($idb) {
        $stmt2 = $mysqli->prepare("UPDATE tb_barang SET jumlah = jumlah + 1 WHERE id_barang = ?");
        $stmt2->bind_param('i', $idb);
        $stmt2->execute();
    }
    header('Location: peminjaman.php'); exit;
}

// data untuk form
$barangs = $mysqli->query("SELECT id_barang, nama_barang, jumlah FROM tb_barang WHERE jumlah>0");
$peminjamans = $mysqli->query("SELECT p.*, b.nama_barang FROM tb_peminjaman p LEFT JOIN tb_barang b ON p.id_barang=b.id_barang ORDER BY p.id_peminjaman DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Peminjaman - Inventaris</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'nav_simple.php'; ?>
<div class="container my-4">
  <h4>Peminjaman Barang</h4>
  <form method="post" class="row g-2 align-items-end mb-4">
    <div class="col-md-4">
      <label>Barang</label>
      <select name="id_barang" class="form-control" required>
        <option value="">-- pilih barang --</option>
        <?php while($b = $barangs->fetch_assoc()): ?>
        <option value="<?= $b['id_barang'] ?>"><?= e($b['nama_barang']) ?> (stok: <?= e($b['jumlah']) ?>)</option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label>Nama Peminjam</label>
      <input name="nama_peminjam" class="form-control" required>
    </div>
    <div class="col-md-2">
      <label>Tanggal Pinjam</label>
      <input name="tanggal_pinjam" type="date" class="form-control" value="<?= date('Y-m-d') ?>">
    </div>
    <div class="col-md-2">
      <label>Tanggal Kembali (opsional)</label>
      <input name="tanggal_kembali" type="date" class="form-control">
    </div>
    <div class="col-md-1">
      <button name="pinjam" class="btn btn-primary">Pinjam</button>
    </div>
  </form>

  <h5>Riwayat Peminjaman</h5>
  <table class="table table-sm table-striped">
    <thead><tr><th>#</th><th>Barang</th><th>Nama</th><th>Pinjam</th><th>Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $i=1; while($p = $peminjamans->fetch_assoc()): ?>
      <tr>
        <td><?= $i++ ?></td>
        <td><?= e($p['nama_barang']) ?></td>
        <td><?= e($p['nama_peminjam']) ?></td>
        <td><?= e($p['tanggal_pinjam']) ?></td>
        <td><?= e($p['tanggal_kembali']) ?></td>
        <td><?= e($p['status']) ?></td>
        <td>
          <?php if($p['status']=='Dipinjam'): ?>
            <a class="btn btn-success btn-sm" href="peminjaman.php?kembali=<?= $p['id_peminjaman'] ?>" onclick="return confirm('Terima barang kembali?')">Kembalikan</a>
          <?php else: ?>
            <span class="text-muted small">Selesai</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
