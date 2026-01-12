<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$id_paket = $_POST['id_paket'] ?? 1; // default paket 1, bisa disesuaikan

// Jawaban benar sesuai soal HTML
$jawaban_benar = [
    'soal1' => 'B', // 5+7x2 = 19
    'soal2' => 'A', // 12:3 +4 =8
    'soal3' => 'A', // 3²+4² = 9+16=25? (B)
    'soal4' => 'B', // 2x+3 = 13
    'soal5' => 'A', // 36:6*2 =12
];

$skor = 0;
$total_soal = count($jawaban_benar);

// Hitung jawaban
foreach($jawaban_benar as $soal => $jawaban){
    if(isset($_POST[$soal]) && $_POST[$soal] === $jawaban){
        $skor++;
    }
}

// Simpan ke tabel nilai
mysqli_query($koneksi, "INSERT INTO nilai (id_user,id_paket,skor,total_soal) 
    VALUES ('$id_user','$id_paket','$skor','$total_soal')");

// Tampilkan popup sukses (bisa juga redirect)
echo "<script>
alert('Ujian selesai! Skor Anda: $skor / $total_soal');
window.location='index.php';
</script>";
?>
