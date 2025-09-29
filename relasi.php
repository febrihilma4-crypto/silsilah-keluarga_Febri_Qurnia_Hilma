<?php
$koneksi = mysqli_connect("localhost", "root", "", "silsilah");
if (!$koneksi) { die("Koneksi gagal: " . mysqli_connect_error()); }
$anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Relasi</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; }
        .navbar { background: #007bff; padding: 15px; text-align: center; }
        .navbar a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        .navbar a:hover { color: #ffeb3b; }
        .container {
            max-width: 600px; margin: 50px auto; background: white; padding: 25px;
            border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        h2 { text-align: center; color: #ff9800; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        select, button {
            width: 100%; padding: 10px; margin-top: 5px; border-radius: 6px; border: 1px solid #ccc;
        }
        button {
            margin-top: 20px; background: #ff9800; color: white; border: none; cursor: pointer;
        }
        button:hover { background: #e68900; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="navbar">
    <a href="index.php">Dashboard</a>
    <a href="tambah_anggota.php">Tambah Anggota</a>
    <a href="relasi.php">Tambah Relasi</a>
    <a href="lihat_silsilah.php">Lihat Silsilah</a>
</div>

<div class="container">
    <h2>Tambah Relasi Keluarga</h2>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_anggota = $_POST['id_anggota'];
        $id_relasi  = $_POST['id_relasi'];
        $tipe_relasi = $_POST['tipe_relasi'];

        $sql = "INSERT INTO relasi (id_anggota, id_relasi, tipe_relasi) VALUES ('$id_anggota','$id_relasi','$tipe_relasi')";
        if (mysqli_query($koneksi, $sql)) {
            echo "<div class='success'>✅ Relasi berhasil ditambahkan!</div>";
        } else {
            echo "<div class='error'>❌ Gagal: " . mysqli_error($koneksi) . "</div>";
        }
    }
    ?>
    <form method="POST">
        <label>Pilih Anggota</label>
        <select name="id_anggota" required>
            <option value="">-- Pilih --</option>
            <?php while($row = mysqli_fetch_assoc($anggota)) { ?>
                <option value="<?= $row['id'] ?>"><?= $row['nama'] ?></option>
            <?php } ?>
        </select>
        <label>Relasi Dengan</label>
        <select name="id_relasi" required>
            <option value="">-- Pilih --</option>
            <?php 
            $anggota2 = mysqli_query($koneksi, "SELECT * FROM anggota");
            while($row = mysqli_fetch_assoc($anggota2)) { ?>
                <option value="<?= $row['id'] ?>"><?= $row['nama'] ?></option>
            <?php } ?>
        </select>
        <label>Tipe Relasi</label>
        <select name="tipe_relasi" required>
            <option value="ayah">Ayah</option>
            <option value="ibu">Ibu</option>
            <option value="anak">Anak</option>
            <option value="pasangan">Pasangan</option>
        </select>
        <button type="submit">Simpan Relasi</button>
    </form>
</div>
</body>
</html>
