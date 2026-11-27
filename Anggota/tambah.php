<?php
include "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    $query = mysqli_query($koneksi, "INSERT INTO anggota (nama, alamat, no_hp) 
        VALUES ('$nama', '$alamat', '$no_hp')");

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
    <title>Tambah Anggota</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>Tambah Anggota Baru</h1>
</header>

<div class="container">
    <div class="card">
        <form method="POST" action="">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>

            <label>Alamat</label>
            <textarea name="alamat" rows="3"></textarea>

            <label>No. HP</label>
            <input type="text" name="no_hp">

            <button type="submit">💾 Simpan Data</button>
        </form>
        <a href="index.php" class="back-link">← Kembali ke Daftar Anggota</a>
    </div>
</div>

</body>
</html>
