<div class="form-container">
  <h2>📝 Form Tambah Data Siswa</h2>
  <p>Silakan isi data siswa di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/siswa/siswatambah_aksi.php" method="POST" class="styled-form">
    <div class="form-group">
      <label for="nis">NIS</label>
      <input type="text" id="nis" name="nis" placeholder="Masukkan NIS" required>
    </div>

    <div class="form-group">
      <label for="namasiswa">Nama Siswa</label>
      <input type="text" id="namasiswa" name="namasiswa" placeholder="Masukkan Nama Siswa" required>
    </div>

    <div class="form-group">
        <label for="kelas">Kelas</label>
        <input type="text" id="kelas" name="kelas" placeholder="Masukan Kelas" required>
    </div>

    <div class="form-group">
        <label for="nohp">No HP</label>
        <input type="text" id="nohp" name="nohp" placeholder="Masukkan No HP" required>
    </div>

    <div class="form-actions">
      <button type="submit" name="tomboltambah" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>
