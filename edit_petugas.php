<?php
include "header.php";
include "sidebar.php";
include "koneksi.php";

// Ambil id dari URL
$id = $_GET['id'] ?? null;
if(!$id){
    echo "<script>window.location='petugas.php';</script>";
    exit;
}

// Ambil data petugas dari database
$query = mysqli_query($koneksi, "SELECT * FROM petugas WHERE id_petugas = '$id'");
$data = mysqli_fetch_assoc($query);
if(!$data){
    echo "<script>alert('Data petugas tidak ditemukan');window.location='petugas.php';</script>";
    exit;
}

// Proses update ketika form disubmit
if(isset($_POST['submit'])){
    $nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);

    // Update password jika diisi
    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $update = mysqli_query($koneksi, "UPDATE petugas SET nama_petugas='$nama_petugas', username='$username', password='$password' WHERE id_petugas='$id'");
    } else {
        $update = mysqli_query($koneksi, "UPDATE petugas SET nama_petugas='$nama_petugas', username='$username' WHERE id_petugas='$id'");
    }

    if($update){
        echo "<script>alert('Petugas berhasil diupdate');window.location='petugas.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<div class="content-wrapper p-4">
  <h3>Edit Petugas</h3>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Nama Petugas</label>
      <input type="text" name="nama_petugas" class="form-control" required value="<?= htmlspecialchars($data['nama_petugas']); ?>">
    </div>
    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($data['username']); ?>">
    </div>
    <div class="mb-3">
      <label>Password <small>(Kosongkan jika tidak ingin mengganti)</small></label>
      <input type="password" name="password" class="form-control" minlength="6">
    </div>
    <button type="submit" name="submit" class="btn btn-secondary">Update</button>
    <a href="petugas.php" class="btn btn-warning">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
