<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - Duta Semesta</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<!-- ICON (biar mata tampil) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
}

body {
    margin: 0;
    height: 100vh;
    background: url('{{ asset('assets/img/BG DUTA.png') }}') no-repeat center center/cover;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* overlay */
body::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    backdrop-filter: blur(2px);
    background: rgba(19, 144, 222, 0.4);
}

/* card */
.login-card {
    position: relative;
    width: 380px;
    padding: 30px;
    border-radius: 20px;
    background: rgba(29, 114, 166, 0.15);
    backdrop-filter: blur(30px);
    box-shadow: 0 10px 40px rgba(27, 143, 202, 0.3);
    text-align: center;
    z-index: 2;
}

/* header */
.login-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    background: linear-gradient(135deg, #4facfe, #00c6ff);
    border-radius: 20px;
    padding: 15px;
    margin-bottom: 25px;
    color: white;
}

.logo-wrapper img {
    height: 60px;
    margin-bottom: 10px;
}

.text-wrapper p {
    margin: 0;
    font-size: 14px;
}

/* ROLE SWITCH */
.role-switch {
    display: flex;
    margin-bottom: 15px;
    border-radius: 10px;
    overflow: hidden;
}

.role-switch button {
    flex: 1;
    padding: 10px;
    border: none;
    cursor: pointer;
    background: #e0e0e0;
    font-weight: 500;
}

.role-switch .active {
    background: #0d6efd;
    color: white;
}

/* input */
.input-group {
    position: relative;
    margin-bottom: 15px;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    outline: none;
}

/* icon */
.eye {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
}

/* button */
.btn-login {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #4facfe, #14add7);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.btn-login:hover {
    transform: scale(1.05);
}

/* link */
.link {
    font-size: 14px;
    color: white;
    margin-top: 10px;
    display: block;
}

/* error */
.error {
    background: #ff4d4d;
    color: white;
    padding: 8px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 13px;
}
</style>
</head>

<body>

<div class="login-card">

    <!-- HEADER -->
    <div class="login-header">
        <div class="logo-wrapper">
            <img src="{{ asset('assets/img/LOGO DUTA .png') }}">
        </div>
        <div class="text-wrapper">
            <p>Belajar Lebih Mudah,<br>Masa Depan Lebih Cerah ✨</p>
        </div>
    </div>

    <!-- FORM -->
    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <!-- ROLE -->
        <div class="role-switch">
            <button type="button" id="adminBtn" class="active" onclick="setRole('admin')">Admin</button>
            <button type="button" id="pengajarBtn" onclick="setRole('pengajar')">Pengajar</button>
        </div>

        <input type="hidden" name="role" id="role" value="admin">

        <!-- ERROR -->
        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <!-- USERNAME -->
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <!-- PASSWORD -->
        <div class="input-group">
            <input type="password" id="password" name="password" placeholder="Password" required>
            <span class="eye" onclick="togglePassword()">
                <i id="eyeIcon" class="fa fa-eye"></i>
            </span>
        </div>

        <!-- REMEMBER + LUPA -->
        <div style="display:flex; justify-content:space-between; margin-bottom:15px;">
            <label style="color:white; font-size:13px;">
                <input type="checkbox" name="remember"> Ingat saya
            </label>

        </div>

        <!-- BUTTON -->
        <button type="submit" class="btn-login">MASUK</button>

    </form>

</div>

<script>
function togglePassword() {
    let input = document.getElementById("password");
    let icon = document.getElementById("eyeIcon");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

function setRole(role) {
    document.getElementById('role').value = role;

    document.getElementById('adminBtn').classList.remove('active');
    document.getElementById('pengajarBtn').classList.remove('active');

    if(role === 'admin') {
        document.getElementById('adminBtn').classList.add('active');
    } else {
        document.getElementById('pengajarBtn').classList.add('active');
    }
}
</script>

</body>
</html>