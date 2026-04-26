<?php
include '../koneksi.php';
$page_title = 'Data Petugas';
$breadcrumb = 'Pengaturan';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'tambah' || $action === 'edit') {
        $id    = mysqli_real_escape_string($sambung, trim($_POST['id_petugas'] ?? ''));
        $user  = mysqli_real_escape_string($sambung, trim($_POST['username'] ?? ''));
        $nama  = mysqli_real_escape_string($sambung, trim($_POST['nama_petugas'] ?? ''));
        $pass  = trim($_POST['password'] ?? '');
        $hp    = mysqli_real_escape_string($sambung, trim($_POST['no_hp'] ?? ''));

        if ($action === 'tambah') {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $q = "INSERT INTO tb_petugas (id_petugas, username, nama_petugas, password, no_hp)
                  VALUES ('$id','$user','$nama','$hash','$hp')";
            if (mysqli_query($sambung, $q)) set_flash('success', "Petugas \"$nama\" berhasil ditambahkan.");
            else set_flash('error', mysqli_error($sambung));
        } else {
            $old = mysqli_real_escape_string($sambung, $_POST['old_id']);
            $pass_sql = '';
            if ($pass) {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $pass_sql = ", password='$hash'";
            }
            $q = "UPDATE tb_petugas SET id_petugas='$id', username='$user', nama_petugas='$nama'$pass_sql, no_hp='$hp' WHERE id_petugas='$old'";
            if (mysqli_query($sambung, $q)) set_flash('success', "Data petugas berhasil diperbarui.");
            else set_flash('error', mysqli_error($sambung));
        }
        header('Location: petugas.php'); exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($sambung, $_GET['hapus']);
    $jumlah = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_petugas"))['c'];
    if ($jumlah <= 1) set_flash('warning', 'Minimal harus ada 1 petugas dalam sistem.');
    else { mysqli_query($sambung, "DELETE FROM tb_petugas WHERE id_petugas='$id'"); set_flash('success', 'Petugas dihapus.'); }
    header('Location: petugas.php'); exit;
}

$list  = mysqli_query($sambung, "SELECT * FROM tb_petugas ORDER BY nama_petugas");
$total = mysqli_num_rows($list);

include 'includes/header.php';
?>

<div class="page-header">
  <div><h2>Data Petugas</h2><p>Kelola akun petugas perpustakaan</p></div>
  <div class="page-header-actions">
    <button class="btn btn-gold" data-modal="modalTambahPetugas"><i class="fa-solid fa-user-plus"></i> Tambah Petugas</button>
  </div>
</div>

<div class="table-container">
  <?php if ($total > 0): ?>
  <div style="overflow-x:auto">
    <table>
      <thead>
        <tr><th>No</th><th>ID</th><th>Nama Petugas</th><th>Username</th><th>No. HP</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        <?php $no=1; while ($r = mysqli_fetch_assoc($list)): ?>
        <tr>
          <td style="font-size:.8rem;color:var(--text-3)"><?= $no++ ?></td>
          <td><span style="font-family:monospace;font-size:.78rem;background:var(--cream);padding:2px 8px;border-radius:4px"><?= htmlspecialchars($r['id_petugas']) ?></span></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:36px;height:36px;background:linear-gradient(135deg,var(--gold),var(--gold-2));border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--navy);font-weight:700;font-size:.875rem;flex-shrink:0">
                <?= strtoupper(substr($r['nama_petugas'],0,1)) ?>
              </div>
              <div style="font-weight:600;color:var(--navy)"><?= htmlspecialchars($r['nama_petugas']) ?></div>
            </div>
          </td>
          <td><span class="badge badge-navy"><i class="fa-solid fa-user" style="font-size:.65rem"></i> <?= htmlspecialchars($r['username']) ?></span></td>
          <td style="color:var(--text-2)"><?= htmlspecialchars($r['no_hp'] ?: '-') ?></td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-sm btn-primary" onclick="editPetugas(<?= htmlspecialchars(json_encode($r)) ?>)"><i class="fa-solid fa-pen"></i></button>
              <button class="btn btn-sm btn-danger" onclick="confirmDelete('petugas.php?hapus=<?= urlencode($r['id_petugas']) ?>','<?= addslashes($r['nama_petugas']) ?>')"><i class="fa-solid fa-trash"></i></button>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer"><span>Total <strong><?= $total ?></strong> petugas</span></div>
  <?php else: ?>
  <div class="empty-state"><div class="empty-icon">👤</div><div class="empty-title">Belum ada petugas</div></div>
  <?php endif; ?>
</div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modalTambahPetugas">
  <div class="modal"><div class="modal-header"><span class="modal-title">👤 Tambah Petugas</span><button class="modal-close" onclick="closeModal('modalTambahPetugas')">✕</button></div>
    <form method="POST"><input type="hidden" name="action" value="tambah">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group"><label class="form-label">ID Petugas *</label><input type="text" name="id_petugas" class="form-control" placeholder="P001" required></div>
          <div class="form-group"><label class="form-label">Username *</label><input type="text" name="username" class="form-control" placeholder="username" required></div>
        </div>
        <div class="form-group"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama_petugas" class="form-control" placeholder="Nama petugas" required></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Password *</label>
            <div class="input-icon-wrap"><span class="field-icon"><i class="fa-solid fa-lock"></i></span>
            <input type="password" id="tp_pass" name="password" class="form-control" style="padding-left:40px" placeholder="Minimal 6 karakter" required>
            <button type="button" class="pw-toggle-btn" onclick="togglePassword('tp_pass',this)">👁️</button></div>
          </div>
          <div class="form-group"><label class="form-label">No. HP</label><input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx"></div>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('modalTambahPetugas')">Batal</button><button type="submit" class="btn btn-gold"><i class="fa-solid fa-save"></i> Simpan</button></div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal-overlay" id="modalEditPetugas">
  <div class="modal"><div class="modal-header"><span class="modal-title">✏️ Edit Petugas</span><button class="modal-close" onclick="closeModal('modalEditPetugas')">✕</button></div>
    <form method="POST"><input type="hidden" name="action" value="edit"><input type="hidden" name="old_id" id="ep_old">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group"><label class="form-label">ID Petugas *</label><input type="text" name="id_petugas" id="ep_id" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Username *</label><input type="text" name="username" id="ep_user" class="form-control" required></div>
        </div>
        <div class="form-group"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama_petugas" id="ep_nama" class="form-control" required></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Password Baru</label>
            <div class="input-icon-wrap"><span class="field-icon"><i class="fa-solid fa-lock"></i></span>
            <input type="password" id="ep_pass" name="password" class="form-control" style="padding-left:40px" placeholder="Kosongkan jika tidak diubah">
            <button type="button" class="pw-toggle-btn" onclick="togglePassword('ep_pass',this)">👁️</button></div>
            <span class="form-hint">Kosongkan jika tidak ingin mengubah password</span>
          </div>
          <div class="form-group"><label class="form-label">No. HP</label><input type="text" name="no_hp" id="ep_hp" class="form-control"></div>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('modalEditPetugas')">Batal</button><button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button></div>
    </form>
  </div>
</div>

<script>
function editPetugas(r){document.getElementById('ep_old').value=r.id_petugas;document.getElementById('ep_id').value=r.id_petugas;document.getElementById('ep_user').value=r.username;document.getElementById('ep_nama').value=r.nama_petugas;document.getElementById('ep_hp').value=r.no_hp||'';openModal('modalEditPetugas');}
</script>

<?php include 'includes/footer.php'; ?>
