<?php
include "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_buku = $_POST['id_buku'];
    $id_anggota = $_POST['id_anggota'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_kembali = $_POST['tgl_kembali'];
    $status = "Dipinjam";

    $query = mysqli_query($koneksi, "INSERT INTO peminjaman (id_buku, id_anggota, tgl_pinjam, tgl_kembali, status) 
        VALUES ('$id_buku', '$id_anggota', '$tgl_pinjam', '$tgl_kembali', '$status')");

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
    <title>Pinjam Buku</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>📖 Pinjam Buku</h1>
</header>

<div class="container">
    <div class="card">
        <form method="POST" action="">
            <label>Nama Anggota</label>
            <select name="id_anggota" required>
                <option value="">-- Pilih Anggota --</option>
                <?php
                $anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama");
                while ($a = mysqli_fetch_assoc($anggota)) {
                    echo "<option value='$a[id]'>$a[nama]</option>";
                }
                ?>
            </select>

            <label>Judul Buku</label>
            <select name="id_buku" required>
                <option value="">-- Pilih Buku --</option>
                <?php
                $buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul");
                while ($b = mysqli_fetch_assoc($buku)) {
                    echo "<option value='$b[id]'>$b[judul] - Stok: $b[stok]</option>";
                }
                ?>
            </select>

            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" required>

            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" required>

            <button type="submit">💾 Simpan Peminjaman</button>
        </form>
        <a href="index.php" class="back-link">← Kembali ke Daftar Peminjaman</a>
    </div>
</div>

</body>
</html>
