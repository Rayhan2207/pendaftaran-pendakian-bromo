<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        form {
            width: 300px;
            margin: 120px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            background: #005f99;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<form action="proses_login.php" method="POST">
    <h3 style="text-align:center;">Login Admin</h3>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>

</body>
</html>
