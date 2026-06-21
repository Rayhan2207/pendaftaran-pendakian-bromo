<?php
include "../koneksi/koneksi.php";

$id = $_GET['id'];

// Ambil nama file
$q = mysqli_query($koneksi, "SELECT file_identitas FROM pendaftaran WHERE id='$id'");
$d = mysqli_fetch_assoc($q);

// Hapus file
if ($d['file_identitas'] != "") {
    unlink("../upload/".$d['file_identitas']);
}

// Hapus data
mysqli_query($koneksi, "DELETE FROM pendaftaran WHERE id='$id'");

header("Location: data_pendaftaran.php");
