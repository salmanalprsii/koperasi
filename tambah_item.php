<?php
include "header.php";
include "sidebar.php";
include "koneksi.php";

if(isset($_POST['submit'])){
    $nama_item = mysqli_real_escape_string($koneksi, $_POST['nama_item']);
    $uom = mysqli_real_escape_string($koneksi, $_POST['uom']);
    $harga_beli = (int)$_POST['harga_beli'];
    $harga_jual = (int)$_POST['harga_jual'];

    $insert = mysqli_query($koneksi, "INSERT INTO item (nama_item, uom, harga_beli, harga_jual) VALUES ('$nama_item', '$uom', $harga_beli, $harga_jual)");

    if($insert){
        echo "<script>alert('Item berhasil ditambahkan');window.location='item.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="content-wrapper p-4">
  <h3>Tambah Item</h3>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Nama Item</label>
      <input type="text" name="nama_item" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>UOM (Unit of Measure)</label>
      <input type="text" name="uom" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Harga Beli</label>
      <input type="number" name="harga_beli" class="form-control" required min="0" step="1">
    </div>
    <div class="mb-3">
      <label>Harga Jual</label>
      <input type="number" name="harga_jual" class="form-control" required min="0" step="1">
    </div>
    <button type="submit" name="submit" class="btn btn-warning">Simpan</button>
    <a href="item.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
