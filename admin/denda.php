<?php
include '../koneksi.php';
$page_title = 'Denda';
$breadcrumb = 'Sirkulasi';

$DENDA_PER_HARI = 1000;

// Handle bayar denda
if (isset($_GET['bayar'])) {
    $id = mysqli_real_escape_string($sambung, $_GET['bayar']);
    if (mysqli_query($sambung, "UPDATE tb_peminjaman SET denda_dibayar = 1 WHERE id_pinjam='$id'"))
        set_flash('success', 'Denda berhasil ditandai lunas.');
    else set_flash('error', 'Gagal memproses pembayaran.');
    header('Location: denda.php'); exit;
}

$list = mysqli_query($sambung, "
  SELECT p.*, a.nama_anggota, a.nis, a.kelas, b.judul_buku,
         DATEDIFF(IF(p.tgl_kembali IS NOT NULL, p.tgl_kembali, NOW()), p.tgl_harus_kembali) AS hari_terlambat
  FROM tb_peminjaman p
  JOIN tb_anggota a ON p.id_anggota = a.id_anggota
  JOIN tb_buku b    ON p.id_buku    = b.id_buku
  WHERE (p.denda > 0 OR (p.tgl_kembali IS NULL AND DATEDIFF(NOW(), p.tgl_harus_kembali) > 0))
  ORDER BY hari_terlambat DESC
");
$total = mysqli_num_rows($list);
$total_denda_belum = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT SUM(denda) AS s FROM tb_peminjaman WHERE denda > 0 AND (denda_dibayar IS NULL OR denda_dibayar = 0)"))['s'] ?? 0;

include 'includes/header.php';
?>

<div class="page-header">
  <div><h2>Data Denda</h2><p>Kelola denda keterlambatan pengembalian buku</p></div>
</div>

<!-- Summary -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px">
  <div class="stat-card danger">
    <div class="stat-icon danger"><i class="fa-solid fa-triangle-exclamation" style="color:var(--danger)"></i></div>
    <div class="stat-value"><?= $total ?></div>
    <div class="stat-label">Total Denda Aktif</div>
  </div>
  <div class="stat-card warning">
    <div class="stat-icon warning"><i class="fa-solid fa-money-bill-wave" style="color:var(--warning)"></i></div>
    <div class="stat-value" style="font-size:1.3rem">Rp <?= number_format($total_denda_belum, 0, ',', '.') ?></div>
    <div class="stat-label">Total Tagihan Belum Lunas</div>
  </div>
  <div class="stat-card success">
    <div class="stat-icon success"><i class="fa-solid fa-circle-check" style="color:var(--success)"></i></div>
    <?php $lunas = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT SUM(denda) AS s FROM tb_peminjaman WHERE denda > 0 AND denda_dibayar = 1"))['s'] ?? 0; ?>
    <div class="stat-value" style="font-size:1.3rem">Rp <?= number_format($lunas, 0, ',', '.') ?></div>
    <div class="stat-label">Total Denda Lunas</div>
  </div>
</div>

<div class="table-container">
  <?php if ($total > 0): ?>
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Anggota</th>
          <th>Buku</th>
          <th>Harus Kembali</th>
          <th>Tgl Kembali</th>
          <th>Terlambat</th>
          <th>Denda</th>
          <th>Status Bayar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while ($r = mysqli_fetch_assoc($list)):
          $hari = max(0, (int)$r['hari_terlambat']);
          $denda_nominal = $r['denda'] > 0 ? $r['denda'] : ($hari * $DENDA_PER_HARI);
          $sudah_bayar = !empty($r['denda_dibayar']) && $r['denda_dibayar'] == 1;
          $sudah_kembali = !empty($r['tgl_kembali']);
        ?>
        <tr>
          <td style="font-size:.8rem;color:var(--text-3)"><?= $no++ ?></td>
          <td>
            <div style="font-weight:600;color:var(--navy)"><?= htmlspecialchars($r['nama_anggota']) ?></div>
            <div style="font-size:.72rem;color:var(--text-3)"><?= $r['nis'] ?> • <?= $r['kelas'] ?></div>
          </td>
          <td style="max-width:160px;font-size:.85rem">
            <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($r['judul_buku']) ?></div>
          </td>
          <td style="font-size:.82rem;color:var(--danger);font-weight:600"><?= date('d M Y', strtotime($r['tgl_harus_kembali'])) ?></td>
          <td style="font-size:.82rem;color:var(--text-2)"><?= $sudah_kembali ? date('d M Y', strtotime($r['tgl_kembali'])) : '<span style="color:var(--danger)">Belum</span>' ?></td>
          <td><span class="badge badge-danger"><?= $hari ?> hari</span></td>
          <td style="font-weight:700;color:var(--danger)">Rp <?= number_format($denda_nominal, 0, ',', '.') ?></td>
          <td>
            <?php if ($sudah_bayar): ?>
            <span class="badge badge-success">✓ Lunas</span>
            <?php elseif ($sudah_kembali): ?>
            <span class="badge badge-warning">Belum Bayar</span>
            <?php else: ?>
            <span class="badge badge-danger">Belum Kembali</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if (!$sudah_bayar && $sudah_kembali): ?>
            <button class="btn btn-sm btn-success" onclick="confirmBayar('<?= $r['id_pinjam'] ?>','<?= addslashes($r['nama_anggota']) ?>',<?= $denda_nominal ?>)">
              <i class="fa-solid fa-money-bill-wave"></i> Bayar
            </button>
            <?php elseif (!$sudah_kembali): ?>
            <a href="pengembalian.php?id=<?= urlencode($r['id_pinjam']) ?>" class="btn btn-sm btn-warning">
              <i class="fa-solid fa-arrow-right-to-bracket"></i> Kembalikan
            </a>
            <?php else: ?>
            <span style="font-size:.78rem;color:var(--success)">Selesai</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer"><span>Total <strong><?= $total ?></strong> denda aktif</span></div>
  <?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">✅</div>
    <div class="empty-title">Tidak ada denda aktif</div>
    <div class="empty-desc">Semua peminjaman tepat waktu!</div>
  </div>
  <?php endif; ?>
</div>

<!-- Confirm Bayar Modal -->
<div class="modal-overlay" id="modalBayar">
  <div class="modal">
    <div class="modal-header"><span class="modal-title">💰 Konfirmasi Pembayaran Denda</span><button class="modal-close" onclick="closeModal('modalBayar')">✕</button></div>
    <div class="modal-body">
      <p style="color:var(--text-2);margin-bottom:16px">Konfirmasi pembayaran denda untuk:</p>
      <div style="background:var(--cream);border-radius:var(--radius);padding:16px">
        <div style="font-weight:600;color:var(--navy)" id="b_nama"></div>
        <div style="font-size:1.4rem;font-weight:700;color:var(--danger);margin-top:8px">Rp <span id="b_nominal"></span></div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modalBayar')">Batal</button>
      <a id="b_link" href="#" class="btn btn-success"><i class="fa-solid fa-check"></i> Tandai Lunas</a>
    </div>
  </div>
</div>

<script>
function confirmBayar(id, nama, nominal) {
  document.getElementById('b_nama').textContent = nama;
  document.getElementById('b_nominal').textContent = parseInt(nominal).toLocaleString('id-ID');
  document.getElementById('b_link').href = 'denda.php?bayar=' + encodeURIComponent(id);
  openModal('modalBayar');
}
</script>

<?php include 'includes/footer.php'; ?>
