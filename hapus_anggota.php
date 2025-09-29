<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 
    $query = "DELETE FROM anggota WHERE id_anggota = $id";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Anggota berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus anggota!'); window.location='index.php';</script>";
    }
}
?>
