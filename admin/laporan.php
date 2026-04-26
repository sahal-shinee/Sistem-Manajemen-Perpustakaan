<?php
include '../koneksi.php';
$page_title = 'Laporan';
$breadcrumb = 'Laporan';

$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');
$jenis = $_GET['jenis'] ?? 'peminjaman';

$bulan_nama = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

// Data laporan
if ($jenis === 'peminjaman') {
    $data = mysqli_query($sambung, "
        SELECT p.*, a.nama_anggota, a.nis, a.kelas, b.judul_buku,
               DATEDIFF(IF(p.tgl_kembali IS NOT NULL, p.tgl_kembali, NOW()), p.tgl_harus_kembali) AS hari_terlambat
        FROM tb_peminjaman p
        JOIN tb_anggota a ON p.id_anggota = a.id_anggota
        JOIN tb_buku b    ON p.id_buku    = b.id_buku
        WHERE MONTH(p.tgl_pinjam) = '$bulan' AND YEAR(p.tgl_pinjam) = '$tahun'
        ORDER BY p.tgl_pinjam DESC
    ");
} elseif ($jenis === 'denda') {
    $data = mysqli_query($sambung, "
        SELECT p.*, a.nama_anggota, a.nis, a.kelas, b.judul_buku
        FROM tb_peminjaman p
        JOIN tb_anggota a ON p.id_anggota = a.id_anggota
        JOIN tb_buku b    ON p.id_buku    = b.id_buku
        WHERE p.denda > 0 AND MONTH(p.tgl_pinjam) = '$bulan' AND YEAR(p.tgl_pinjam) = '$tahun'
        ORDER BY p.denda DESC
    ");
} else {
    $data = mysqli_query($sambung, "
        SELECT b.*, k.nama_kategori,
               COUNT(p.id_pinjam) AS total_dipinjam
        FROM tb_buku b
        LEFT JOIN tb_kategori k ON b.id_kategori = k.id_kategori
        LEFT JOIN tb_peminjaman p ON b.id_buku = p.id_buku AND MONTH(p.tgl_pinjam)='$bulan' AND YEAR(p.tgl_pinjam)='$tahun'
        GROUP BY b.id_buku
        ORDER BY total_dipinjam DESC
    ");
}
$total = mysqli_num_rows($data);

// Summary stats
$total_pinjam_bulan = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE MONTH(tgl_pinjam)='$bulan' AND YEAR(tgl_pinjam)='$tahun'"))['c'] ?? 0;
$total_kembali_bulan = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE tgl_kembali IS NOT NULL AND MONTH(tgl_kembali)='$bulan' AND YEAR(tgl_kembali)='$tahun'"))['c'] ?? 0;
$total_denda_bulan = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT SUM(denda) AS s FROM tb_peminjaman WHERE denda > 0 AND MONTH(tgl_pinjam)='$bulan' AND YEAR(tgl_pinjam)='$tahun'"))['s'] ?? 0;

include 'includes/header.php';
?>

<div class="page-header">
  <div><h2>Laporan</h2><p>Laporan aktivitas perpustakaan <?= $bulan_nama[(int)$bulan] . ' ' . $tahun ?></p></div>
  <div class="page-header-actions">
    <button class="btn btn-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak Laporan</button>
  </div>
</div>

<!-- Filter -->
<div style="background:var(--white);border-radius:var(--radius-lg);padding:16px 20px;box-shadow:var(--shadow-sm);margin-bottom:24px">
  <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <div class="form-group" style="margin:0">
      <label class="form-label">Jenis Laporan</label>
      <select name="jenis" class="form-control" style="width:180px">
        <option value="peminjaman" <?= $jenis==='peminjaman'?'selected':'' ?>>Peminjaman</option>
        <option value="denda" <?= $jenis==='denda'?'selected':'' ?>>Denda</option>
        <option value="buku" <?= $jenis==='buku'?'selected':'' ?>>Buku (Populer)</option>
      </select>
    </div>
    <div class="form-group" style="margin:0">
      <label class="form-label">Bulan</label>
      <select name="bulan" class="form-control" style="width:140px">
        <?php for ($i=1; $i<=12; $i++): ?>
        <option value="<?= str_pad($i,2,'0',STR_PAD_LEFT) ?>" <?= (int)$bulan===$i?'selected':'' ?>><?= $bulan_nama[$i] ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="form-group" style="margin:0">
      <label class="form-label">Tahun</label>
      <select name="tahun" class="form-control" style="width:100px">
        <?php for ($y=date('Y'); $y>=2020; $y--): ?>
        <option value="<?= $y ?>" <?= $tahun==$y?'selected':'' ?>><?= $y ?></option>
        <?php endfor; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-gold"><i class="fa-solid fa-filter"></i> Tampilkan</button>
  </form>
</div>

<!-- Summary -->
<div class="stat-grid" style="margin-bottom:24px">
  <div class="stat-card gold">
    <div class="stat-icon gold"><i class="fa-solid fa-arrow-right-from-bracket" style="color:var(--gold)"></i></div>
    <div class="stat-value"><?= $total_pinjam_bulan ?></div>
    <div class="stat-label">Total Peminjaman</div>
  </div>
  <div class="stat-card success">
    <div class="stat-icon success"><i class="fa-solid fa-arrow-right-to-bracket" style="color:var(--success)"></i></div>
    <div class="stat-value"><?= $total_kembali_bulan ?></div>
    <div class="stat-label">Total Pengembalian</div>
  </div>
  <div class="stat-card danger">
    <div class="stat-icon danger"><i class="fa-solid fa-money-bill-wave" style="color:var(--danger)"></i></div>
    <div class="stat-value" style="font-size:1.3rem">Rp <?= number_format($total_denda_bulan, 0, ',', '.') ?></div>
    <div class="stat-label">Total Denda Terkumpul</div>
  </div>
</div>

<!-- Print Header (hidden normally) -->
<div id="printHeader" style="display:none;text-align:center;margin-bottom:24px;padding-bottom:16px;border-bottom:2px solid #000">
  <h2 style="font-size:1.4rem;margin-bottom:4px">Perpustakaan SMKN 1 Cimahi</h2>
  <h3 style="font-size:1.1rem;margin-bottom:4px">Laporan <?= ucfirst($jenis) ?> — <?= $bulan_nama[(int)$bulan] . ' ' . $tahun ?></h3>
  <p style="font-size:.85rem;color:#666">Dicetak: <?= date('d F Y H:i') ?> oleh <?= nama_petugas() ?></p>
</div>

<!-- Table -->
<div class="table-container" id="tabelLaporan">
  <div class="table-header">
    <span class="table-title">
      <?= $jenis==='peminjaman' ? '📋 Laporan Peminjaman' : ($jenis==='denda' ? '💰 Laporan Denda' : '📚 Laporan Buku Populer') ?>
      — <?= $bulan_nama[(int)$bulan] . ' ' . $tahun ?>
    </span>
    <span style="font-size:.8rem;color:var(--text-3)"><?= $total ?> data</span>
  </div>

  <?php if ($total > 0): ?>
  <div style="overflow-x:auto">
    <?php if ($jenis === 'peminjaman'): ?>
    <table>
      <thead><tr><th>No</th><th>ID Pinjam</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Harus Kembali</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th></tr></thead>
      <tbody>
        <?php $no=1; while ($r = mysqli_fetch_assoc($data)):
          $tl = !$r['tgl_kembali'] && $r['hari_terlambat'] > 0;
          $kembali = !empty($r['tgl_kembali']);
          $st = $kembali ? 'Kembali' : ($tl ? 'Terlambat' : 'Aktif');
          $bd = $kembali ? 'success' : ($tl ? 'danger' : 'info');
        ?>
        <tr>
          <td style="font-size:.8rem;color:var(--text-3)"><?= $no++ ?></td>
          <td style="font-family:monospace;font-size:.78rem"><?= htmlspecialchars($r['id_pinjam']) ?></td>
          <td><div style="font-weight:600"><?= htmlspecialchars($r['nama_anggota']) ?></div><div style="font-size:.72rem;color:var(--text-3)"><?= $r['nis'] ?></div></td>
          <td style="font-size:.85rem;max-width:160px"><div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($r['judul_buku']) ?></div></td>
          <td style="font-size:.82rem"><?= date('d M Y', strtotime($r['tgl_pinjam'])) ?></td>
          <td style="font-size:.82rem"><?= date('d M Y', strtotime($r['tgl_harus_kembali'])) ?></td>
          <td style="font-size:.82rem"><?= $kembali ? date('d M Y', strtotime($r['tgl_kembali'])) : '—' ?></td>
          <td><span class="badge badge-<?= $bd ?>"><?= $st ?></span></td>
          <td style="font-weight:600;color:<?= $r['denda']>0?'var(--danger)':'var(--text-3)' ?>"><?= $r['denda']>0?'Rp '.number_format($r['denda'],0,',','.'):'—' ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <?php elseif ($jenis === 'denda'): ?>
    <table>
      <thead><tr><th>No</th><th>Anggota</th><th>Buku</th><th>Denda</th><th>Status Bayar</th></tr></thead>
      <tbody>
        <?php $no=1; while ($r = mysqli_fetch_assoc($data)): ?>
        <tr>
          <td style="font-size:.8rem;color:var(--text-3)"><?= $no++ ?></td>
          <td><div style="font-weight:600"><?= htmlspecialchars($r['nama_anggota']) ?></div><div style="font-size:.72rem;color:var(--text-3)"><?= $r['nis'] ?></div></td>
          <td style="font-size:.85rem"><?= htmlspecialchars($r['judul_buku']) ?></td>
          <td style="font-weight:700;color:var(--danger)">Rp <?= number_format($r['denda'],0,',','.') ?></td>
          <td><?php $bayar = !empty($r['denda_dibayar'])&&$r['denda_dibayar']==1; ?><span class="badge badge-<?= $bayar?'success':'warning' ?>"><?= $bayar?'Lunas':'Belum Bayar' ?></span></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <?php else: ?>
    <table>
      <thead><tr><th>No</th><th>Judul Buku</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Total Dipinjam</th></tr></thead>
      <tbody>
        <?php $no=1; while ($r = mysqli_fetch_assoc($data)): ?>
        <tr>
          <td style="font-size:.8rem;color:var(--text-3)"><?= $no++ ?></td>
          <td style="font-weight:600"><?= htmlspecialchars($r['judul_buku']) ?></td>
          <td style="font-size:.85rem;color:var(--text-2)"><?= htmlspecialchars($r['penulis']) ?></td>
          <td><span class="badge badge-navy"><?= htmlspecialchars($r['nama_kategori']??'-') ?></span></td>
          <td><span class="badge badge-<?= $r['stok']>5?'success':($r['stok']>0?'warning':'danger') ?>"><?= $r['stok'] ?></span></td>
          <td style="font-weight:700;color:<?= $r['total_dipinjam']>0?'var(--navy)':'var(--text-3)' ?>"><?= $r['total_dipinjam'] ?>x</td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
  <div class="table-footer"><span>Total <strong><?= $total ?></strong> data ditemukan</span></div>
  <?php else: ?>
  <div class="empty-state"><div class="empty-icon">📊</div><div class="empty-title">Tidak ada data untuk periode ini</div><div class="empty-desc">Coba pilih bulan/tahun yang berbeda.</div></div>
  <?php endif; ?>
</div>

<style>
@media print {
  .sidebar, .topbar, .page-header, form, .page-header-actions { display: none !important; }
  .main-content { margin-left: 0 !important; }
  #printHeader { display: block !important; }
  .stat-grid { grid-template-columns: repeat(3,1fr); }
  .stat-card::before { display: none; }
}
</style>

<?php include 'includes/footer.php'; ?>
