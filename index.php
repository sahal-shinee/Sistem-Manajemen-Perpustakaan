<?php
include "koneksi.php";
$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login — Perpustakaan SMKN 1 Cimahi</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/main.css">
  <link rel="stylesheet" href="css/login.css">
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
  <div class="loader-logo">📚 PERPUSTAKAAN</div>
  <div class="loader-bar"></div>
</div>

<div class="login-page">
  <!-- LEFT PANEL -->
  <div class="login-left">
    <div class="login-logo">
      <div class="login-logo-icon">📚</div>
      <div class="login-logo-text">
        <div class="name">PERPUSTAKAAN</div>
        <div class="sub">SMKN 1 Cimahi</div>
      </div>
    </div>

    <div class="login-hero">
      <h1>Sistem Manajemen<br><span>Perpustakaan</span><br>Digital</h1>
      <p>Platform pengelolaan perpustakaan modern yang efisien untuk mendukung kegiatan akademik sekolah.</p>
    </div>

    <div class="login-features">
      <div class="login-feature-item">
        <div class="dot"></div>
        Manajemen koleksi buku terintegrasi
      </div>
      <div class="login-feature-item">
        <div class="dot"></div>
        Sistem peminjaman & pengembalian otomatis
      </div>
      <div class="login-feature-item">
        <div class="dot"></div>
        Laporan & statistik real-time
      </div>
      <div class="login-feature-item">
        <div class="dot"></div>
        Manajemen anggota & denda
      </div>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="login-right">
    <div class="login-form-wrap">
      <div class="heading">
        <h2>Selamat Datang 👋</h2>
        <p>Masuk ke sistem untuk mengelola perpustakaan</p>
      </div>

      <?php if ($pesan): ?>
      <?php
        $alerts = [
          'gagal'       => ['type' => 'error',   'icon' => 'fa-circle-xmark',   'msg' => 'Username atau password salah. Silakan coba lagi.'],
          'logout'      => ['type' => 'success',  'icon' => 'fa-circle-check',   'msg' => 'Anda telah berhasil logout. Sampai jumpa!'],
          'belum_login' => ['type' => 'warning',  'icon' => 'fa-triangle-exclamation', 'msg' => 'Sesi Anda habis. Silakan login kembali.'],
        ];
        $alert = $alerts[$pesan] ?? null;
        if ($alert):
      ?>
      <div class="alert alert-<?= $alert['type'] ?>" data-auto-dismiss="5000">
        <i class="fa-solid <?= $alert['icon'] ?>"></i>
        <?= $alert['msg'] ?>
      </div>
      <?php endif; endif; ?>

      <form id="loginForm" action="login.php" method="post" autocomplete="off">
        <div class="form-group">
          <label class="form-label" for="pengguna">Username</label>
          <div class="input-icon-wrap">
            <span class="field-icon"><i class="fa-solid fa-user"></i></span>
            <select name="pengguna" id="pengguna" class="form-control" required>
              <option value="">— Pilih Username —</option>
              <?php
                $petugas = mysqli_query($sambung, "SELECT username FROM tb_petugas ORDER BY username");
                while ($p = mysqli_fetch_assoc($petugas)) {
                  $u = htmlspecialchars($p['username']);
                  echo "<option value=\"$u\">$u</option>";
                }
              ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <div class="input-icon-wrap">
            <span class="field-icon"><i class="fa-solid fa-lock"></i></span>
            <input id="password" name="katakunci" type="password"
              class="form-control" placeholder="Masukkan password" required>
            <button type="button" class="pw-toggle-btn" id="pwToggle"
              onclick="togglePassword('password', this)" title="Tampilkan/sembunyikan password">
              👁️
            </button>
          </div>
        </div>

        <div style="margin-top: 8px; margin-bottom: 28px; display: flex; align-items: center; justify-content: space-between; font-size: 0.82rem; color: var(--text-3);">
          <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
            <input type="checkbox" name="ingat" style="accent-color:var(--navy);">
            Ingat saya
          </label>
          <span style="color:var(--text-3);">Butuh bantuan?</span>
        </div>

        <button type="submit" class="login-btn" id="loginBtn">
          <span class="btn-text"><i class="fa-solid fa-right-to-bracket"></i> &nbsp;Masuk ke Sistem</span>
          <span class="spinner"><div class="btn-spinner"></div></span>
        </button>
      </form>

      <div class="login-footer">
        &copy; <?= date('Y') ?> Perpustakaan SMKN 1 Cimahi &mdash; All rights reserved
      </div>
    </div>
  </div>
</div>

<script src="js/main.js"></script>
<script>
  document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.classList.add('loading');
    btn.disabled = true;
  });
</script>
</body>
</html>
