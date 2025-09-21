<?php
include "header.php";
include "sidebar.php";
include "koneksi.php";

if(isset($_POST['submit'])){
    $tanggal = $_POST['tanggal'];
    $id_customer = $_POST['id_customer'];
    $id_sales = $_POST['id_sales'];
    $id_petugas = $_POST['id_petugas'];
    $total = $_POST['total'];

    $insert = mysqli_query($koneksi, "INSERT INTO transaksi (tanggal, id_customer, id_sales, id_petugas, total) VALUES ('$tanggal', '$id_customer', '$id_sales', '$id_petugas', '$total')");

    if($insert){
        echo "<script>alert('Data transaksi berhasil ditambahkan');window.location='transaksi.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="content-wrapper p-4">
  <h3>Tambah Transaksi</h3>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Customer</label>
      <select name="id_customer" class="form-control" required>
        <option value="">-- Pilih Customer --</option>
        <?php
        $customers = mysqli_query($koneksi, "SELECT id_customer, nama FROM customer");
        while($c = mysqli_fetch_array($customers)){
          echo "<option value='".$c['id_customer']."'>".$c['nama']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Sales</label>
      <select name="id_sales" class="form-control" required>
        <option value="">-- Pilih Sales --</option>
        <?php
        $sales = mysqli_query($koneksi, "SELECT id_sales, nama_sales FROM sales");
        while($s = mysqli_fetch_array($sales)){
          echo "<option value='".$s['id_sales']."'>".$s['nama_sales']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Petugas</label>
      <select name="id_petugas" class="form-control" required>
        <option value="">-- Pilih Petugas --</option>
        <?php
        $petugas = mysqli_query($koneksi, "SELECT id_petugas, nama_petugas FROM petugas");
        while($p = mysqli_fetch_array($petugas)){
          echo "<option value='".$p['id_petugas']."'>".$p['nama_petugas']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Total</label>
      <input type="number" name="total" class="form-control" required min="0" step="1">
    </div>
    <button type="submit" name="submit" class="btn btn-danger">Simpan</button>
    <a href="transaksi.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
