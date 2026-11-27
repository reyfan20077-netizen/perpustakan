<?php
// Pengaturan koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_perpustakaan";

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Jika berhasil, tidak ada pesan yang ditampilkan
?>
