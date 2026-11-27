<?php include "config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📚 Sistem Informasi Perpustakaan</h1>
    <p>Selamat datang di sistem manajemen perpustakaan sederhana</p>
</header>

<nav>
    <a href="buku/index.php">📖 Data Buku</a>
    <a href="anggota/index.php">👤 Data Anggota</a>
    <a href="peminjaman/index.php">📅 Peminjaman</a>
</nav>

<div class="container">
    <div class="card">
        <h3>Selamat Datang!</h3>
        <p>Gunakan menu di atas untuk mengelola data perpustakaan Anda.</p>
    </div>
</div>

</body>
</html>
