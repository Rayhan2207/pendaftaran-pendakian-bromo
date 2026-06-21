<?php
session_start();
include "../koneksi/koneksi.php";

$nama    = $_POST['nama'];
$email   = $_POST['email'];
$tanggal = $_POST['tanggal'];
$paket   = $_POST['paket'];

$dokumen = "";
if (isset($_POST['dokumen'])) {
    $dokumen = implode(", ", $_POST['dokumen']);
}

// UPLOAD FILE
$file = $_FILES['file']['name'];
$tmp  = $_FILES['file']['tmp_name'];
move_uploaded_file($tmp, "../upload/" . $file);

// SIMPAN KE DATABASE
$query = mysqli_query($koneksi,
    "INSERT INTO pendaftaran 
    (nama, email, tanggal, paket, dokumen, file_identitas)
    VALUES 
    ('$nama', '$email', '$tanggal', '$paket', '$dokumen', '$file')"
);

if ($query) {
    echo "<script>
        alert('Pendaftaran berhasil');
        window.location='../index.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menyimpan data');
        window.location='../index.php';
    </script>";
}
