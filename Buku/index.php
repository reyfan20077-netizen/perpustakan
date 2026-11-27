<?php include "../config/koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>📖 Data Buku</h1>
</header>

<nav>
    <a href="../index.php">🏠 Beranda</a>
    <a href="index.php">📖 Data Buku</a>
    <a href="../anggota/index.php">👤 Data Anggota</a>
    <a href="../peminjaman/index.php">📅 Peminjaman</a>
</nav>

<div class="container">
    <h2>Daftar Buku</h2>
    <a href="tambah.php" class="btn">➕ Tambah Buku Baru</a>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id DESC");
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['penulis']; ?></td>
            <td><?php echo $data['penerbit']; ?></td>
            <td><?php echo $data['tahun']; ?></td>
            <td><?php echo $data['stok']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $data['id']; ?>" class="edit">Ubah</a>
                <a href="hapus.php?id=<?php echo $data['id']; ?>" class="hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
