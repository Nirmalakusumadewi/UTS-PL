<!DOCTYPE html>
<html>
<head>
    <title>Register - GIS Lansia</title>
</head>
<body>

<h2>Register Akun</h2>

<form method="POST" action="/register">
    @csrf

    <label>Nama</label>
    <input type="text" name="name">

    <br><br>

    <label>Email</label>
    <input type="email" name="email">

    <br><br>

    <label>Password</label>
    <input type="password" name="password">

    <br><br>

    <button type="submit">DAFTAR</button>
</form>

<p>
    Sudah punya akun?
    <a href="/login">Login</a>
</p>

</body>
</html>