<?php
include "koneksi.php";

if (isset($_POST['id_anggota']) && isset($_POST['tipe_relasi'])) {
    $id_anggota = intval($_POST['id_anggota']);
    $tipe_relasi = $_POST['tipe_relasi'];

    $sql = "INSERT INTO relasi (id_anggota, tipe_relasi) VALUES ($id_anggota, '$tipe_relasi')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Relasi berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan relasi!'); window.location='tambah_relasi.php';</script>";
    }
}
?>
