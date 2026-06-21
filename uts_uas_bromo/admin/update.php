<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../koneksi/koneksi.php";

$id      = $_POST['id'];
$nama    = $_POST['nama'];
$email   = $_POST['email'];
$tanggal = $_POST['tanggal'];
$paket   = $_POST['paket'];
$status  = $_POST['status']; // STATUS BARU

// CEK JIKA FILE DIGANTI
if ($_FILES['file']['name'] != "") {

    $file = $_FILES['file']['name'];
    $tmp  = $_FILES['file']['tmp_name'];

    // Ambil file lama
    $q = mysqli_query($koneksi, "SELECT file_identitas FROM pendaftaran WHERE id='$id'");
    $d = mysqli_fetch_assoc($q);

    // Hapus file lama jika ada
    if ($d['file_identitas'] != "" && file_exists("../upload/".$d['file_identitas'])) {
        unlink("../upload/".$d['file_identitas']);
    }

    // Upload file baru
    move_uploaded_file($tmp, "../upload/".$file);

    // Update dengan file
    mysqli_query($koneksi, "UPDATE pendaftaran SET
        nama='$nama',
        email='$email',
        tanggal='$tanggal',
        paket='$paket',
        status='$status',
        file_identitas='$file'
        WHERE id='$id'");

} else {

    // Update tanpa ganti file
    mysqli_query($koneksi, "UPDATE pendaftaran SET
        nama='$nama',
        email='$email',
        tanggal='$tanggal',
        paket='$paket',
        status='$status'
        WHERE id='$id'");
}

header("Location: data_pendaftaran.php");
exit;
