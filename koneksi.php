<?php
// config/koneksi.php
$host = 'localhost';
$db   = 'db_inventaris_sekolah';
$user = 'root';
$pass = ''; // isi jika ada password MySQL

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die("Gagal koneksi MySQL: " . $mysqli->connect_error);
}

// set charset
$mysqli->set_charset("utf8mb4");

// helper sederhana untuk escape / prepared statements bisa dipanggil langsung
function e($str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
