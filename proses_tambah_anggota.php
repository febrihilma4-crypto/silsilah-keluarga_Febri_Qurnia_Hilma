<?php
include "koneksi.php";

$nama = $_POST['nama'];
$tahun = $_POST['tahun'];
$jk = $_POST['jenis_kelamin'];

$sql = "INSERT INTO anggota (nama, tanggal_lahir, jenis_kelamin)
        VALUES ('$nama', '$tahun', '$jk')";
        
if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Anggota berhasil ditambahkan');window.location='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
