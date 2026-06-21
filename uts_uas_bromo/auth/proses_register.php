<?php
include "../koneksi/koneksi.php";

$email    = $_POST['email'];
$password = md5($_POST['password']);

// CEK EMAIL SUDAH ADA
$cek = mysqli_query($koneksi, 
    "SELECT * FROM user WHERE email='$email'"
);

if (!$cek) {
    die(mysqli_error($koneksi));
}

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Email sudah terdaftar');
        window.location='register_user.php';
    </script>";
} else {
    mysqli_query($koneksi,
        "INSERT INTO user (email, password) 
         VALUES ('$email', '$password')"
    );

    echo "<script>
        alert('Registrasi berhasil, silakan login');
        window.location='login_user.php';
    </script>";
}
