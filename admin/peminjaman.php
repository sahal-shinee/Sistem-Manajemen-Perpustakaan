<?php
include '../koneksi.php';
$page_title = 'Peminjaman';
$breadcrumb = 'Sirkulasi';

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'tambah') {
        $id_pinjam      = mysqli_real_escape_string($sambung, trim($_POST['id_pinjam'] ?? ''));
        $id_anggota     = mysqli_real_escape_string($sambung, trim($_POST['id_anggota'] ?? ''));
        $id_buku        = mysqli_real_escape_string($sambung, trim($_POST['id_buku'] ?? ''));
        $tgl_pinjam     = mysqli_real_escape_string($sambung, trim($_POST['tgl_pinjam'] ?? ''));
        $tgl_harus      = mysqli_real_escape_string($sambung, trim($_POST['tgl_harus_kembali'] ?? ''));

        // Cek stok
        $stok_buku = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT stok FROM tb_buku WHERE id_buku='$id_buku'"))['stok'] ?? 0;
        if ($stok_buku <= 0) {
            set_flash('error', 'Stok buku habis, tidak dapat dipinjam.');
        } else {
            $q = "INSERT INTO tb_peminjaman (id_pinjam, id_anggota, id_buku, tgl_pinjam, tgl_harus_kembali)
                  VALUES ('$id_pinjam','$id_anggota','$id_buku','$tgl_pinjam','$tgl_harus')";
            if (mysqli_query($sambung, $q)) {
                mysqli_query($sambung, "UPDATE tb_buku SET stok = stok - 1 WHERE id_buku='$id_buku'");
                set_flash('success', 'Peminjaman berhasil dicatat.');
            } else {
                set_flash('error', 'Gagal: ' . mysqli_error($sambung));
            }
        }
        header('Location: peminjaman.php'); exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($sambung, $_GET['hapus']);
    $cek = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT id_buku, tgl_kembali FROM tb_peminjaman WHERE id_pinjam='$id'"));
    if ($cek) {
        mysqli_query($sambung, "DELETE FROM tb_peminjaman WHERE id_pinjam='$id'");
        if (!$cek['tgl_kembali']) {
            mysqli_query($sambung, "UPDATE tb_buku SET stok = stok + 1 WHERE id_buku='" . mysqli_real_escape_string($sambung, $cek['id_buku']) . "'");
        }
        set_flash('success', 'Data peminjaman dihapus.');
    }
    header('Location: peminjaman.php'); exit;
}

// Filter
$status = $_GET['status'] ?? '';
$search = mysqli_real_escape_string($sambung, trim($_GET['q'] ?? ''));
$where  = "1=1";
if ($search)          $where .= " AND (a.nama_anggota LIKE '%$search%' OR b.judul_buku LIKE '%$search%' OR p.id_pinjam LIKE '%$search%')";
if ($status === 'aktif')      $where .= " AND p.tgl_kembali IS NULL AND DATEDIFF(NOW(), p.tgl_harus_kembali) <= 0";
if ($status === 'terlambat')  $where .= " AND p.tgl_kembali IS NULL AND DATEDIFF(NOW(), p.tgl_harus_kembali) > 0";
if ($status === 'kembali')    $where .= " AND p.tgl_kembali IS NOT NULL";

$list = mysqli_query($sambung, "
  SELECT p.*, a.nama_anggota, a.nis, a.kelas, b.judul_buku,
         DATEDIFF(NOW(), p.tgl_harus_kembali) AS hari_terlambat
  FROM tb_peminjaman p
  JOIN tb_anggota a ON p.id_anggota = a.id_anggota
  JOIN tb_buku b    ON p.id_buku    = b.id_buku
  WHERE $where
  ORDER BY p.tgl_pinjam DESC
");
$total = mysqli_num_rows($list);

$anggota_opt = mysqli_query($sambung, "SELECT id_anggota, nis, nama_anggota, kelas FROM tb_anggota ORDER BY nama_anggota");
$buku_opt    = mysqli_query($sambung, "SELECT id_buku, judul_buku, stok FROM tb_buku WHERE stok > 0 ORDER BY judul_buku");

// Auto ID
$last_id = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT id_pinjam FROM tb_peminjaman ORDER BY id_pinjam DESC LIMIT 1"))['id_pinjam'] ?? 'PM000';
$new_id  = 'PM' . str_pad((int)substr($last_id, 2) + 1, 3, '0', STR_PAD_LEFT);

include 'includes/header.php';
?>

<div class="page-header">
  <div>
    <h2>Peminjaman</h2>
    <p>Catat dan kelola transaksi peminjaman buku</p>
  </div>
  <div class="page-header-actions">
    <button class="btn btn-gold" data-modal="modalTambahPinjam">
      <i class="fa-solid fa-plus"></i> Catat Peminjaman
    </button>
  </div>
</div>

<!-- Filter Tabs -->
<div style="display:flex;gap:0;background:var(--white);border-radius:var(--radius-lg);padding:6px;box-shadow:var(--shadow-sm);margin-bottom:20px;width:fit-content">
  <?php
  $tabs = [''=> 'Semua', 'aktif'=>'Aktif', 'terlambat'=>'Terlambat', 'kembali'=>'Dikembalikan'];
  foreach ($tabs as $val => $label):
    $active = $status === $val ? 'style="background:var(--navy);color:var(--gold-2)"' : '';
  ?>
  <a href="?status=<?= $val ?><?= $search?"&q=$search":'' ?>"
    style="padding:8px 18px;border-radius:var(--radius);font-size:.82rem;font-weight:600;color:var(--text-2);transition:var(--trans);<?= $status===$val?'background:var(--navy);color:var(--gold-2)':'' ?>">
    <?= $label ?>
  </a>
  <?php endforeach; ?>
</div>

<!-- Search -->
<div style="background:var(--white);border-radius:var(--radius-lg);padding:14px 20px;box-shadow:var(--shadow-sm);margin-bottom:20px;display:flex;gap:10px;align-items:center">
  <form method="GET" style="display:flex;gap:10px;flex:1;align-items:center;flex-wrap:wrap">
    <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
    <div class="search-box" style="flex:1;min-width:200px">
      <span class="icon"><i class="fa-solid fa-search"></i></span>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari anggota, judul buku, ID...">
    </div>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Cari</button>
    <?php if ($search): ?><a href="?status=<?= $status ?>" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Reset</a><?php endif; ?>
  </form>
  <span style="font-size:.8rem;color:var(--text-3);white-space:nowrap"><strong style="color:var(--navy)"><?= $total ?></strong> transaksi</span>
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
          <th>Tgl Kembali</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while ($r = mysqli_fetch_assoc($list)):
          $terlambat = !$r['tgl_kembali'] && $r['hari_terlambat'] > 0;
          $sudah_kembali = !empty($r['tgl_kembali']);
          if ($sudah_kembali) { $badge='success'; $status_text='Dikembalikan'; }
          elseif ($terlambat) { $badge='danger';  $status_text='Terlambat '.$r['hari_terlambat'].' hari'; }
          else                { $badge='info';    $status_text='Aktif'; }
        ?>
        <tr>
          <td style="color:var(--text-3);font-size:.8rem"><?= $no++ ?></td>
          <td><span style="font-family:monospace;font-size:.78rem;background:var(--cream);padding:2px 8px;border-radius:4px"><?= htmlspecialchars($r['id_pinjam']) ?></span></td>
          <td>
            <div style="font-weight:600;color:var(--navy)"><?= htmlspecialchars($r['nama_anggota']) ?></div>
            <div style="font-size:.72rem;color:var(--text-3)"><?= $r['nis'] ?> • <?= $r['kelas'] ?></div>
          </td>
          <td style="max-width:180px">
            <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:.85rem"><?= htmlspecialchars($r['judul_buku']) ?></div>
          </td>
          <td style="font-size:.82rem;color:var(--text-2)"><?= date('d M Y', strtotime($r['tgl_pinjam'])) ?></td>
          <td style="font-size:.82rem;color:<?= $terlambat?'var(--danger)':'var(--text-2)' ?>;font-weight:<?= $terlambat?'600':'400' ?>"><?= date('d M Y', strtotime($r['tgl_harus_kembali'])) ?></td>
          <td style="font-size:.82rem;color:var(--text-2)"><?= $r['tgl_kembali'] ? date('d M Y', strtotime($r['tgl_kembali'])) : '<span style="color:var(--text-3)">—</span>' ?></td>
          <td><span class="badge badge-<?= $badge ?>"><?= $status_text ?></span></td>
          <td>
            <div style="display:flex;gap:6px">
              <?php if (!$sudah_kembali): ?>
              <a href="pengembalian.php?id=<?= urlencode($r['id_pinjam']) ?>" class="btn btn-sm btn-success" title="Proses Pengembalian">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
              </a>
              <?php endif; ?>
              <button class="btn btn-sm btn-danger" onclick="confirmDelete('peminjaman.php?hapus=<?= urlencode($r['id_pinjam']) ?>', 'Peminjaman <?= addslashes($r['id_pinjam']) ?>')">
                <i class="fa-solid fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer"><span>Total <strong><?= $total ?></strong> transaksi</span></div>
  <?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">📋</div>
    <div class="empty-title">Tidak ada data peminjaman</div>
    <div class="empty-desc">Belum ada peminjaman yang sesuai filter ini.</div>
  </div>
  <?php endif; ?>
</div>

<!-- MODAL TAMBAH PEMINJAMAN -->
<div class="modal-overlay" id="modalTambahPinjam">
  <div class="modal" style="max-width:580px">
    <div class="modal-header">
      <span class="modal-title">📖 Catat Peminjaman Baru</span>
      <button class="modal-close" onclick="closeModal('modalTambahPinjam')">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="tambah">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">ID Peminjaman</label>
            <input type="text" name="id_pinjam" class="form-control" value="<?= $new_id ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Anggota <span style="color:var(--danger)">*</span></label>
          <select name="id_anggota" class="form-control" required>
            <option value="">— Pilih Anggota —</option>
            <?php while ($a = mysqli_fetch_assoc($anggota_opt)): ?>
            <option value="<?= $a['id_anggota'] ?>"><?= htmlspecialchars($a['nama_anggota']) ?> — <?= $a['nis'] ?> (<?= $a['kelas'] ?>)</option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Buku <span style="color:var(--danger)">*</span></label>
          <select name="id_buku" class="form-control" required>
            <option value="">— Pilih Buku —</option>
            <?php while ($b = mysqli_fetch_assoc($buku_opt)): ?>
            <option value="<?= $b['id_buku'] ?>"><?= htmlspecialchars($b['judul_buku']) ?> (Stok: <?= $b['stok'] ?>)</option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Harus Kembali <span style="color:var(--danger)">*</span></label>
          <input type="date" name="tgl_harus_kembali" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
          <span class="form-hint">Default 7 hari dari tanggal pinjam</span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahPinjam')">Batal</button>
        <button type="submit" class="btn btn-gold"><i class="fa-solid fa-save"></i> Simpan Peminjaman</button>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
