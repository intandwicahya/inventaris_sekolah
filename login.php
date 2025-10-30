<?php
// login.php
session_start();
require 'koneksi.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php'); exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $mysqli->real_escape_string($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare("SELECT id_user, username, password, nama_lengkap, level FROM tb_user WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id_user'],
                'username' => $user['username'],
                'nama' => $user['nama_lengkap'],
                'level' => $user['level']
            ];
            header('Location: index.php'); exit;
        } else {
            $msg = "Username atau password salah.";
        }
    } else {
        $msg = "Username tidak ditemukan.";
    }
    $stmt->close();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - Inventaris Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow">
        <div class="card-body">
          <h4 class="card-title mb-3">Login Inventaris</h4>
          <?php if($msg): ?>
            <div class="alert alert-danger"><?= e($msg) ?></div>
          <?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input name="username" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input name="password" type="password" class="form-control" required>
            </div>
            <button class="btn btn-primary">Masuk</button>
          </form>
        </div>
      </div>
      <p class="text-center mt-2 text-muted small">Default: admin / admin123</p>
    </div>
  </div>
</div>
</body>
</html>
