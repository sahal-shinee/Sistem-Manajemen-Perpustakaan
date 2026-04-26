<?php
include '../koneksi.php';
$page_title = 'Data Anggota';
$breadcrumb = 'Anggota';

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'tambah' || $action === 'edit') {
        $id       = mysqli_real_escape_string($sambung, trim($_POST['id_anggota'] ?? ''));
        $nis      = mysqli_real_escape_string($sambung, trim($_POST['nis'] ?? ''));
        $nama     = mysqli_real_escape_string($sambung, trim($_POST['nama_anggota'] ?? ''));
        $kelas    = mysqli_real_escape_string($sambung, trim($_POST['kelas'] ?? ''));
        $hp       = mysqli_real_escape_string($sambung, trim($_POST['no_hp'] ?? ''));
        $alamat   = mysqli_real_escape_string($sambung, trim($_POST['alamat'] ?? ''));

        if ($action === 'tambah') {
            $q = "INSERT INTO tb_anggota (id_anggota, nis, nama_anggota, kelas, no_hp, alamat)
                  VALUES ('$id','$nis','$nama','$kelas','$hp','$alamat')";
            if (mysqli_query($sambung, $q)) set_flash('success', "Anggota \"$nama\" berhasil ditambahkan.");
            else set_flash('error', 'Gagal: ' . mysqli_error($sambung));
        } else {
            $old = mysqli_real_escape_string($sambung, trim($_POST['old_id'] ?? ''));
            $q = "UPDATE tb_anggota SET id_anggota='$id', nis='$nis', nama_anggota='$nama',
                  kelas='$kelas', no_hp='$hp', alamat='$alamat' WHERE id_anggota='$old'";
            if (mysqli_query($sambung, $q)) set_flash('success', "Data \"$nama\" berhasil diperbarui.");
            else set_flash('error', 'Gagal: ' . mysqli_error($sambung));
        }
        header('Location: anggota.php'); exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($sambung, $_GET['hapus']);
    $cek = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE id_anggota='$id' AND tgl_kembali IS NULL"))['c'];
    if ($cek > 0) set_flash('warning', 'Anggota tidak dapat dihapus karena masih memiliki peminjaman aktif.');
    else { mysqli_query($sambung, "DELETE FROM tb_anggota WHERE id_anggota='$id'"); set_flash('success', 'Anggota berhasil dihapus.'); }
    header('Location: anggota.php'); exit;
}

$search = mysqli_real_escape_string($sambung, trim($_GET['q'] ?? ''));
$where  = $search ? "WHERE nama_anggota LIKE '%$search%' OR nis LIKE '%$search%' OR kelas LIKE '%$search%'" : '';
$list   = mysqli_query($sambung, "SELECT * FROM tb_anggota $where ORDER BY nama_anggota");
$total  = mysqli_num_rows($list);

include 'includes/header.php';
?>

<div class="page-header">
  <div>
    <h2>Data Anggota</h2>
    <p>Kelola data anggota perpustakaan</p>
  </div>
  <div class="page-header-actions">
    <button class="btn btn-gold" data-modal="modalTambahAnggota">
      <i class="fa-solid fa-user-plus"></i> Tambah Anggota
    </button>
  </div>
</div>

<!-- Filter Bar -->
<div style="background:var(--white);border-radius:var(--radius-lg);padding:16px 20px;box-shadow:var(--shadow-sm);margin-bottom:20px;display:flex;gap:12px;flex-wrap:wrap;align-items:center">
  <form method="GET" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;align-items:center">
    <div class="search-box" style="flex:1;min-width:200px">
      <span class="icon"><i class="fa-solid fa-search"></i></span>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama, NIS, kelas...">
    </div>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Cari</button>
    <?php if ($search): ?><a href="anggota.php" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Reset</a><?php endif; ?>
  </form>
  <span style="font-size:.8rem;color:var(--text-3)"><strong style="color:var(--navy)"><?= $total ?></strong> anggota</span>
</div>

<div class="table-container">
  <?php if ($total > 0): ?>
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>ID Anggota</th>
          <th>NIS</th>
          <th>Nama Anggota</th>
          <th>Kelas</th>
          <th>No. HP</th>
          <th>Alamat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while ($r = mysqli_fetch_assoc($list)): ?>
        <tr>
          <td style="color:var(--text-3);font-size:.8rem"><?= $no++ ?></td>
          <td><span style="font-family:monospace;font-size:.78rem;background:var(--cream);padding:2px 8px;border-radius:4px"><?= htmlspecialchars($r['id_anggota']) ?></span></td>
          <td style="font-weight:600"><?= htmlspecialchars($r['nis']) ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:34px;height:34px;background:linear-gradient(135deg,var(--navy),var(--navy-3));border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold-2);font-weight:700;font-size:.8rem;flex-shrink:0">
                <?= strtoupper(substr($r['nama_anggota'],0,1)) ?>
              </div>
              <div style="font-weight:600;color:var(--navy)"><?= htmlspecialchars($r['nama_anggota']) ?></div>
            </div>
          </td>
          <td><span class="badge badge-info"><?= htmlspecialchars($r['kelas']) ?></span></td>
          <td style="color:var(--text-2)"><?= htmlspecialchars($r['no_hp'] ?: '-') ?></td>
          <td style="color:var(--text-2);font-size:.82rem;max-width:150px">
            <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:block"><?= htmlspecialchars($r['alamat'] ?: '-') ?></span>
          </td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-sm btn-primary" onclick="editAnggota(<?= htmlspecialchars(json_encode($r)) ?>)">
                <i class="fa-solid fa-pen"></i>
              </button>
              <button class="btn btn-sm btn-danger"
                onclick="confirmDelete('anggota.php?hapus=<?= urlencode($r['id_anggota']) ?>', '<?= addslashes($r['nama_anggota']) ?>')">
                <i class="fa-solid fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer"><span>Total <strong><?= $total ?></strong> anggota</span></div>
  <?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">👥</div>
    <div class="empty-title">Belum ada anggota terdaftar</div>
    <div class="empty-desc">Tambahkan anggota untuk memulai.</div>
    <button class="btn btn-gold" style="margin-top:16px" data-modal="modalTambahAnggota">
      <i class="fa-solid fa-user-plus"></i> Tambah Anggota
    </button>
  </div>
  <?php endif; ?>
</div>

<!-- MODAL TAMBAH -->
<div class="modal-overlay" id="modalTambahAnggota">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">👤 Tambah Anggota</span>
      <button class="modal-close" onclick="closeModal('modalTambahAnggota')">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="tambah">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">ID Anggota *</label>
            <input type="text" name="id_anggota" class="form-control" placeholder="Contoh: A001" required>
          </div>
          <div class="form-group">
            <label class="form-label">NIS *</label>
            <input type="text" name="nis" class="form-control" placeholder="Nomor Induk Siswa" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Lengkap *</label>
          <input type="text" name="nama_anggota" class="form-control" placeholder="Nama lengkap anggota" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII TKJ 1">
          </div>
          <div class="form-group">
            <label class="form-label">No. HP</label>
            <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahAnggota')">Batal</button>
        <button type="submit" class="btn btn-gold"><i class="fa-solid fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT -->
<div class="modal-overlay" id="modalEditAnggota">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">✏️ Edit Anggota</span>
      <button class="modal-close" onclick="closeModal('modalEditAnggota')">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="old_id" id="ea_old_id">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">ID Anggota *</label>
            <input type="text" name="id_anggota" id="ea_id" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">NIS *</label>
            <input type="text" name="nis" id="ea_nis" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Nama Lengkap *</label>
          <input type="text" name="nama_anggota" id="ea_nama" class="form-control" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas" id="ea_kelas" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">No. HP</label>
            <input type="text" name="no_hp" id="ea_hp" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" id="ea_alamat" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modalEditAnggota')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
function editAnggota(r) {
  document.getElementById('ea_old_id').value = r.id_anggota;
  document.getElementById('ea_id').value     = r.id_anggota;
  document.getElementById('ea_nis').value    = r.nis;
  document.getElementById('ea_nama').value   = r.nama_anggota;
  document.getElementById('ea_kelas').value  = r.kelas;
  document.getElementById('ea_hp').value     = r.no_hp;
  document.getElementById('ea_alamat').value = r.alamat;
  openModal('modalEditAnggota');
}
</script>

<?php include 'includes/footer.php'; ?>
