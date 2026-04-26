<?php
include '../koneksi.php';
$page_title = 'Data Buku';
$breadcrumb = 'Koleksi';

// Handle Actions
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah' || $action === 'edit') {
        $id_buku     = mysqli_real_escape_string($sambung, trim($_POST['id_buku'] ?? ''));
        $judul       = mysqli_real_escape_string($sambung, trim($_POST['judul_buku'] ?? ''));
        $penulis     = mysqli_real_escape_string($sambung, trim($_POST['penulis'] ?? ''));
        $penerbit    = mysqli_real_escape_string($sambung, trim($_POST['penerbit'] ?? ''));
        $tahun       = mysqli_real_escape_string($sambung, trim($_POST['tahun_terbit'] ?? ''));
        $stok        = (int)($_POST['stok'] ?? 0);
        $id_kategori = mysqli_real_escape_string($sambung, trim($_POST['id_kategori'] ?? ''));

        if ($action === 'tambah') {
            $q = "INSERT INTO tb_buku (id_buku, judul_buku, penulis, penerbit, tahun_terbit, stok, id_kategori)
                  VALUES ('$id_buku','$judul','$penulis','$penerbit','$tahun',$stok,'$id_kategori')";
            if (mysqli_query($sambung, $q)) {
                set_flash('success', "Buku \"$judul\" berhasil ditambahkan.");
            } else {
                set_flash('error', 'Gagal menambah buku: ' . mysqli_error($sambung));
            }
        } else {
            $old_id = mysqli_real_escape_string($sambung, trim($_POST['old_id'] ?? ''));
            $q = "UPDATE tb_buku SET id_buku='$id_buku', judul_buku='$judul', penulis='$penulis',
                  penerbit='$penerbit', tahun_terbit='$tahun', stok=$stok, id_kategori='$id_kategori'
                  WHERE id_buku='$old_id'";
            if (mysqli_query($sambung, $q)) {
                set_flash('success', "Buku \"$judul\" berhasil diperbarui.");
            } else {
                set_flash('error', 'Gagal memperbarui buku: ' . mysqli_error($sambung));
            }
        }
        header('Location: buku.php'); exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($sambung, $_GET['hapus']);
    $cek_pinjam = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS c FROM tb_peminjaman WHERE id_buku='$id' AND tgl_kembali IS NULL"))['c'];
    if ($cek_pinjam > 0) {
        set_flash('warning', 'Buku tidak dapat dihapus karena masih dipinjam.');
    } else {
        mysqli_query($sambung, "DELETE FROM tb_buku WHERE id_buku='$id'");
        set_flash('success', 'Buku berhasil dihapus.');
    }
    header('Location: buku.php'); exit;
}

// Fetch data
$search = mysqli_real_escape_string($sambung, trim($_GET['q'] ?? ''));
$kat    = mysqli_real_escape_string($sambung, trim($_GET['kat'] ?? ''));
$where  = "1=1";
if ($search) $where .= " AND (b.judul_buku LIKE '%$search%' OR b.penulis LIKE '%$search%' OR b.id_buku LIKE '%$search%')";
if ($kat)    $where .= " AND b.id_kategori='$kat'";

$buku_list = mysqli_query($sambung, "
  SELECT b.*, k.nama_kategori
  FROM tb_buku b
  LEFT JOIN tb_kategori k ON b.id_kategori = k.id_kategori
  WHERE $where
  ORDER BY b.judul_buku ASC
");
$total = mysqli_num_rows($buku_list);
$kategori_list = mysqli_query($sambung, "SELECT * FROM tb_kategori ORDER BY nama_kategori");

include 'includes/header.php';
?>

<div class="page-header">
  <div>
    <h2>Data Buku</h2>
    <p>Kelola seluruh koleksi buku perpustakaan</p>
  </div>
  <div class="page-header-actions">
    <button class="btn btn-gold" data-modal="modalTambahBuku">
      <i class="fa-solid fa-plus"></i> Tambah Buku
    </button>
  </div>
</div>

<!-- Filter Bar -->
<div style="background:var(--white);border-radius:var(--radius-lg);padding:16px 20px;box-shadow:var(--shadow-sm);margin-bottom:20px;display:flex;gap:12px;flex-wrap:wrap;align-items:center">
  <form method="GET" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;align-items:center">
    <div class="search-box" style="flex:1;min-width:200px">
      <span class="icon"><i class="fa-solid fa-search"></i></span>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari judul, penulis, kode...">
    </div>
    <select name="kat" class="form-control" style="width:180px">
      <option value="">Semua Kategori</option>
      <?php
      mysqli_data_seek($kategori_list, 0);
      while ($k = mysqli_fetch_assoc($kategori_list)):
        $sel = $kat == $k['id_kategori'] ? 'selected' : '';
      ?>
      <option value="<?= $k['id_kategori'] ?>" <?= $sel ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
      <?php endwhile; ?>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Cari</button>
    <?php if ($search || $kat): ?>
    <a href="buku.php" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Reset</a>
    <?php endif; ?>
  </form>
  <div style="font-size:.8rem;color:var(--text-3)">
    Menampilkan <strong style="color:var(--navy)"><?= $total ?></strong> buku
  </div>
</div>

<!-- Table -->
<div class="table-container">
  <?php if ($total > 0): ?>
  <div style="overflow-x:auto">
    <table id="tabelBuku">
      <thead>
        <tr>
          <th>No</th>
          <th>Kode Buku</th>
          <th>Judul Buku</th>
          <th>Penulis</th>
          <th>Penerbit</th>
          <th>Tahun</th>
          <th>Kategori</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($bk = mysqli_fetch_assoc($buku_list)): ?>
        <tr>
          <td style="color:var(--text-3);font-size:.8rem"><?= $no++ ?></td>
          <td><span style="font-family:monospace;font-size:.8rem;background:var(--cream);padding:3px 8px;border-radius:4px"><?= htmlspecialchars($bk['id_buku']) ?></span></td>
          <td>
            <div style="font-weight:600;color:var(--navy)"><?= htmlspecialchars($bk['judul_buku']) ?></div>
          </td>
          <td style="color:var(--text-2)"><?= htmlspecialchars($bk['penulis']) ?></td>
          <td style="color:var(--text-2)"><?= htmlspecialchars($bk['penerbit']) ?></td>
          <td style="color:var(--text-3)"><?= htmlspecialchars($bk['tahun_terbit']) ?></td>
          <td><span class="badge badge-navy"><?= htmlspecialchars($bk['nama_kategori'] ?? '-') ?></span></td>
          <td>
            <?php $stok = (int)$bk['stok']; ?>
            <span class="badge <?= $stok > 5 ? 'badge-success' : ($stok > 0 ? 'badge-warning' : 'badge-danger') ?>">
              <?= $stok ?> buku
            </span>
          </td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-sm btn-primary" title="Edit"
                onclick="editBuku(<?= htmlspecialchars(json_encode($bk)) ?>)">
                <i class="fa-solid fa-pen"></i>
              </button>
              <button class="btn btn-sm btn-danger" title="Hapus"
                onclick="confirmDelete('buku.php?hapus=<?= urlencode($bk['id_buku']) ?>', '<?= addslashes($bk['judul_buku']) ?>')">
                <i class="fa-solid fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer">
    <span>Total <strong><?= $total ?></strong> buku ditemukan</span>
  </div>
  <?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">📚</div>
    <div class="empty-title">Belum ada data buku</div>
    <div class="empty-desc">Tambahkan buku baru untuk memulai koleksi perpustakaan.</div>
    <button class="btn btn-gold" style="margin-top:16px" data-modal="modalTambahBuku">
      <i class="fa-solid fa-plus"></i> Tambah Buku Pertama
    </button>
  </div>
  <?php endif; ?>
</div>

<!-- MODAL TAMBAH BUKU -->
<div class="modal-overlay" id="modalTambahBuku">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">📚 Tambah Buku Baru</span>
      <button class="modal-close" onclick="closeModal('modalTambahBuku')">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="tambah">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kode Buku <span style="color:var(--danger)">*</span></label>
            <input type="text" name="id_buku" class="form-control" placeholder="Contoh: BK001" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control" placeholder="<?= date('Y') ?>" min="1900" max="<?= date('Y') ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Judul Buku <span style="color:var(--danger)">*</span></label>
          <input type="text" name="judul_buku" class="form-control" placeholder="Masukkan judul buku" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Penulis</label>
            <input type="text" name="penulis" class="form-control" placeholder="Nama penulis">
          </div>
          <div class="form-group">
            <label class="form-label">Penerbit</label>
            <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="id_kategori" class="form-control">
              <option value="">— Pilih Kategori —</option>
              <?php
              mysqli_data_seek($kategori_list, 0);
              while ($k = mysqli_fetch_assoc($kategori_list)):
              ?>
              <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Stok Buku</label>
            <input type="number" name="stok" class="form-control" value="1" min="0">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahBuku')">Batal</button>
        <button type="submit" class="btn btn-gold"><i class="fa-solid fa-save"></i> Simpan Buku</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT BUKU -->
<div class="modal-overlay" id="modalEditBuku">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">✏️ Edit Buku</span>
      <button class="modal-close" onclick="closeModal('modalEditBuku')">✕</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="old_id" id="edit_old_id">
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kode Buku <span style="color:var(--danger)">*</span></label>
            <input type="text" name="id_buku" id="edit_id_buku" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" id="edit_tahun" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Judul Buku <span style="color:var(--danger)">*</span></label>
          <input type="text" name="judul_buku" id="edit_judul" class="form-control" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Penulis</label>
            <input type="text" name="penulis" id="edit_penulis" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Penerbit</label>
            <input type="text" name="penerbit" id="edit_penerbit" class="form-control">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="id_kategori" id="edit_kategori" class="form-control">
              <option value="">— Pilih Kategori —</option>
              <?php
              mysqli_data_seek($kategori_list, 0);
              while ($k = mysqli_fetch_assoc($kategori_list)):
              ?>
              <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" id="edit_stok" class="form-control" min="0">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modalEditBuku')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
function editBuku(data) {
  document.getElementById('edit_old_id').value   = data.id_buku;
  document.getElementById('edit_id_buku').value  = data.id_buku;
  document.getElementById('edit_judul').value    = data.judul_buku;
  document.getElementById('edit_penulis').value  = data.penulis;
  document.getElementById('edit_penerbit').value = data.penerbit;
  document.getElementById('edit_tahun').value    = data.tahun_terbit;
  document.getElementById('edit_stok').value     = data.stok;
  document.getElementById('edit_kategori').value = data.id_kategori;
  openModal('modalEditBuku');
}
</script>

<?php include 'includes/footer.php'; ?>
