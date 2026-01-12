<?php
session_start();
include 'koneksi.php';
header('Content-Type: application/json');

if(!isset($_SESSION['id_user'])){
    echo json_encode(['status'=>'error','msg'=>'Silakan login terlebih dahulu']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $id_user = $_POST['id_user'];
    $id_paket = $_POST['id_paket'];
    $metode = $_POST['metode_pembayaran'];
    $nama_pengirim = $_POST['nama_pengirim'];

    // file path default null
    $file_path = null;

    // wajib upload untuk transfer/e-wallet
    if($metode === 'Transfer Bank' || $metode === 'E-Wallet'){
        if(!isset($_FILES['bukti_pembayaran']) || $_FILES['bukti_pembayaran']['error'] != 0){
            echo json_encode(['status'=>'error','msg'=>'Silakan upload bukti pembayaran']);
            exit;
        }

        $upload_dir = "uploads/";
        if(!is_dir($upload_dir)) mkdir($upload_dir,0755,true);

        $file_tmp = $_FILES['bukti_pembayaran']['tmp_name'];
        $file_name = time().'_'.basename($_FILES['bukti_pembayaran']['name']);
        $file_path = $upload_dir.$file_name;

        if(!move_uploaded_file($file_tmp, $file_path)){
            echo json_encode(['status'=>'error','msg'=>'Gagal upload file']);
            exit;
        }
    }

    // buat pendaftaran baru setiap kali submit
    $status_pendaftaran = 'aktif'; // paket langsung aktif
    mysqli_query($koneksi,"INSERT INTO pendaftaran (id_user,id_paket,status_pendaftaran) 
        VALUES ('$id_user','$id_paket','$status_pendaftaran')");
    $id_pendaftaran = mysqli_insert_id($koneksi);

    // ambil harga paket
    $harga = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT harga FROM paket WHERE id_paket='$id_paket'"))['harga'];

    // tentukan status pembayaran
    $status_pembayaran = ($metode === 'Bayar di Tempat') ? 'menunggu' : 'lunas';

    // simpan pembayaran
    $insert = mysqli_query($koneksi,"INSERT INTO pembayaran 
        (id_pendaftaran,metode_pembayaran,nama_pengirim,bukti_pembayaran,total_bayar,status_pembayaran) 
        VALUES ('$id_pendaftaran','$metode','$nama_pengirim','$file_path','$harga','$status_pembayaran')");

    if($insert){
        echo json_encode(['status'=>'success','msg'=>'Pembayaran berhasil']);
    } else {
        echo json_encode(['status'=>'error','msg'=>'Gagal menyimpan: '.mysqli_error($koneksi)]);
    }

} else {
    echo json_encode(['status'=>'error','msg'=>'Form tidak valid']);
}
?>
