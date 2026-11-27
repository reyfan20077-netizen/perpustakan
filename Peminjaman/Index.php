<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>📅 Data Peminjaman</h1>
</header>

<nav>
    <a href="../index.php">🏠 Beranda</a>
    <a href="../buku/index.php">📖 Data Buku</a>
    <a href="../anggota/index.php">👤 Data Anggota</a>
    <a href="index.php">📅 Peminjaman</a>
</nav>

<div class="container">
    <h2>Daftar Peminjaman</h2>
    <a href="pinjam.php" class="btn">➕ Tambah Peminjaman</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT peminjaman.*, anggota.nama, buku.judul 
            FROM peminjaman 
            JOIN anggota ON peminjaman.id_anggota = anggota.id 
            JOIN buku ON peminjaman.id_buku = buku.id 
            ORDER BY peminjaman.id DESC");
        
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['tgl_pinjam']; ?></td>
            <td><?php echo $data['tgl_kembali']; ?></td>
            <td>
                <?php
                if ($data['status'] == 'Dipinjam') {
                    echo "<span style='color:orange; font-weight:bold;'>Dipinjam</span>";
                } else {
                    echo "<span style='color:green; font-weight:bold;'>Sudah Kembali</span>";
                }
                ?>
            </td>
            <td>
                <?php if ($data['status'] == 'Dipinjam') { ?>
                    <a href="kembali.php?id=<?php echo $data['id']; ?>" class="btn" style="background: #27ae60; padding:4px 8px; font-size:13px;">Kembalikan</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
