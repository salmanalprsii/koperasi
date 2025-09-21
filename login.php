<?php
session_start();
include "koneksi.php";

$err = '';

if(isset($_POST['username']) && isset($_POST['password'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // Ambil data user dari database
    $query = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username'");
    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query);
        // Cek password
        if(password_verify($password, $data['password'])){
            // Login berhasil, simpan session
            $_SESSION['id_petugas'] = $data['id_petugas'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['nama_petugas'] = $data['nama_petugas'];
            header("Location: dashboard.php");
            exit;
        } else {
            $err = "Password salah!";
        }
    } else {
        $err = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Login - Koperasi Pegawai</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-box {
      width: 400px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      border-radius: 10px;
      overflow: hidden;
      background: #fff;
    }
    .card-header {
      background: #5a4fcf;
      color: white;
      font-weight: 700;
      font-size: 1.5rem;
      text-align: center;
      padding: 1.5rem;
      letter-spacing: 1px;
    }
    .login-box-msg {
      font-size: 1.1rem;
      margin-bottom: 1.5rem;
      color: #555;
      text-align: center;
      font-weight: 600;
    }
    .form-control {
      border-radius: 30px !important;
      padding-left: 2.5rem !important;
      height: 45px !important;
      font-size: 1rem !important;
    }
    .input-group-text {
      background: #5a4fcf !important;
      border-radius: 30px !important;
      border: none !important;
      color: white !important;
      width: 45px;
      justify-content: center;
    }
    .btn-primary {
      border-radius: 30px;
      background: #5a4fcf;
      border: none;
      font-weight: 600;
      font-size: 1.1rem;
      padding: 10px 0;
      transition: background 0.3s ease;
    }
    .btn-primary:hover {
      background: #483bbd;
    }
    .text-danger {
      text-align: center;
      margin-bottom: 1rem;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <div class="card card-outline">
      <div class="card-header">Koperasi Pegawai</div>
      <div class="card-body">
        <p class="login-box-msg">Silakan login untuk melanjutkan</p>

        <?php if($err != ''): ?>
          <div class="text-danger"><?= htmlspecialchars($err); ?></div>
        <?php endif; ?>

        <form action="" method="post" autocomplete="off">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
            </div>
            <input type="text" class="form-control" placeholder="Username" name="username" required autofocus />
          </div>
          <div class="input-group mb-4">
            <div class="input-group-prepend">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
            </div>
            <input type="password" class="form-control" placeholder="Password" name="password" required />
          </div>
          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary btn-block">Login</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
