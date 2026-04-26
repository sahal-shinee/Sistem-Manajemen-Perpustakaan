<?php
// Admin header/sidebar include
// Usage: include 'includes/header.php'; with $page_title set
cek_login();
$flash = get_flash();
$current_page = basename($_SERVER['PHP_SELF']);
$name = nama_petugas();
$initial = strtoupper(substr($name, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($page_title ?? 'Admin') ?> — Perpustakaan SMKN 1 Cimahi</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../css/main.css">
  <link rel="stylesheet" href="../css/admin.css">
  <?php if (isset($extra_css)) echo $extra_css; ?>
</head>
<body>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
  <div class="loader-logo">📚 PERPUSTAKAAN</div>
  <div class="loader-bar"></div>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<?php if ($flash): ?>
<div data-toast="<?= $flash['type'] ?>" data-message="<?= htmlspecialchars($flash['message']) ?>" style="display:none"></div>
<?php endif; ?>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Confirm Delete Modal -->
<div class="modal-overlay" id="confirmModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">⚠ Konfirmasi Hapus</span>
      <button class="modal-close" onclick="closeModal('confirmModal')">✕</button>
    </div>
    <div class="modal-body">
      <p id="confirmDesc" style="color:var(--text-2);font-size:0.9rem;line-height:1.6">
        Apakah Anda yakin ingin menghapus data ini?
      </p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('confirmModal')">Batal</button>
      <a id="confirmDeleteBtn" href="#" class="btn btn-danger">
        <i class="fa-solid fa-trash"></i> Hapus
      </a>
    </div>
  </div>
</div>

<div class="admin-layout">
  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon">📚</div>
      <div class="brand-text">
        <div class="name">Perpustakaan</div>
        <div class="sub">SMKN 1 Cimahi</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">
        <div class="nav-section-title">Utama</div>
        <a href="index.php" class="nav-item <?= $current_page=='index.php'?'active':'' ?>">
          <span class="nav-icon"><i class="fa-solid fa-gauge-high"></i></span>
          Dashboard
        </a>
      </div>

      <div class="nav-section">
        <div class="nav-section-title">Koleksi</div>
        <a href="buku.php" class="nav-item <?= $current_page=='buku.php'?'active':'' ?>">
          <span class="nav-icon"><i class="fa-solid fa-book"></i></span>
          Data Buku
        </a>
        <a href="kategori.php" class="nav-item <?= $current_page=='kategori.php'?'active':'' ?>">
          <span class="nav-icon"><i class="fa-solid fa-tags"></i></span>
          Kategori Buku
        </a>
      </div>

      <div class="nav-section">
        <div class="nav-section-title">Sirkulasi</div>
        <a href="peminjaman.php" class="nav-item <?= $current_page=='peminjaman.php'?'active':'' ?>">
          <span class="nav-icon"><i class="fa-solid fa-arrow-right-from-bracket"></i></span>
          Peminjaman
        </a>
        <a href="pengembalian.php" class="nav-item <?= $current_page=='pengembalian.php'?'active':'' ?>">
          <span class="nav-icon"><i class="fa-solid fa-arrow-right-to-bracket"></i></span>
          Pengembalian
        </a>
        <a href="denda.php" class="nav-item <?= $current_page=='denda.php'?'active':'' ?>">
          <span class="nav-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
          Denda
          <?php
            // Badge for active fines
            $q_denda = mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE tgl_kembali IS NULL AND DATEDIFF(NOW(), tgl_harus_kembali) > 0");
            $denda_count = mysqli_fetch_assoc($q_denda)['c'] ?? 0;
            if ($denda_count > 0): ?>
            <span class="nav-badge"><?= $denda_count ?></span>
          <?php endif; ?>
        </a>
      </div>

      <div class="nav-section">
        <div class="nav-section-title">Anggota</div>
        <a href="anggota.php" class="nav-item <?= $current_page=='anggota.php'?'active':'' ?>">
          <span class="nav-icon"><i class="fa-solid fa-users"></i></span>
          Data Anggota
        </a>
      </div>

      <div class="nav-section">
        <div class="nav-section-title">Laporan</div>
        <a href="laporan.php" class="nav-item <?= $current_page=='laporan.php'?'active':'' ?>">
          <span class="nav-icon"><i class="fa-solid fa-chart-bar"></i></span>
          Laporan
        </a>
        <a href="petugas.php" class="nav-item <?= $current_page=='petugas.php'?'active':'' ?>">
          <span class="nav-icon"><i class="fa-solid fa-user-shield"></i></span>
          Data Petugas
        </a>
      </div>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="user-avatar"><?= $initial ?></div>
        <div class="user-info">
          <div class="name"><?= $name ?></div>
          <div class="role">Petugas Perpustakaan</div>
        </div>
      </div>
      <a href="../logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    </div>
  </aside>

  <div class="main-content">
    <!-- TOPBAR -->
    <header class="topbar">
      <div class="topbar-left">
        <button class="sidebar-toggle" id="sidebarToggle">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div>
          <div class="page-title"><?= htmlspecialchars($page_title ?? 'Dashboard') ?></div>
          <div class="breadcrumb">
            <a href="index.php">Dashboard</a>
            <?php if (isset($breadcrumb)): ?>
            <span class="sep">/</span>
            <span><?= htmlspecialchars($breadcrumb) ?></span>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="topbar-right">
        <div class="topbar-date" id="liveClock"></div>
        <button class="topbar-btn" title="Notifikasi">
          <i class="fa-solid fa-bell"></i>
          <?php if ($denda_count > 0): ?>
          <span class="notif-dot"></span>
          <?php endif; ?>
        </button>
        <a href="../logout.php" class="topbar-btn" title="Logout" onclick="return confirm('Yakin ingin logout?')">
          <i class="fa-solid fa-right-from-bracket"></i>
        </a>
      </div>
    </header>

    <!-- PAGE BODY starts here -->
    <div class="page-body">
