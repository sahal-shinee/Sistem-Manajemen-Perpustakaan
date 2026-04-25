<div class="form-container">
  <h2>📝 Form Tambah Data Penerbit</h2>
  <p>Silakan isi data penerbit di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/penerbit/penerbittambah_aksi.php" method="POST" class="styled-form">
    <div class="form-group">
      <label for="namapenerbit">Nama Penerbit</label>
      <input type="text" id="namapenerbit" name="namapenerbit" placeholder="Masukkan Nama Penerbit" required>
    </div>

    <div class="form-group">
      <label for="kota">Kota</label>
      <input type="text" id="kota" name="kota" placeholder="Masukkan Nama Kota" required>
    </div>

    <div class="form-actions">
      <button type="submit" name="tomboltambah" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>
