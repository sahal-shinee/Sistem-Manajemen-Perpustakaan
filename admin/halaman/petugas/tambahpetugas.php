<div class="form-container">
  <h2>📝 Form Tambah Data Petugas</h2>
  <p>Silakan isi data petugas di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/petugas/petugastambah_aksi.php" method="POST" class="styled-form">
    <div class="form-group">
      <label for="nip">NIP</label>
      <input type="text" id="nip" name="nip" placeholder="Masukkan NIP" required>
    </div>

    <div class="form-group">
      <label for="namapetugas">Nama Petugas</label>
      <input type="text" id="namapetugas" name="namapetugas" placeholder="Masukkan Nama Petugas" required>
    </div>

    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Masukan Username" required>
    </div>

    <div class="form-group">
        <label for="Password">Password</label>
        <input type="text" id="password" name="password" placeholder="Masukkan password" required>
    </div>

    <div class="form-actions">
      <button type="submit" name="tomboltambah" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>
