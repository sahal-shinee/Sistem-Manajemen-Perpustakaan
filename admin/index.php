<?php
include '../koneksi.php';
$page_title = 'Dashboard';

// Stats queries
$total_buku      = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_buku"))['c'] ?? 0;
$total_anggota   = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_anggota"))['c'] ?? 0;
$total_pinjam    = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE tgl_kembali IS NULL"))['c'] ?? 0;
$total_terlambat = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE tgl_kembali IS NULL AND DATEDIFF(NOW(), tgl_harus_kembali) > 0"))['c'] ?? 0;
$total_kembali_hari = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE DATE(tgl_kembali) = CURDATE()"))['c'] ?? 0;
$total_pinjam_hari  = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE DATE(tgl_pinjam) = CURDATE()"))['c'] ?? 0;

// Recent borrowings
$recent_pinjam = mysqli_query($sambung, "
  SELECT p.id_pinjam, p.tgl_pinjam, p.tgl_harus_kembali, p.tgl_kembali,
         a.nama_anggota, a.nis,
         b.judul_buku
  FROM tb_peminjaman p
  JOIN tb_anggota a ON p.id_anggota = a.id_anggota
  JOIN tb_buku b    ON p.id_buku    = b.id_buku
  ORDER BY p.tgl_pinjam DESC
  LIMIT 8
");

// Popular books
$popular_books = mysqli_query($sambung, "
  SELECT b.judul_buku, b.penulis, COUNT(p.id_buku) AS total
  FROM tb_peminjaman p
  JOIN tb_buku b ON p.id_buku = b.id_buku
  GROUP BY p.id_buku
  ORDER BY total DESC
  LIMIT 5
");

include 'includes/header.php';
?>

<!-- PAGE HEADER -->
<div class="page-header">
  <div>
    <h2>Dashboard</h2>
    <p>Selamat datang kembali, <strong><?= nama_petugas() ?></strong>. Berikut ringkasan sistem hari ini.</p>
  </div>
  <div class="page-header-actions">
    <a href="peminjaman.php" class="btn btn-gold">
      <i class="fa-solid fa-plus"></i> Tambah Peminjaman
    </a>
    <a href="laporan.php" class="btn btn-primary">
      <i class="fa-solid fa-chart-bar"></i> Lihat Laporan
    </a>
  </div>
</div>

<!-- STAT CARDS -->
<div class="stat-grid">
  <div class="stat-card navy">
    <div class="stat-icon navy"><i class="fa-solid fa-book" style="color:var(--navy)"></i></div>
    <div class="stat-value" data-count-animate="<?= $total_buku ?>"><?= number_format($total_buku) ?></div>
    <div class="stat-label">Total Koleksi Buku</div>
    <div class="stat-change up"><i class="fa-solid fa-arrow-up"></i> Aktif</div>
  </div>
  <div class="stat-card gold">
    <div class="stat-icon gold"><i class="fa-solid fa-users" style="color:var(--gold)"></i></div>
    <div class="stat-value" data-count-animate="<?= $total_anggota ?>"><?= number_format($total_anggota) ?></div>
    <div class="stat-label">Total Anggota</div>
    <div class="stat-change up"><i class="fa-solid fa-arrow-up"></i> Terdaftar</div>
  </div>
  <div class="stat-card success">
    <div class="stat-icon success"><i class="fa-solid fa-arrow-right-from-bracket" style="color:var(--success)"></i></div>
    <div class="stat-value" data-count-animate="<?= $total_pinjam ?>"><?= number_format($total_pinjam) ?></div>
    <div class="stat-label">Sedang Dipinjam</div>
    <div class="stat-change up"><i class="fa-solid fa-clock"></i> Aktif</div>
  </div>
  <div class="stat-card danger">
    <div class="stat-icon danger"><i class="fa-solid fa-triangle-exclamation" style="color:var(--danger)"></i></div>
    <div class="stat-value" data-count-animate="<?= $total_terlambat ?>"><?= number_format($total_terlambat) ?></div>
    <div class="stat-label">Terlambat Kembali</div>
    <div class="stat-change down"><i class="fa-solid fa-arrow-down"></i> Perlu perhatian</div>
  </div>
</div>

<!-- CHARTS AREA -->
<div class="charts-grid" style="margin-top:24px">
  <!-- Recent Transactions -->
  <div class="chart-card">
    <div class="chart-header">
      <span class="chart-title">📋 Peminjaman Terkini</span>
      <a href="peminjaman.php" class="btn btn-sm btn-outline">Lihat Semua</a>
    </div>
    <div style="overflow-x:auto">
      <?php if (mysqli_num_rows($recent_pinjam) > 0): ?>
      <table style="width:100%;border-collapse:collapse">
        <thead>
          <tr style="background:var(--navy)">
            <th style="padding:11px 16px;font-size:0.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-3);text-align:left">Anggota</th>
            <th style="padding:11px 16px;font-size:0.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-3);text-align:left">Buku</th>
            <th style="padding:11px 16px;font-size:0.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-3);text-align:left">Tgl Pinjam</th>
            <th style="padding:11px 16px;font-size:0.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-3);text-align:left">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($recent_pinjam)):
            $terlambat = !$row['tgl_kembali'] && strtotime($row['tgl_harus_kembali']) < time();
            $status = $row['tgl_kembali'] ? 'Dikembalikan' : ($terlambat ? 'Terlambat' : 'Dipinjam');
            $badge  = $row['tgl_kembali'] ? 'success' : ($terlambat ? 'danger' : 'info');
          ?>
          <tr style="border-bottom:1px solid var(--cream-2)">
            <td style="padding:12px 16px;font-size:.82rem">
              <div style="font-weight:600;color:var(--navy)"><?= htmlspecialchars($row['nama_anggota']) ?></div>
              <div style="font-size:.72rem;color:var(--text-3)"><?= htmlspecialchars($row['nis']) ?></div>
            </td>
            <td style="padding:12px 16px;font-size:.82rem;color:var(--text);max-width:180px">
              <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($row['judul_buku']) ?></div>
            </td>
            <td style="padding:12px 16px;font-size:.78rem;color:var(--text-2)"><?= date('d M Y', strtotime($row['tgl_pinjam'])) ?></td>
            <td style="padding:12px 16px">
              <span class="badge badge-<?= $badge ?>"><?= $status ?></span>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="empty-state">
        <div class="empty-icon">📋</div>
        <div class="empty-title">Belum ada peminjaman</div>
        <div class="empty-desc">Tambahkan peminjaman baru untuk memulai.</div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Quick Info Panel -->
  <div style="display:flex;flex-direction:column;gap:20px">
    <!-- Today Summary -->
    <div class="chart-card">
      <div class="chart-header">
        <span class="chart-title">📅 Hari Ini</span>
      </div>
      <div class="chart-body" style="padding:20px">
        <div style="display:flex;gap:16px;margin-bottom:16px">
          <div style="flex:1;background:rgba(46,204,154,.08);border-radius:var(--radius);padding:16px;text-align:center;border:1px solid rgba(46,204,154,.15)">
            <div style="font-size:1.6rem;font-weight:700;color:var(--success)"><?= $total_pinjam_hari ?></div>
            <div style="font-size:.72rem;color:var(--text-2);margin-top:4px">Dipinjam</div>
          </div>
          <div style="flex:1;background:rgba(59,130,246,.08);border-radius:var(--radius);padding:16px;text-align:center;border:1px solid rgba(59,130,246,.15)">
            <div style="font-size:1.6rem;font-weight:700;color:var(--info)"><?= $total_kembali_hari ?></div>
            <div style="font-size:.72rem;color:var(--text-2);margin-top:4px">Dikembalikan</div>
          </div>
        </div>
        <?php if ($total_terlambat > 0): ?>
        <div style="background:rgba(224,82,82,.08);border:1px solid rgba(224,82,82,.15);border-radius:var(--radius);padding:14px;display:flex;align-items:center;gap:10px">
          <i class="fa-solid fa-triangle-exclamation" style="color:var(--danger)"></i>
          <div>
            <div style="font-size:.82rem;font-weight:600;color:var(--danger)"><?= $total_terlambat ?> peminjaman terlambat</div>
            <div style="font-size:.72rem;color:var(--text-3)">Perlu segera ditangani</div>
          </div>
          <a href="denda.php" class="btn btn-sm btn-danger" style="margin-left:auto">Lihat</a>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Popular Books -->
    <div class="chart-card">
      <div class="chart-header">
        <span class="chart-title">🔥 Buku Populer</span>
      </div>
      <div class="chart-body" style="padding:16px 20px">
        <?php if ($popular_books && mysqli_num_rows($popular_books) > 0):
          $rank = 1;
          while ($bk = mysqli_fetch_assoc($popular_books)):
        ?>
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--cream-2)">
          <div style="width:26px;height:26px;background:<?= $rank===1?'linear-gradient(135deg,var(--gold),var(--gold-2))':'var(--cream-2)' ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;color:<?= $rank===1?'var(--navy)':'var(--text-2)' ?>;flex-shrink:0"><?= $rank ?></div>
          <div style="flex:1;overflow:hidden">
            <div style="font-size:.8rem;font-weight:600;color:var(--navy);overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($bk['judul_buku']) ?></div>
            <div style="font-size:.7rem;color:var(--text-3)"><?= htmlspecialchars($bk['penulis']) ?></div>
          </div>
          <span class="badge badge-navy" style="flex-shrink:0"><?= $bk['total'] ?>x</span>
        </div>
        <?php $rank++; endwhile; else: ?>
        <div class="empty-state" style="padding:30px 10px">
          <div class="empty-icon">📚</div>
          <div class="empty-title">Belum ada data</div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
