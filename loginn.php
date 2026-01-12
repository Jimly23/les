<?php
session_start();
include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

if ($user) {
    if (password_verify($password, $user['password'])) {

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama_lengkap'];

        // cek paket aktif
        $cekPaket = mysqli_query(
            $koneksi,
            "SELECT * FROM pendaftaran 
             WHERE id_user='{$user['id_user']}' 
             AND status_pendaftaran='aktif'"
        );

        if (mysqli_num_rows($cekPaket) > 0) {
            header("Location: index.html");
        } else {
            header("Location: paket.php");
        }
        exit;

    } else {
        // PASSWORD SALAH
        echo "<script>
                alert('Password salah!');
                window.location.href = 'login.html';
              </script>";
        exit;
    }
} else {
    // EMAIL TIDAK TERDAFTAR
    echo "<script>
            alert('Email tidak terdaftar!');
            window.location.href = 'login.html';
          </script>";
    exit;
}
