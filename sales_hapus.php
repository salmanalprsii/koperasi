<?php
include "koneksi.php";

$id = $_GET['id'];
$hapus = mysqli_query($koneksi, "DELETE FROM sales WHERE id_sales='$id'");

if($hapus){
  echo "<script>alert('Data sales berhasil dihapus');window.location='sales.php';</script>";
} else {
  echo "<script>alert('Gagal hapus data');window.location='sales.php';</script>";
}
?>
