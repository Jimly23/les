<?php
include 'koneksi.php';

$nama = $_POST['nama_lengkap'];
$tempat = $_POST['tempat_lahir'];
$tgl = $_POST['tanggal_lahir'];
$sekolah = $_POST['asal_sekolah'];
$wali = $_POST['nama_wali'];
$alamat = $_POST['alamat'];
$telp = $_POST['no_telepon'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "INSERT INTO users 
(nama_lengkap, tempat_lahir, tanggal_lahir, asal_sekolah, nama_wali, alamat, no_telepon, email, password)
VALUES
('$nama','$tempat','$tgl','$sekolah','$wali','$alamat','$telp','$email','$password')";

mysqli_query($koneksi, $query);
header("Location: login.html?register=success");
exit;
?>
