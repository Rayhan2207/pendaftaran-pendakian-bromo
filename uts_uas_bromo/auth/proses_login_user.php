<?php
session_start();
include "../koneksi/koneksi.php";

$email    = $_POST['email'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi,
    "SELECT * FROM user 
     WHERE email='$email' AND password='$password'"
);

if (!$query) {
    die(mysqli_error($koneksi));
}

if (mysqli_num_rows($query) > 0) {
    $_SESSION['user'] = $email;
    header("Location: ../index.php");
} else {
    echo "<script>
        alert('Login gagal');
        window.location='login_user.php';
    </script>";
}
