<?php
include "../config/koneksi.php";
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    $query = mysqli_query($koneksi, "UPDATE anggota SET 
        nama='$nama', alamat='$alamat', no_hp='$no_hp' 
        WHERE id='$id'");

    if ($query) {
        header("Location: index.php");
    }
}

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM anggota WHERE id='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Anggota</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>Ubah Data Anggota</h1>
</header>

<div class="container">
    <div class="card">
        <form method="POST" action="">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>

            <label>Alamat</label>
            <textarea name="alamat" rows="3"><?php echo $data['alamat']; ?></textarea>

            <label>No. HP</label>
            <input type="text" name="no_hp" value="<?php echo $data['no_hp']; ?>">

            <button type="submit">💾 Simpan Perubahan</button>
        </form>
        <a href="index.php" class="back-link">← Kembali ke Daftar Anggota</a>
    </div>
</div>

</body>
</html>
