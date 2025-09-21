<?php
include "koneksi.php";

$id = $_GET['id'] ?? null;
if($id){
    $delete = mysqli_query($koneksi, "DELETE FROM item WHERE id_item = '$id'");
    if($delete){
        echo "<script>alert('Item berhasil dihapus');window.location='item.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    echo "<script>window.location='item.php';</script>";
}
