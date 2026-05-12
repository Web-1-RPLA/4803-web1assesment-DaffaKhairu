<!DOCTYPE html>
<html lang="en">
<head>
    <title> 49-03 607062500043 Daffa Khairu Nasywan </title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang</title>
</head>
<body>
    <h1>Data tamu</h1>
    <a href="tambahtamu.php?">tambah tamu</a><br>
    <a href="index.php?kategori">home</a>
</body>
</html>
<?php
require_once "koneksi.php";

if (isset($_GET['tamu']))  
    $tamu = $_GET['tamu'];
    
    $sql = "SELECT r.id_tamu, r.id_kamar 
            FROM reservasi r 
            INNER JOIN tamu t ON t.id_tamu = t.id 
            WHERE t.tamu = '$tamu'";
            
    $result = mysqli_query($conn, $sql);
    
    echo "<h1>Berita $kategori</h1>";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            echo "<h3>" . $row['judul'] . "</h3>";
            echo "<p>" . $row['isi'] . "</p>";
            echo "<hr>";
        }
    } else {
        echo "<p>Belum ada data tamu.</p>";
}
?>
