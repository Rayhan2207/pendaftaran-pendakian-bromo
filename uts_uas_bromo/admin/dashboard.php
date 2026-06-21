<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:login.php");
}
include "../koneksi/koneksi.php";
$data = mysqli_query($koneksi,"SELECT * FROM pendaftaran");
?>

<h2>Data Pendaftar Gunung Bromo</h2>
<a href="logout.php">Logout</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
 <th>No</th>
 <th>Nama</th>
 <th>Email</th>
 <th>Tanggal</th>
 <th>Paket</th>
 <th>Dokumen</th>
 <th>File</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_array($data)) { ?>
<tr>
 <td><?= $no++ ?></td>
 <td><?= $d['nama'] ?></td>
 <td><?= $d['email'] ?></td>
 <td><?= $d['tanggal'] ?></td>
 <td><?= $d['paket'] ?></td>
 <td><?= $d['dokumen'] ?></td>
 <td>
  <a href="../upload/<?= $d['file_identitas'] ?>" target="_blank">
   Lihat
  </a>
 </td>
</tr>
<?php } ?>
</table>
