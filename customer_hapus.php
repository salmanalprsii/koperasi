<?php include "koneksi.php"; ?>

<?php
$id = $_GET['id'];
$q = mysqli_query($koneksi, "DELETE FROM customer WHERE id_customer='$id'");

if($q){
  echo "<script>alert('Data berhasil dihapus'); window.location='customer.php';</script>";
} else {
  echo "<script>alert('Gagal hapus data'); window.location='customer.php';</script>";
}
?>
