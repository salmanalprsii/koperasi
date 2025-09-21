<?php
include "header.php";
include "sidebar.php";
include "koneksi.php";

$id = $_GET['id'] ?? null;
if(!$id){
    echo "<script>window.location='item.php';</script>";
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM item WHERE id_item = '$id'");
$data = mysqli_fetch_assoc($query);
if(!$data){
    echo "<script>alert('Data item tidak ditemukan');window.location='item.php';</script>";
    exit;
}

if(isset($_POST['submit'])){
    $nama_item = mysqli_real_escape_string($koneksi, $_POST['nama_item']);
    $uom = mysqli_real_escape_string($koneksi, $_POST['uom']);
    $harga_beli = (int)$_POST['harga_beli'];
    $harga_jual = (int)$_POST['harga_jual'];

    $update = mysqli_query($koneksi, "UPDATE item SET nama_item='$nama_item', uom='$uom', harga_beli=$harga_beli, harga_jual=$harga_jual WHERE id_item='$id'");

    if($update){
        echo "<script>alert('Item berhasil diupdate');window.location='item.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="content-wrapper p-4">
  <h3>Edit Item</h3>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Nama Item</label>
      <input type="text" name="nama_item" class="form-control" required value="<?= htmlspecialchars($data['nama_item']); ?>">
    </div>
    <div class="mb-3">
      <label>UOM (Unit of Measure)</label>
      <input type="text" name="uom" class="form-control" required value="<?= htmlspecialchars($data['uom']); ?>">
    </div>
    <div class="mb-3">
      <label>Harga Beli</label>
      <input type="number" name="harga_beli" class="form-control" required min="0" step="1" value="<?= $data['harga_beli']; ?>">
    </div>
    <div class="mb-3">
      <label>Harga Jual</label>
      <input type="number" name="harga_jual" class="form-control" required min="0" step="1" value="<?= $data['harga_jual']; ?>">
    </div>
    <button type="submit" name="submit" class="btn btn-warning">Update</button>
    <a href="item.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
