<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "koneksi.php"; ?>

<?php
$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM customer WHERE id_customer='$id'");
$data = mysqli_fetch_array($q);
?>

<div class="content-wrapper p-4">
  <h3><i class="fa fa-edit"></i> Edit Customer</h3>
  <div class="card">
    <div class="card-body">
      <form method="post" action="">
        <div class="mb-3">
          <label>Nama Customer</label>
          <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
        </div>
        <div class="mb-3">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" required><?= $data['alamat']; ?></textarea>
        </div>
        <div class="mb-3">
          <label>Telepon</label>
          <input type="text" name="telpon" class="form-control" value="<?= $data['telepon']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-warning">Update</button>
        <a href="customer.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<?php
if(isset($_POST['update'])){
  $nama   = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $telpon = $_POST['telpon'];

  $q = mysqli_query($koneksi, "UPDATE customer 
                               SET nama='$nama', alamat='$alamat', telepon='$telpon' 
                               WHERE id_customer='$id'");

  if($q){
    echo "<script>alert('Data berhasil diupdate'); window.location='customer.php';</script>";
  } else {
    echo "<script>alert('Gagal update data: ".mysqli_error($koneksi)."');</script>";
  }
}
?>

<?php include "footer.php"; ?>
