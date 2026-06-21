<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../koneksi/koneksi.php";
$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE id='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pendaftaran</title>
</head>
<body>

<h2>Edit Data Pendaftaran</h2>

<form action="update.php" method="post" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $d['id'] ?>">

<label>Nama</label><br>
<input type="text" name="nama" value="<?= $d['nama'] ?>" required><br><br>

<label>Email</label><br>
<input type="email" name="email" value="<?= $d['email'] ?>" required><br><br>

<label>Tanggal Pendakian</label><br>
<input type="date" name="tanggal" value="<?= $d['tanggal'] ?>" required><br><br>

<label>Paket</label><br>
<select name="paket" required>
    <option <?= ($d['paket']=="Paket Reguler")?'selected':'' ?>>Paket Reguler</option>
    <option <?= ($d['paket']=="Paket Sunrise")?'selected':'' ?>>Paket Sunrise</option>
    <option <?= ($d['paket']=="Paket Jeep Tour")?'selected':'' ?>>Paket Jeep Tour</option>
</select><br><br>

<label>Status Pendakian</label><br>
<select name="status" required>
    <option value="Belum Mendaki" <?= ($d['status']=="Belum Mendaki")?'selected':'' ?>>
        Belum Mendaki
    </option>
    <option value="Sedang Mendaki" <?= ($d['status']=="Sedang Mendaki")?'selected':'' ?>>
        Sedang Mendaki
    </option>
    <option value="Selesai Mendaki" <?= ($d['status']=="Selesai Mendaki")?'selected':'' ?>>
        Selesai Mendaki
    </option>
</select><br><br>

<p>File lama: <b><?= $d['file_identitas'] ?></b></p>
<input type="file" name="file"><br><br>

<button type="submit">Update</button>

</form>

</body>
</html>
