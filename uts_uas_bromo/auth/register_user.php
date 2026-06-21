<!DOCTYPE html>
<html>
<head>
<title>Daftar Akun</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
form {
    width:300px; margin:100px auto;
    background:white; padding:20px;
    border-radius:8px;
}
input,button { width:100%; padding:10px; margin:8px 0; }
button { background:#0084d1; color:white; border:none; }
</style>
</head>
<body>

<form action="proses_register.php" method="POST">
<h3>Daftar Akun</h3>
<input type="text" name="nama" placeholder="Nama Lengkap" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Daftar</button>
<p>Sudah punya akun? <a href="login_user.php">Login</a></p>
</form>

</body>
</html>
