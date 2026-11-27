<?php
include "../config/koneksi.php";
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    $query = mysqli_query($koneksi, "UPDATE buku SET 
        judul='$judul', penulis='$penulis', penerbit='$penerbit', tahun='$tahun', stok='$stok' 
        WHERE id='$id'");

    if ($query) {
        header("Location: index.php");
    }
}

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM buku WHERE id='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Buku</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>Ubah Data Buku</h1>
</header>

<div class="container">
    <div class="card">
        <form method="POST" action="">
            <label>Judul Buku</label>
            <input type="text" name="judul" value="<?php echo $data['judul']; ?>" required>

            <label>Penulis</label>
            <input type="text" name="penulis" value="<?php echo $data['penulis']; ?>" required>

            <label>Penerbit</label>
            <input type="text" name="penerbit" value="<?php echo $data['penerbit']; ?>">

            <label>Tahun Terbit</label>
            <input type="text" name="tahun" value="<?php echo $data['tahun']; ?>" maxlength="4">

            <label>Stok</label>
            <input type="number" name="stok" value="<?php echo $data['stok']; ?>" required>

            <button type="submit">💾 Simpan Perubahan</button>
        </form>
        <a href="index.php" class="back-link">← Kembali ke Daftar Buku</a>
    </div>
</div>

</body>
</html>
