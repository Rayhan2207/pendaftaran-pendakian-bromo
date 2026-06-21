<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../koneksi/koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM pendaftaran ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pendaftaran Pendaki</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        table {
            border-collapse: collapse;
            width: 95%;
            margin: 20px auto;
            background: white;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #005f99;
            color: white;
        }
        a {
            text-decoration: none;
            font-weight: bold;
        }
        .btn-hapus {
            color: red;
        }
        .top-bar {
            width: 95%;
            margin: 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logout {
            background: #d9534f;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
        }
        .status-belum { color: orange; font-weight: bold; }
        .status-sedang { color: blue; font-weight: bold; }
        .status-selesai { color: green; font-weight: bold; }
    </style>
</head>
<body>

<div class="top-bar">
    <h2>Data Pendaftaran Pendakian Gunung Bromo</h2>
    <a href="logout.php" class="logout"
       onclick="return confirm('Yakin ingin logout?')">
       Logout
    </a>
</div>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Tanggal</th>
        <th>Paket</th>
        <th>Dokumen</th>
        <th>Status Pendakian</th>
        <th>File Identitas</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td><?= $row['paket'] ?></td>
        <td><?= $row['dokumen'] ?></td>

        <td class="<?=
            $row['status'] == 'Belum Mendaki' ? 'status-belum' :
            ($row['status'] == 'Sedang Mendaki' ? 'status-sedang' : 'status-selesai')
        ?>">
            <?= $row['status'] ?>
        </td>

        <td>
            <a href="../upload/<?= $row['file_identitas'] ?>" target="_blank">
                Lihat File
            </a>
        </td>

        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="hapus.php?id=<?= $row['id'] ?>"
               class="btn-hapus"
               onclick="return confirm('Yakin ingin menghapus data ini?')">
               Hapus
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
