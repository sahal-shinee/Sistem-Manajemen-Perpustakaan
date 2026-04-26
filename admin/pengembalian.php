<?php
include '../koneksi.php';
$page_title = 'Pengembalian';
$breadcrumb = 'Sirkulasi';

$DENDA_PER_HARI = 1000; // Rp 1.000 per hari terlambat

// Handle pengembalian
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'kembalikan') {
    $id_pinjam  = mysqli_real_escape_string($sambung, trim($_POST['id_pinjam']));
    $tgl_kembali = mysqli_real_escape_string($sambung, trim($_POST['tgl_kembali']));

    $pinjam = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT * FROM tb_peminjaman WHERE id_pinjam='$id_pinjam'"));
    if ($pinjam) {
        $hari_terlambat = max(0, (strtotime($tgl_kembali) - strtotime($pinjam['tgl_harus_kembali'])) / 86400);
        $denda = (int)$hari_terlambat * $DENDA_PER_HARI;

        mysqli_query($sambung, "UPDATE tb_peminjaman SET tgl_kembali='$tgl_kembali', denda=$denda WHERE id_pinjam='$id_pinjam'");
        mysqli_query($sambung, "UPDATE tb_buku SET stok = stok + 1 WHERE id_buku='" . mysqli_real_escape_string($sambung, $pinjam['id_buku']) . "'");

        $msg_denda = $denda > 0 ? " Denda: Rp " . number_format($denda, 0, ',', '.') : "";
        set_flash('success', "Pengembalian berhasil dicatat.$msg_denda");
    }
    header('Location: pengembalian.php'); exit;
}

// Ambil data yang perlu dikembalikan (belum kembali)
$id_pinjam_url = isset($_GET['id']) ? mysqli_real_escape_string($sambung, $_GET['id']) : '';
$search = mysqli_real_escape_string($sambung, trim($_GET['q'] ?? ''));
$where  = "p.tgl_kembali IS NULL";
if ($search) $where .= " AND (a.nama_anggota LIKE '%$search%' OR b.judul_buku LIKE '%$search%' OR p.id_pinjam LIKE '%$search%')";

$list = mysqli_query($sambung, "
  SELECT p.*, a.nama_anggota, a.nis, a.kelas, b.judul_buku,
         DATEDIFF(NOW(), p.tgl_harus_kembali) AS hari_terlambat
  FROM tb_peminjaman p
  JOIN tb_anggota a ON p.id_anggota = a.id_anggota
  JOIN tb_buku b    ON p.id_buku    = b.id_buku
  WHERE $where
  ORDER BY p.tgl_harus_kembali ASC
");
$total = mysqli_num_rows($list);

// Pre-fill from URL param
$selected_pinjam = null;
$openModal_after = '';
if ($id_pinjam_url) {
    $selected_pinjam = mysqli_fetch_assoc(mysqli_query($sambung,
        "SELECT p.*, a.nama_anggota, b.judul_buku,
                DATEDIFF(NOW(), p.tgl_harus_kembali) AS hari_terlambat
         FROM tb_peminjaman p
         JOIN tb_anggota a ON p.id_anggota = a.id_anggota
         JOIN tb_buku b    ON p.id_buku    = b.id_buku
         WHERE p.id_pinjam='$id_pinjam_url' AND p.tgl_kembali IS NULL"
    ));
    if ($selected_pinjam) $openModal_after = 'modalKembalikan';
}

include 'includes/header.php';
?>

<div class="page-header">
  <div>
    <h2>Pengembalian Buku</h2>
    <p>Proses pengembalian dan hitung denda keterlambatan</p>
  </div>
</div>

<!-- Stats bar -->
<?php
$total_terlambat = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE tgl_kembali IS NULL AND DATEDIFF(NOW(), tgl_harus_kembali) > 0"))['c'];
$total_hari_ini  = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE tgl_kembali IS NULL AND DATE(tgl_harus_kembali) = CURDATE()"))['c'];
?>
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px">
  <div style="background:var(--white);border-radius:var(--radius-lg);padding:20px;box-shadow:var(--shadow-sm);border-top:3px solid var(--info);text-align:center">
    <div style="font-size:1.8rem;font-weight:700;color:var(--info)"><?= $total ?></div>
    <div style="font-size:.8rem;color:var(--text-2);margin-top:4px">Belum Dikembalikan</div>
  </div>
  <div style="background:var(--white);border-radius:var(--radius-lg);padding:20px;box-shadow:var(--shadow-sm);border-top:3px solid var(--warning);text-align:center">
    <div style="font-size:1.8rem;font-weight:700;color:var(--warning)"><?= $total_hari_ini ?></div>
    <div style="font-size:.8rem;color:var(--text-2);margin-top:4px">Jatuh Tempo Hari Ini</div>
  </div>
  <div style="background:var(--white);border-radius:var(--radius-lg);padding:20px;box-shadow:var(--shadow-sm);border-top:3px solid var(--danger);text-align:center">
    <div style="font-size:1.8rem;font-weight:700;color:var(--danger)"><?= $total_terlambat ?></div>
    <div style="font-size:.8rem;color:var(--text-2);margin-top:4px">Terlambat</div>
  </div>
</div>

<!-- Search -->
<div style="background:var(--white);border-radius:var(--radius-lg);padding:14px 20px;box-shadow:var(--shadow-sm);margin-bottom:20px;display:flex;gap:10px;align-items:center">
  <form method="GET" style="display:flex;gap:10px;flex:1;align-items:center">
    <div class="search-box" style="flex:1;min-width:200px">
      <span class="icon"><i class="fa-solid fa-search"></i></span>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari anggota, buku, ID pinjam...">
    </div>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Cari</button>
    <?php if ($search): ?><a href="pengembalian.php" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Reset</a><?php endif; ?>
  </form>
</div>

<div class="table-container">
  <?php if ($total > 0): ?>
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>ID Pinjam</th>
          <th>Anggota</th>
          <th>Buku</th>
          <th>Tgl Pinjam</th>
          <th>Harus Kembali</th>
          <th>Keterlambatan</th>
          <th>Est. Denda</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while ($r = mysqli_fetch_assoc($list)):
          $terlambat = $r['hari_terlambat'] > 0;
          $denda_est = max(0, $r['hari_terlambat']) * $DENDA_PER_HARI;
        ?>
        <tr>
          <td style="font-size:.8rem;color:var(--text-3)"><?= $no++ ?></td>
          <td><span style="font-family:monospace;font-size:.78rem;background:var(--cream);padding:2px 8px;border-radius:4px"><?= htmlspecialchars($r['id_pinjam']) ?></span></td>
          <td>
            <div style="font-weight:600;color:var(--navy)"><?= htmlspecialchars($r['nama_anggota']) ?></div>
            <div style="font-size:.72rem;color:var(--text-3)"><?= $r['nis'] ?></div>
          </td>
          <td style="font-size:.85rem;max-width:160px">
            <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($r['judul_buku']) ?></div>
          </td>
          <td style="font-size:.82rem;color:var(--text-2)"><?= date('d M Y', strtotime($r['tgl_pinjam'])) ?></td>
          <td style="font-size:.82rem;color:<?= $terlambat?'var(--danger)':'var(--text-2)' ?>;font-weight:<?= $terlambat?600:400 ?>">
            <?= date('d M Y', strtotime($r['tgl_harus_kembali'])) ?>
          </td>
          <td>
            <?php if ($terlambat): ?>
            <span class="badge badge-danger"><?= $r['hari_terlambat'] ?> hari</span>
            <?php elseif ($r['hari_terlambat'] == 0): ?>
            <span class="badge badge-warning">Hari ini</span>
            <?php else: ?>
            <span class="badge badge-success"><?= abs($r['hari_terlambat']) ?> hari lagi</span>
            <?php endif; ?>
          </td>
          <td style="font-weight:600;color:<?= $denda_est>0?'var(--danger)':'var(--success)' ?>">
            <?= $denda_est > 0 ? 'Rp '.number_format($denda_est,0,',','.') : 'Tidak ada' ?>
          </td>
          <td>
            <button class="btn btn-sm btn-success"
              onclick="prosesKembali(<?= htmlspecialchars(json_encode([
                'id_pinjam'   => $r['id_pinjam'],
                'nama'        => $r['nama_anggota'],
                'buku'        => $r['judul_buku'],
                'tgl_harus'   => $r['tgl_harus_kembali'],
                'hari_terlambat' => max(0, $r['hari_terlambat'])
              ])) ?>)">
              <i class="fa-solid fa-arrow-right-to-bracket"></i> Kembalikan
            </button>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer"><span>Total <strong><?= $total ?></strong> peminjaman belum kembali</span></div>
  <?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">✅</div>
    <div class="empty-title">Semua buku sudah dikembalikan</div>
    <div class="empty-desc">Tidak ada peminjaman aktif saat ini.</div>
  </div>
  <?php endif; ?>
</div>

<!-- Modal Kembalikan -->
<div class="modal-overlay" id="modalKembalikan">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">✅ Proses Pengembalian</span>
      <button class="modal-close" onclick="closeModal('modalKembalikan')">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="kembalikan">
      <input type="hidden" name="id_pinjam" id="km_id">
      <div class="modal-body">
        <div style="background:var(--cream);border-radius:var(--radius);padding:16px;margin-bottom:20px">
          <div style="font-size:.78rem;color:var(--text-3);margin-bottom:4px">Anggota</div>
          <div id="km_nama" style="font-weight:600;color:var(--navy)"></div>
          <div style="font-size:.78rem;color:var(--text-3);margin-top:10px;margin-bottom:4px">Buku</div>
          <div id="km_buku" style="font-weight:600;color:var(--text)"></div>
          <div style="font-size:.78rem;color:var(--text-3);margin-top:10px;margin-bottom:4px">Harus Dikembalikan</div>
          <div id="km_tgl_harus" style="font-weight:600;color:var(--warning)"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Dikembalikan</label>
          <input type="date" name="tgl_kembali" id="km_tgl" class="form-control" value="<?= date('Y-m-d') ?>" required onchange="hitungDenda()">
        </div>
        <div id="km_denda_box" style="display:none;background:rgba(224,82,82,.08);border:1px solid rgba(224,82,82,.15);border-radius:var(--radius);padding:14px">
          <div style="font-size:.82rem;color:var(--danger);font-weight:600">
            ⚠ Keterlambatan: <span id="km_hari"></span> hari
          </div>
          <div style="font-size:1rem;font-weight:700;color:var(--danger);margin-top:6px">
            Denda: Rp <span id="km_denda_nominal"></span>
          </div>
        </div>
        <div id="km_ok_box" style="display:none;background:rgba(46,204,154,.08);border:1px solid rgba(46,204,154,.15);border-radius:var(--radius);padding:12px;margin-top:8px">
          <div style="font-size:.82rem;color:var(--success);font-weight:600">✓ Tidak ada denda</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modalKembalikan')">Batal</button>
        <button type="submit" class="btn btn-success"><i class="fa-solid fa-check"></i> Konfirmasi Kembali</button>
      </div>
    </form>
  </div>
</div>

<script>
const DENDA_PER_HARI = <?= $DENDA_PER_HARI ?>;
let km_tgl_harus = '';

function prosesKembali(data) {
  document.getElementById('km_id').value   = data.id_pinjam;
  document.getElementById('km_nama').textContent  = data.nama;
  document.getElementById('km_buku').textContent  = data.buku;
  km_tgl_harus = data.tgl_harus;
  const d = new Date(data.tgl_harus);
  document.getElementById('km_tgl_harus').textContent = d.toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'});
  hitungDenda();
  openModal('modalKembalikan');
}

function hitungDenda() {
  const tgl_kembali = document.getElementById('km_tgl').value;
  if (!tgl_kembali || !km_tgl_harus) return;
  const diff = Math.floor((new Date(tgl_kembali) - new Date(km_tgl_harus)) / 86400000);
  const dbox = document.getElementById('km_denda_box');
  const obox = document.getElementById('km_ok_box');
  if (diff > 0) {
    dbox.style.display = 'block'; obox.style.display = 'none';
    document.getElementById('km_hari').textContent = diff;
    document.getElementById('km_denda_nominal').textContent = (diff * DENDA_PER_HARI).toLocaleString('id-ID');
  } else {
    dbox.style.display = 'none'; obox.style.display = 'block';
  }
}
</script>

<?php include 'includes/footer.php'; ?>
