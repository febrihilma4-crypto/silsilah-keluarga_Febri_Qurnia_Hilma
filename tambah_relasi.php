<?php include "koneksi.php"; ?>
<?php include "menu.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Relasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Tambah Relasi Keluarga</h2>
    <form action="proses_tambah_relasi.php" method="POST">
        <label for="id_anggota">Pilih Anggota:</label>
        <select name="id_anggota" required>
            <option value="">-- Pilih Anggota --</option>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM anggota");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['id_anggota']}'>{$row['nama']} ({$row['tanggal_lahir']})</option>";
            }
            ?>
        </select>
        <br><br>

        <label for="tipe_relasi">Pilih Relasi:</label>
        <select name="tipe_relasi" required>
            <option value="">-- Pilih Relasi --</option>
            <option value="ayah">Ayah</option>
            <option value="istri">Ibu</option>
            <option value="anak">Anak</option>
        </select>
        <br><br>

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>
