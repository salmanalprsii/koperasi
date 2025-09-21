<?php
include 'koneksi.php';
$db = new Koneksi();

$username = 'admin';
$plainPassword = 'admin123';
$hashPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

// cek apakah user admin sudah ada
$stmt = $db->conn->prepare("SELECT id_petugas FROM petugas WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    // update password
    $db->conn->query("UPDATE petugas SET password='$hashPassword', nama_petugas='Administrator' WHERE username='$username'");
    echo "✅ Password admin berhasil diupdate menjadi <b>$plainPassword</b><br>";
} else {
    // buat user admin baru
    $db->conn->query("INSERT INTO petugas (username, password, nama_petugas) VALUES ('$username', '$hashPassword', 'Administrator')");
    echo "✅ Akun admin berhasil dibuat: <b>$username / $plainPassword</b><br>";
}

echo "<br><a href='login.php'>👉 Kembali ke Login</a>";
?>
