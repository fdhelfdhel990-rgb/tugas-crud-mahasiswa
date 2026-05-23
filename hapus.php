<?php
session_start();
include 'koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    // Proses hapus data
    $hapus = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");
    
    if($hapus){
        $_SESSION['pesan'] = "Data berhasil dihapus!";
        $_SESSION['tipe'] = "danger";
    } else {
        $_SESSION['pesan'] = "Data gagal dihapus!";
        $_SESSION['tipe'] = "warning";
    }
}
header("Location: index.php");
exit;
?>