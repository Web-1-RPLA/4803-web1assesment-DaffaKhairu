<?php
<title> 49-03 607062500043 Daffa Khairu Nasywan </title>
require_once "koneksi.php";
if (empty($_POST['nama lengkap'])) {
    echo "<p>Nama tidak boleh kosong.</p>";
    exit();
}

if (empty($_POST['no KTP'])) {
    echo "<p>Isian tidak boleh kosong.</p>";
    exit();
}
$nama = $_POST['nama lengkap'];
$no_ktp = $_POST['no ktp'];
$id_kategori = $_POST['id_kategori'];

$sql = "INSERT INTO tamu (judul, isi, id_kategori) VALUES ('$judul', '$isi', '$id_kategori')";

if (mysqli_query($conn, $sql)) {
    echo "Berita berhasil ditambahkan!";
    header("refresh:2;url=inputberita.php"); 
} else {
    echo "Gagal menambahkan berita.";
}
?>