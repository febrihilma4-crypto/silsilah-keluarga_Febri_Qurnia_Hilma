<?php include "koneksi.php"; ?>
<?php include "menu.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="container">
    <h1>➕ Tambah Anggota</h1>
    <div class="card">
        <form method="POST">
            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" required>

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih --</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>

            <button type="submit" name="simpan">Simpan</button>
        </form>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $tgl = $_POST['tanggal_lahir'];
    $jk = $_POST['jenis_kelamin'];
    mysqli_query($conn, "INSERT INTO anggota(nama, tanggal_lahir, jenis_kelamin) VALUES('$nama','$tgl','$jk')");
    echo "<script>alert('Data berhasil disimpan'); window.location='index.php';</script>";
}
?>

</body>
</html>
