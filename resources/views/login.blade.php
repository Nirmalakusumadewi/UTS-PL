<!DOCTYPE html>
<html>
<head>
    <title>Login - GIS Lansia</title>

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 380px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .title {
            text-align: center;
            margin-bottom: 15px;
        }

        .title h2 {
            margin: 0;
            color: #1e3a8a;
        }

        .title p {
            font-size: 13px;
            color: gray;
        }

        label {
            font-size: 13px;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #1e3a8a;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #2563eb;
        }

        .switch {
            text-align: center;
            margin-top: 10px;
            font-size: 13px;
        }

        .switch a {
            color: #1e3a8a;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .hidden {
            display: none;
        }

    </style>
</head>

<body>

<div class="card">

    <div class="title">
        <h2>GIS Lansia</h2>
        <p id="subtitle">Silakan login untuk melanjutkan</p>
    </div>

    {{-- ================= LOGIN ================= --}}
    <form method="POST" action="/login" id="loginForm">
        @csrf

        <label>Email</label>
        <input type="email" name="email" placeholder="admin@gmail.com">

        <label>Password</label>
        <input type="password" name="password" placeholder="••••••">

        <button type="submit">LOGIN</button>
    </form>

    {{-- ================= REGISTER ================= --}}
    <form method="POST" action="/register" id="registerForm" class="hidden">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" placeholder="Nama lengkap">

        <label>Email</label>
        <input type="email" name="email" placeholder="email@gmail.com">

        <label>Password</label>
        <input type="password" name="password" placeholder="••••••">

        <button type="submit">REGISTER</button>
    </form>

    <div class="switch">
        <span id="textLogin">Belum punya akun?</span>
        <a onclick="toggleForm()">Register</a>
    </div>

    <div style="text-align:center; margin-top:10px; font-size:12px; color:gray;">
        Sistem Informasi GIS Lansia
    </div>

</div>

<script>
    function toggleForm() {
        let login = document.getElementById('loginForm');
        let register = document.getElementById('registerForm');
        let subtitle = document.getElementById('subtitle');
        let textLogin = document.getElementById('textLogin');

        if (login.style.display !== "none") {
            login.style.display = "none";
            register.style.display = "block";
            subtitle.innerText = "Silakan daftar akun baru";
            textLogin.innerText = "Sudah punya akun?";
        } else {
            login.style.display = "block";
            register.style.display = "none";
            subtitle.innerText = "Silakan login untuk melanjutkan";
            textLogin.innerText = "Belum punya akun?";
        }
    }
</script>

</body>
</html>