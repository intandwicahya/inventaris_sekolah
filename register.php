<?php
// =======================
// KONEKSI DATABASE
// =======================
$koneksi = mysqli_connect("localhost", "root", "", "db_inventaris_sekolah");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// =======================
// PROSES REGISTER
// =======================
if (isset($_POST['daftar'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $level = "admin"; // bisa diubah ke 'petugas' jika perlu

    // Cek apakah username sudah terdaftar
    $cek = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('❌ Username sudah terdaftar!');window.location='register.php';</script>";
    } else {
        // Enkripsi password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Simpan ke database
        $query = "INSERT INTO tb_user (username, password, nama_lengkap, level)
                  VALUES ('$username', '$hashedPassword', '$nama_lengkap', '$level')";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<script>alert('✅ Registrasi berhasil! Silakan login.');window.location='login.php';</script>";
        } else {
            echo "<script>alert('⚠️ Terjadi kesalahan, coba lagi!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Aplikasi Inventaris Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f0f2f5;">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white text-center">
                        <h4><b>Form Registrasi Akun</b></h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" name="daftar" class="btn btn-success w-100">Daftar Sekarang</button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="login.php" class="text-decoration-none">Sudah punya akun? Login di sini</a>
                        </div>
                    </div>
                    <div class="card-footer text-center text-muted small">
                        © 2025 Inventaris Sekolah
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
