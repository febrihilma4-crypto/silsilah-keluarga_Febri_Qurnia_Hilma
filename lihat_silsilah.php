<?php
include "koneksi.php";
include "menu.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lihat Silsilah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container card">
    <h2>Lihat Silsilah Keluarga</h2>

    <?php
    // Query ke tabel anggota
    $sql = "SELECT * FROM anggota";
    $result = mysqli_query($conn, $sql);

    // Cek apakah query berhasil
    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Nama</th><th>Jenis Kelamin</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row["id_anggota"] . "</td>";
            echo "<td>" . $row["nama"] . "</td>";
            echo "<td>" . $row["jenis_kelamin"] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Tidak ada data anggota.</p>";
    }
    ?>
</div>
</body>
</html>
