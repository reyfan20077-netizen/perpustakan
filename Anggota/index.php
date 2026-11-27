<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>👤 Data Anggota</h1>
</header>

<nav>
    <a href="../index.php">🏠 Beranda</a>
    <a href="../buku/index.php">📖 Data Buku</a>
    <a href="index.php">👤 Data Anggota</a>
    <a href="../peminjaman/index.php">📅 Peminjaman</a>
</nav>

<div class="container">
    <h2>Daftar Anggota</h2>
    <a href="tambah.php" class="btn">➕ Tambah Anggota Baru</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No. HP</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id DESC");
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['no_hp']; ?></td>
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
