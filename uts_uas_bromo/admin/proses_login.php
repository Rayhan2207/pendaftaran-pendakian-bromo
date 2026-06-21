<?php
session_start();
include "../koneksi/koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi,
"SELECT * FROM admin WHERE username='$username' AND password='$password'");

if (mysqli_num_rows($query) > 0) {
    $_SESSION['admin'] = $username;
    header("Location: data_pendaftaran.php");
    exit;
} else {
    echo "<script>
    alert('Login gagal');
    window.location='login.php';
    </script>";
}
