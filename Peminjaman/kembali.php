<?php
include "../config/koneksi.php";
$id = $_GET['id'];

$query = mysqli_query($koneksi, "UPDATE peminjaman SET status='Sudah Kembali' WHERE id='$id'");

if ($query) {
    header("Location: index.php");
}
?>
