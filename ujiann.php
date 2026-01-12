<?php
session_start();
include "koneksi.php";

/* =====================
   CEK LOGIN
===================== */
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

/* =====================
   CEK PENDAFTARAN AKTIF
===================== */
$q = mysqli_query($koneksi, "
    SELECT p.id_paket, pk.nama_paket
    FROM pendaftaran p
    JOIN paket pk ON p.id_paket = pk.id_paket
    WHERE p.id_user = '$id_user'
    AND p.status_pendaftaran = 'aktif'
");

if (mysqli_num_rows($q) == 0) {

echo '
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ujian Belum Tersedia</title>
     <link rel="stylesheet" href="css/style.css">
<body>

    <header>
        <h1>Les Matematika Intensif Mulia Ilmu</h1>
        <nav>
            <a href="index.html">Beranda</a>
            <a href="login.html">Masuk</a>
            <a href="register.html">Daftar</a>
        </nav>
    </header>

</body>
    <style>

        
        body {
            background: #f2f6fc;
            font-family: Arial, sans-serif;
        }
        .popup-box {
            max-width: 500px;
            margin: 120px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
        }
        .popup-box .icon {
            font-size: 50px;
            color: #e74c3c;
        }
        .popup-box h2 {
            color: #1e40af;
            margin-top: 15px;
        }
        .popup-box p {
            color: #555;
            margin: 10px 0;
        }
        .popup-box a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        .popup-box a:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="popup-box">
    <div class="icon">❌</div>
    <h2>Ujian Belum Tersedia</h2>
    <p>Status pendaftaran kamu belum aktif.</p>
    <p>Silakan pilih paket dan lakukan pembayaran terlebih dahulu.</p>
    <a href="paket.php">Pilih Paket</a>
</div>

</body>
</html>
';

exit;
}


$data = mysqli_fetch_assoc($q);
$id_paket   = $data['id_paket'];
$nama_paket = $data['nama_paket'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ujian Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Les Matematika Intensif</h1>
    <nav>
        <a href="paket.php">Paket</a>
        <a href="index.html">Keluar</a>
    </nav>
</header>

<div class="container exam-container">
    <h2>Ujian Online Matematika</h2>
    <p><b>Paket:</b> <?= $nama_paket ?></p>

    <form method="POST" action="proses_ujian.php">
        <input type="hidden" name="id_paket" value="<?= $id_paket ?>">

        <div class="soal">
            <h4>1. Hasil dari 5 + 7 × 2 adalah …</h4>
            <label><input type="radio" name="j1" value="A"> 24</label><br>
            <label><input type="radio" name="j1" value="B"> 19</label><br>
            <label><input type="radio" name="j1" value="C"> 26</label><br>
            <label><input type="radio" name="j1" value="D"> 17</label>
        </div>

        <div class="soal">
            <h4>2. Bentuk sederhana dari 12 : 3 + 4 adalah …</h4>
            <label><input type="radio" name="j2" value="A"> 8</label><br>
            <label><input type="radio" name="j2" value="B"> 7</label><br>
            <label><input type="radio" name="j2" value="C"> 6</label><br>
            <label><input type="radio" name="j2" value="D"> 5</label>
        </div>

        <div class="soal">
            <h4>3. Nilai dari 3² + 4² adalah …</h4>
            <label><input type="radio" name="j3" value="A"> 49</label><br>
            <label><input type="radio" name="j3" value="B"> 25</label><br>
            <label><input type="radio" name="j3" value="C"> 13</label><br>
            <label><input type="radio" name="j3" value="D"> 7</label>
        </div>

        <div class="soal">
            <h4>4. Jika x = 5, maka nilai dari 2x + 3 adalah …</h4>
            <label><input type="radio" name="j4" value="A"> 10</label><br>
            <label><input type="radio" name="j4" value="B"> 13</label><br>
            <label><input type="radio" name="j4" value="C"> 15</label><br>
            <label><input type="radio" name="j4" value="D"> 8</label>
        </div>

        <div class="soal">
            <h4>5. Hasil dari 36 : 6 × 2 adalah …</h4>
            <label><input type="radio" name="j5" value="A"> 12</label><br>
            <label><input type="radio" name="j5" value="B"> 6</label><br>
            <label><input type="radio" name="j5" value="C"> 18</label><br>
            <label><input type="radio" name="j5" value="D"> 24</label>
        </div>

        <button type="submit" class="btn-primary">Selesai Ujian</button>
    </form>
</div>

</body>
</html>
