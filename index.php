<?php include "koneksi.php"; ?>
<?php include "menu.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Silsilah Keluarga</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="container">
    <h1>✨ Sistem Silsilah Keluarga ✨</h1>

    <!-- ==================== DATA ANGGOTA ==================== -->
    <div class="card">
        <h2>Data Anggota</h2>
        <table>
            <tr>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Aksi</th>
            </tr>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM anggota");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['nama']}</td>
                        <td>{$row['tanggal_lahir']}</td>
                        <td>{$row['jenis_kelamin']}</td>
                        <td>
                            <a href='hapus_anggota.php?id={$row['id_anggota']}'
                               onclick=\"return confirm('Yakin hapus {$row['nama']}?');\">
                               Hapus
                            </a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>

    <!-- ==================== DATA RELASI ==================== -->
    <div class="card">
        <h2>Data Relasi</h2>
        <table>
            <tr>
                <th>ID Relasi</th>
                <th>Nama Anggota</th>
                <th>Tipe Relasi</th>
                <th>Aksi</th>
            </tr>
            <?php
            $result = mysqli_query($conn, "SELECT r.id_relasi, a.nama, r.tipe_relasi 
                                           FROM relasi r
                                           JOIN anggota a ON r.id_anggota = a.id_anggota");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id_relasi']}</td>
                        <td>{$row['nama']}</td>
                        <td>{$row['tipe_relasi']}</td>
                        <td>
                            <a href='hapus_relasi.php?id={$row['id_relasi']}'
                               onclick=\"return confirm('Yakin hapus relasi ini?');\">
                               Hapus
                            </a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>

</div>

</body>
</html>
