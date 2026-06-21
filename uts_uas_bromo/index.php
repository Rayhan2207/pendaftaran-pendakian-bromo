<?php
session_start();

// WAJIB LOGIN
if (!isset($_SESSION['user'])) {
    header("Location: auth/login_user.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi Pendakian Gunung Bromo</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

header {
    background: #0084d1;
    color: white;
    padding: 20px;
    text-align: center;
}

nav {
    background: #005f99;
    padding: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

nav a {
    color: white;
    text-decoration: none;
    font-weight: bold;
    margin: 0 10px;
}

.user {
    color: white;
    font-size: 14px;
}

main {
    padding: 20px;
}

section, article {
    background: white;
    padding: 20px;
    margin: 20px auto;
    border-radius: 10px;
    width: 80%;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

form {
    width: 360px;
    margin: auto;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

input, select {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    padding: 12px;
    background: #0084d1;
    border: none;
    color: white;
    cursor: pointer;
    border-radius: 6px;
    font-weight: bold;
}

button:hover {
    background: #006bb0;
}

.identitas-box {
    background: #f7fbff;
    border: 1px solid #d9eaff;
    border-radius: 10px;
    padding: 15px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.checkbox-item {
    display: flex;
    justify-content: space-between;
    background: #fff;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ddd;
}

footer {
    text-align: center;
    padding: 15px;
    background: #005f99;
    color: white;
}
</style>
</head>

<body>

<header>
    <h1>Pendaftaran Pendakian Gunung Bromo</h1>
    <p>Silakan lakukan registrasi untuk kegiatan pendakian</p>
</header>

<nav>
    <div>
        <a href="#home">Beranda</a>
        <a href="#info">Informasi</a>
        <a href="#registrasi">Registrasi</a>
    </div>
    <div class="user">
        Login sebagai <strong><?= $_SESSION['user']; ?></strong> |
        <a href="auth/logout_user.php">Logout</a>
    </div>
</nav>

<main>

<section id="home">
    <img src="https://www.bugbog.com/wp-content/uploads/2022/05/dc76a908affc27f2/mount-bromo.jpeg"
         width="100%" style="border-radius:10px;">
</section>

<!-- INFORMASI PENDAKIAN -->
<article id="info">
    <h2>Informasi Pendakian</h2>
    <p>
        Pendakian Gunung Bromo merupakan kegiatan wisata alam yang
        memerlukan kesiapan fisik dan mental.
    </p>

    <ul>
        <li>Wajib membawa identitas diri</li>
        <li>Usia minimal pendaki 17 tahun</li>
        <li>Dilarang membawa narkoba & senjata tajam</li>
        <li>Wajib mematuhi peraturan TNBTS</li>
        <li>Ikuti arahan petugas selama pendakian</li>
    </ul>
</article>

<!-- FORM PENDAFTARAN -->
<section id="registrasi">
<h2 style="text-align:center;">Formulir Registrasi Pendakian</h2>

<form action="proses/simpan_pendaftaran.php" method="POST" enctype="multipart/form-data">

    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="date" name="tanggal" required>

    <select name="paket" required>
        <option value="">Pilih Paket Pendakian</option>
        <option value="Paket Reguler">Paket Reguler</option>
        <option value="Paket Sunrise">Paket Sunrise</option>
        <option value="Paket Jeep Tour">Paket Jeep Tour</option>
    </select>

    <div class="identitas-box">
        <label class="checkbox-item">KTP <input type="checkbox" name="dokumen[]" value="KTP"></label>
        <label class="checkbox-item">SIM <input type="checkbox" name="dokumen[]" value="SIM"></label>
        <label class="checkbox-item">KK <input type="checkbox" name="dokumen[]" value="KK"></label>

        <label><strong>Upload Identitas</strong></label>
        <input type="file" name="file" required>
    </div>

    <button type="submit">Daftar Sekarang</button>

</form>
</section>

</main>

<footer>
    © 2025 Website Registrasi Gunung Bromo
</footer>

</body>
</html>
