<div class="form-container">
  <h2>📝 Form Tambah Data Buku</h2>
  <p>Silakan isi data buku di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/buku/bukutambah_aksi.php" method="POST" class="styled-form">
    <div class="form-group">
      <label for="kodebuku">Kode Buku</label>
      <input type="text" id="kodebuku" name="kodebuku" placeholder="Masukkan Kode Buku" required>
    </div>

    <div class="form-group">
      <label for="judul">Judul Buku</label>
      <input type="text" id="judul" name="judul" placeholder="Masukkan Judul Buku" required>
    </div>

   <div class="form-group">
      <label for="namapenulis">Nama Penulis</label>
      <select name="idpenulis" id="idpenulis" required>
        <option value="">Pilih Penulis</option>
                    <?php
                    $penulis = mysqli_query($sambung, "SELECT id_penulis, nama_penulis FROM tb_penulis ORDER BY nama_penulis ASC");
                    while ($data = mysqli_fetch_array($penulis)) {
                        echo "<option value='$data[id_penulis]'>$data[nama_penulis]</option>";
                    }
                    ?>
      </select>

    </div>

    <div class="form-group">
                <label for="penerbit">Nama Penerbit</label>
                <select name="idpenerbit" id="idpenerbit" required>
                    <option value="">Pilih Petugas</option>
                    <?php
                    $penerbit = mysqli_query($sambung, "SELECT id_penerbit, nama_penerbit FROM tb_penerbit ORDER BY nama_penerbit ASC");
                    while ($data = mysqli_fetch_array($penerbit)) {
                        echo "<option value='$data[id_penerbit]'>$data[nama_penerbit]</option>";
                    }
                    ?>
                </select>
      </div>

    <div class="form-actions">
      <button type="submit" name="tomboltambah" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>
