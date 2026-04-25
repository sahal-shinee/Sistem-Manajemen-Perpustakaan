<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Login Perpustakaan</title>

<!-- CSS -->
<link rel="stylesheet" type="text/css" href="css/login.css">
</head>
<body>

<!-- Overlay Loading -->
<div class="page-loader" id="pageLoader">
    <div class="spinner"></div>
</div>

<div class="login-box">

    <?php if(isset($_GET['pesan'])): ?>
        <div class="msg">
            <?php
                if($_GET['pesan']=='gagal') echo "❌ Username atau password salah.";
                elseif($_GET['pesan']=='logout') echo "✔ Anda telah logout.";
                elseif($_GET['pesan']=='belum_login') echo "⚠ Silakan login terlebih dahulu.";
            ?>
        </div>
    <?php endif; ?>

    <div class="logo-box">
        <img src="image/logosmk.png" alt="Logo SMK">
    </div>

    <h2>Selamat Datang</h2>
    <p class="sub">Perpustakaan SMK Negeri 1 Cimahi</p>

    <form id="loginForm" action="login.php" method="post" autocomplete="off">

        <label for="pengguna">Username</label>
        <select name="pengguna" id="pengguna" required>
            <option value="">-- Pilih Username --</option>

            <?php
                $petugas = mysqli_query($sambung, "SELECT username FROM tb_petugas");
                while($p = mysqli_fetch_assoc($petugas)){
                    echo '<option value="'.htmlspecialchars($p['username']).'">'.$p['username'].'</option>';
                }
            ?>
        </select>

        <label for="password">Password</label>
        <div class="pw-wrap">
            <input id="password" name="katakunci" type="password" 
                   placeholder="Masukkan Password" required>
            <button type="button" class="pw-toggle" id="pwToggle">
                <img src="image/eye.svg" id="eyeIcon">
            </button>
        </div>

        <button type="submit" class="submit" id="loginBtn">Masuk</button>

    </form>
</div>

<script>
// Toggle password
const pw = document.getElementById("password");
const toggle = document.getElementById("pwToggle");
const eyeIcon = document.getElementById("eyeIcon");

toggle.addEventListener("click", () => {
    if (pw.type === "password") {
        pw.type = "text";
        eyeIcon.src = "image/eye-off.svg";
    } else {
        pw.type = "password";
        eyeIcon.src = "image/eye.svg";
    }
});

// Loading animasi
const loginForm = document.getElementById("loginForm");
const loader = document.getElementById("pageLoader");

loginForm.addEventListener("submit", () => {
    loader.classList.add("show");
});
</script>

</body>
</html>
