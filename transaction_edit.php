<?php
include "header.php";
include "sidebar.php";
include "koneksi.php";

$id = $_GET['id'] ?? null;
if(!$id){
    echo "<script>window.location='transaksi.php';</script>";
    exit;
}

// Ambil data transaksi
$query = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = '$id'");
$data = mysqli_fetch_array($query);
if(!$data){
    echo "<script>alert('Data tidak ditemukan');window.location='transaksi.php';</script>";
    exit;
}

if(isset($_POST['submit'])){
    $tanggal = $_POST['tanggal'];
    $id_customer = $_POST['id_customer'];
    $id_sales = $_POST['id_sales'];
    $id_petugas = $_POST['id_petugas'];
    $total = $_POST['total'];

    $update = mysqli_query($koneksi, "UPDATE transaksi SET tanggal='$tanggal', id_customer='$id_customer', id_sales='$id_sales', id_petugas='$id_petugas', total='$total' WHERE id_transaksi='$id'");

    if($update){
        echo "<script>alert('Data transaksi berhasil diupdate');window.location='transaksi.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="content-wrapper p-4">
  <h3>Edit Transaksi</h3>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required value="<?= $data['tanggal']; ?>">
    </div>
    <div class="mb-3">
      <label>Customer</label>
      <select name="id_customer" class="form-control" required>
        <option value="">-- Pilih Customer --</option>
        <?php
        $customers = mysqli_query($koneksi, "SELECT id_customer, nama FROM customer");
        while($c = mysqli_fetch_array($customers)){
          $selected = ($c['id_customer'] == $data['id_customer']) ? "selected" : "";
          echo "<option value='".$c['id_customer']."' $selected>".$c['nama']."</option>";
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
          $selected = ($s['id_sales'] == $data['id_sales']) ? "selected" : "";
          echo "<option value='".$s['id_sales']."' $selected>".$s['nama_sales']."</option>";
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
          $selected = ($p['id_petugas'] == $data['id_petugas']) ? "selected" : "";
          echo "<option value='".$p['id_petugas']."' $selected>".$p['nama_petugas']."</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Total</label>
      <input type="number" name="total" class="form-control" required min="0" step="1" value="<?= $data['total']; ?>">
    </div>
    <button type="submit" name="submit" class="btn btn-info">Update</button>
    <a href="transaksi.php" class="btn btn-secondary">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
