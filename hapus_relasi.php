<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM relasi WHERE id_relasi = $id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Relasi berhasil dihapus'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal hapus relasi'); window.location='index.php';</script>";
    }
}
?>
