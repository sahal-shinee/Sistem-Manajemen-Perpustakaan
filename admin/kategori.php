<?php
include '../koneksi.php';
$page_title = 'Kategori Buku';
$breadcrumb = 'Koleksi';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'tambah' || $action === 'edit') {
        $id   = mysqli_real_escape_string($sambung, trim($_POST['id_kategori'] ?? ''));
        $nama = mysqli_real_escape_string($sambung, trim($_POST['nama_kategori'] ?? ''));
        $keterangan = mysqli_real_escape_string($sambung, trim($_POST['keterangan'] ?? ''));
        if ($action === 'tambah') {
            if (mysqli_query($sambung, "INSERT INTO tb_kategori (id_kategori, nama_kategori, keterangan) VALUES ('$id','$nama','$keterangan')"))
                set_flash('success', "Kategori \"$nama\" berhasil ditambahkan.");
            else set_flash('error', mysqli_error($sambung));
        } else {
            $old = mysqli_real_escape_string($sambung, $_POST['old_id']);
            if (mysqli_query($sambung, "UPDATE tb_kategori SET id_kategori='$id', nama_kategori='$nama', keterangan='$keterangan' WHERE id_kategori='$old'"))
                set_flash('success', "Kategori berhasil diperbarui.");
            else set_flash('error', mysqli_error($sambung));
        }
        header('Location: kategori.php'); exit;
    }
}
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($sambung, $_GET['hapus']);
    $cek = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_buku WHERE id_kategori='$id'"))['c'];
    if ($cek > 0) set_flash('warning', 'Kategori tidak dapat dihapus karena masih digunakan oleh buku.');
    else { mysqli_query($sambung, "DELETE FROM tb_kategori WHERE id_kategori='$id'"); set_flash('success', 'Kategori dihapus.'); }
    header('Location: kategori.php'); exit;
}

$list  = mysqli_query($sambung, "SELECT k.*, COUNT(b.id_buku) AS total_buku FROM tb_kategori k LEFT JOIN tb_buku b ON k.id_kategori = b.id_kategori GROUP BY k.id_kategori ORDER BY k.nama_kategori");
$total = mysqli_num_rows($list);

include 'includes/header.php';
?>

<div class="page-header">
  <div><h2>Kategori Buku</h2><p>Kelola kategori koleksi perpustakaan</p></div>
  <div class="page-header-actions">
    <button class="btn btn-gold" data-modal="modalTambahKat"><i class="fa-solid fa-plus"></i> Tambah Kategori</button>
  </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;margin-bottom:24px">
  <?php mysqli_data_seek($list, 0); $colors = ['navy','gold','success','info','warning','danger'];$ci=0;
  while ($k = mysqli_fetch_assoc($list)):
    $col = $colors[$ci % count($colors)]; $ci++; ?>
  <div class="card" style="border-top:3px solid var(--<?= $col ?>)">
    <div class="card-body" style="padding:20px">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
        <span style="font-family:monospace;font-size:.72rem;background:var(--cream);padding:2px 8px;border-radius:4px"><?= htmlspecialchars($k['id_kategori']) ?></span>
        <div style="display:flex;gap:6px">
          <button class="btn btn-sm btn-primary" onclick="editKat(<?= htmlspecialchars(json_encode($k)) ?>)"><i class="fa-solid fa-pen"></i></button>
          <button class="btn btn-sm btn-danger" onclick="confirmDelete('kategori.php?hapus=<?= urlencode($k['id_kategori']) ?>','<?= addslashes($k['nama_kategori']) ?>')"><i class="fa-solid fa-trash"></i></button>
        </div>
      </div>
      <div style="font-family:var(--font-display);font-size:1.05rem;font-weight:600;color:var(--navy);margin-bottom:6px"><?= htmlspecialchars($k['nama_kategori']) ?></div>
      <div style="font-size:.78rem;color:var(--text-3);margin-bottom:12px"><?= htmlspecialchars($k['keterangan'] ?: 'Tidak ada keterangan') ?></div>
      <div style="display:flex;align-items:center;gap:6px">
        <i class="fa-solid fa-book" style="color:var(--<?= $col ?>);font-size:.8rem"></i>
        <span style="font-size:.8rem;color:var(--text-2)"><?= $k['total_buku'] ?> buku</span>
      </div>
    </div>
  </div>
  <?php endwhile; ?>
  <?php if ($total === 0): ?>
  <div class="empty-state" style="grid-column:1/-1"><div class="empty-icon">🏷️</div><div class="empty-title">Belum ada kategori</div></div>
  <?php endif; ?>
</div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modalTambahKat">
  <div class="modal">
    <div class="modal-header"><span class="modal-title">🏷️ Tambah Kategori</span><button class="modal-close" onclick="closeModal('modalTambahKat')">✕</button></div>
    <form method="POST"><input type="hidden" name="action" value="tambah">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group"><label class="form-label">ID Kategori *</label><input type="text" name="id_kategori" class="form-control" placeholder="KAT001" required></div>
          <div class="form-group"><label class="form-label">Nama Kategori *</label><input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori" required></div>
        </div>
        <div class="form-group"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2" placeholder="Deskripsi kategori"></textarea></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('modalTambahKat')">Batal</button><button type="submit" class="btn btn-gold"><i class="fa-solid fa-save"></i> Simpan</button></div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal-overlay" id="modalEditKat">
  <div class="modal">
    <div class="modal-header"><span class="modal-title">✏️ Edit Kategori</span><button class="modal-close" onclick="closeModal('modalEditKat')">✕</button></div>
    <form method="POST"><input type="hidden" name="action" value="edit"><input type="hidden" name="old_id" id="ek_old">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group"><label class="form-label">ID Kategori *</label><input type="text" name="id_kategori" id="ek_id" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Nama Kategori *</label><input type="text" name="nama_kategori" id="ek_nama" class="form-control" required></div>
        </div>
        <div class="form-group"><label class="form-label">Keterangan</label><textarea name="keterangan" id="ek_ket" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline" onclick="closeModal('modalEditKat')">Batal</button><button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button></div>
    </form>
  </div>
</div>
<script>
function editKat(d){document.getElementById('ek_old').value=d.id_kategori;document.getElementById('ek_id').value=d.id_kategori;document.getElementById('ek_nama').value=d.nama_kategori;document.getElementById('ek_ket').value=d.keterangan||'';openModal('modalEditKat');}
</script>
<?php include 'includes/footer.php'; ?>
