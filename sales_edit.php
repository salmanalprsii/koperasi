<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "koneksi.php"; ?>

<?php
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM sales WHERE id_sales='$id'"));
?>

<div class="content-wrapper p-4">
  <div class="content-header">
    <h3><i class="fa fa-edit text-warning"></i> Edit Sales</h3>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="post" action="">
        <div class="mb-3">
          <label>Nama Sales</label>
          <input type="text" name="nama_sales" class="form-control" value="<?= $data['nama_sales']; ?>" required>
        </div>
        <div class="mb-3">
          <label>Tanggal</label>
          <input type="date" name="tgl_sales" class="form-control" value="<?= $data['tgl_sales']; ?>" required>
        </div>
        <div class="mb-3">
          <label>Total</label>
          <input type="number" name="total" class="form-control" value="<?= $data['total']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-warning"><i class="fa fa-save"></i> Update</button>
        <a href="sales.php" class="btn btn-secondary">Kembali</a>
      </form>

      <?php
      if(isset($_POST['update'])){
        $nama = $_POST['nama_sales'];
        $tgl  = $_POST['tgl_sales'];
        $total= $_POST['total'];

        $update = mysqli_query($koneksi, "UPDATE sales SET nama_sales='$nama', tgl_sales='$tgl', total='$total' WHERE id_sales='$id'");
        if($update){
          echo "<script>alert('Data sales berhasil diupdate');window.location='sales.php';</script>";
        } else {
          echo "<script>alert('Gagal update data');</script>";
        }
      }
      ?>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
