<?php
// nav_simple.php - include ini di halaman lain jika mau
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Inventaris</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="kategori.php">Kategori</a></li>
        <li class="nav-item"><a class="nav-link" href="ruangan.php">Ruangan</a></li>
        <li class="nav-item"><a class="nav-link" href="barang.php">Barang</a></li>
        <li class="nav-item"><a class="nav-link" href="peminjaman.php">Peminjaman</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?= e($_SESSION['user']['username']) ?>)</a></li>
      </ul>
    </div>
  </div>
</nav>
