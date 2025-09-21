<?php
include "header.php";
include "sidebar.php";
include "koneksi.php";

// Proses form ketika tombol submit ditekan
if(isset($_POST['submit'])){
    $nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password

    // Cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Username sudah digunakan, silakan pilih username lain');</script>";
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO petugas (nama_petugas, username, password) VALUES ('$nama_petugas', '$username', '$password')");
        if($insert){
            echo "<script>alert('Petugas berhasil ditambahkan');window.location='petugas.php';</script>";
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<style>
.content-wrapper {
    background: linear-gradient(135deg, #f8f9fa, #eef2f7);
    min-height: 100vh;
    padding: 20px;
}
h3 {
    color: #2c3e50;
    font-family: 'Poppins', sans-serif;
    margin-bottom: 20px;
}
.btn-secondary, .btn-warning {
    border-radius: 30px;
    padding: 8px 18px;
    font-weight: 600;
}
</style>

<div class="content-wrapper">
  <h3><i class="fa fa-user-plus text-secondary"></i> Tambah Petugas</h3>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Nama Petugas</label>
      <input type="text" name="nama_petugas" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required minlength="6">
    </div>
    <button type="submit" name="submit" class="btn btn-secondary">Simpan</button>
    <a href="petugas.php" class="btn btn-warning">Batal</a>
  </form>
</div>

<?php include "footer.php"; ?>
