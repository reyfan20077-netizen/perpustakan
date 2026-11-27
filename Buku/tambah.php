<?php
include "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    $query = mysqli_query($koneksi, "INSERT INTO buku (judul, penulis, penerbit, tahun, stok) 
        VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$stok')");

    if ($query) {
        header("Location: index.php");
    } else {
        echo "Gagal menyimpan data!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>Tambah Buku Baru</h1>
</header>s

<div class="container">
    <div class="card">
        <form method="POST" action="">
            <label>Judul Buku</label>
            <input type="text" name="judul" required>

            <label>Penulis</label>
            <input type="text" name="penulis" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit">

            <label>Tahun Terbit</label>
            <input type="text" name="tahun" maxlength="4">

            <label>Stok</label>
            <input type="number" name="stok" required>

            <button type="submit">💾 Simpan Data</button>
        </form>
        <a href="index.php" class="back-link">← Kembali ke Daftar Buku</a>
    </div>
</div>

</body>
</html>
