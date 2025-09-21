<?php
include "koneksi.php";

$id = $_GET['id'] ?? null;
if($id){
    $delete = mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi = '$id'");
    if($delete){
        echo "<script>alert('Data transaksi berhasil dihapus');window.location='transaksi.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    echo "<script>window.location='transaksi.php';</script>";
}
