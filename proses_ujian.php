<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

/* ======================
   JAWABAN BENAR
====================== */
$kunci = [
    'j1' => 'B',
    'j2' => 'A',
    'j3' => 'A',
    'j4' => 'B',
    'j5' => 'A'
];

$skor = 0;
$total_soal = count($kunci);

foreach ($kunci as $soal => $jawaban_benar) {
    if (isset($_POST[$soal]) && $_POST[$soal] == $jawaban_benar) {
        $skor++;
    }
}

/* ======================
   AMBIL PAKET USER
====================== */
$q = mysqli_query($koneksi, "
    SELECT id_paket FROM pendaftaran
    WHERE id_user='$id_user' AND status_pendaftaran='aktif'
");

if (mysqli_num_rows($q) == 0) {
    echo "Kamu belum punya paket aktif.";
    exit;
}

$data = mysqli_fetch_assoc($q);
$id_paket = $data['id_paket'];

/* ======================
   SIMPAN NILAI
====================== */
mysqli_query($koneksi, "
    INSERT INTO nilai (id_user, id_paket, skor, total_soal)
    VALUES ('$id_user','$id_paket','$skor','$total_soal')
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Ujian</title>

    <!-- CSS LANGSUNG DI FILE INI -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            display: flex;
            flex-direction: column;
        }

        header {
            padding: 20px;
            text-align: center;
            color: #fff;
            font-size: 20px;
            font-weight: bold;
        }

        .result-page {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .result-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            animation: fadeIn 0.5s ease-in-out;
        }

        .result-icon {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .result-card h2 {
            margin-bottom: 10px;
            color: #333;
        }

        .result-desc {
            color: #666;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .result-score {
            font-size: 48px;
            font-weight: bold;
            color: #4e73df;
            margin-bottom: 25px;
        }

        .result-score span {
            font-size: 22px;
            color: #999;
        }

        .btn-primary {
            display: inline-block;
            padding: 12px 30px;
            background: #4e73df;
            color: #fff;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .btn-primary:hover {
            background: #375acb;
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

<header>
    Les Matematika Intensif Mulia Ilmu
</header>

<div class="result-page">
    <div class="result-card">
        <div class="result-icon">🎉</div>
        <h2>Ujian Selesai</h2>
        <p class="result-desc">Nilai ujian kamu adalah</p>

        <div class="result-score">
            <?= $skor ?> <span>/ <?= $total_soal ?></span>
        </div>

        <a href="index.html" class="btn-primary">Kembali</a>
    </div>
</div>

</body>
</html>
