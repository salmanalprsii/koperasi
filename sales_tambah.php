<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "koneksi.php"; ?>

<div class="content-wrapper p-4">
  <div class="content-header">
    <h3><i class="fa fa-plus-circle text-success"></i> Tambah Sales</h3>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="post" action="">
        <div class="mb-3">
          <label>Nama Sales</label>
          <input type="text" name="nama_sales" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Tanggal</label>
          <input type="date" name="tgl_sales" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Total</label>
          <input type="number" name="total" class="form-control" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
        <a href="sales.php" class="btn btn-secondary">Kembali</a>
      </form>

      <?php
      if(isset($_POST['simpan'])){
        $nama = $_POST['nama_sales'];
        $tgl  = $_POST['tgl_sales'];
        $total= $_POST['total'];

        $simpan = mysqli_query($koneksi, "INSERT INTO sales (nama_sales,tgl_sales,total) 
                                          VALUES ('$nama','$tgl','$total')");
        if($simpan){
          echo "<script>alert('Data sales berhasil disimpan');window.location='sales.php';</script>";
        } else {
          echo "<script>alert('Gagal simpan data');</script>";
        }
      }
      ?>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
