<?php
session_start();
include "../koneksi/koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

$data = mysqli_query($koneksi,
"SELECT * FROM users WHERE email='$email'");

$user = mysqli_fetch_assoc($data);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user['id'];
    $_SESSION['nama_user'] = $user['nama'];
    header("Location: ../index.php");
} else {
    echo "<script>
        alert('Email atau Password salah!');
        window.location='login_user.php';
    </script>";
}
