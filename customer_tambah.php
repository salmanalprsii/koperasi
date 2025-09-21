<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "koneksi.php"; ?>

<div class="content-wrapper p-4">
  <div class="content-header">
    <h3><i class="fa fa-plus-circle text-primary"></i> Tambah Customer</h3>
  </div>

  <div class="card">
    <div class="card-body">
      <form method="post" action="">
        <div class="mb-3">
          <label>Nama Customer</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
          <label>Telepon</label>
          <input type="text" name="telepon" class="form-control" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">
          <i class="fa fa-save"></i> Simpan
        </button>
        <a href="customer.php" class="btn btn-secondary">
          <i class="fa fa-arrow-left"></i> Kembali
        </a>
      </form>

      <?php
      if(isset($_POST['simpan'])){
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $telepon = $_POST['telepon'];

        $simpan = mysqli_query($koneksi, "INSERT INTO customer (nama, alamat, telepon) 
                                          VALUES ('$nama','$alamat','$telepon')");

        if($simpan){
          echo "<script>alert('Data berhasil disimpan');window.location='customer.php';</script>";
        }else{
          echo "<script>alert('Gagal simpan data');</script>";
        }
      }
      ?>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
