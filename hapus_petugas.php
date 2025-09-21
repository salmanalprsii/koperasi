<?php
include "koneksi.php";

$id = $_GET['id'] ?? null;
if($id){
    $delete = mysqli_query($koneksi, "DELETE FROM petugas WHERE id_petugas = '$id'");
    if($delete){
        echo "<script>alert('Petugas berhasil dihapus');window.location='petugas.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    echo "<script>window.location='petugas.php';</script>";
}
