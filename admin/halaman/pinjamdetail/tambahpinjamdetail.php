<div class="form-container">
  <h2>📝 Form Tambah Data Pinjam Detail</h2>
  <p>Silakan isi data pinjam detail di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/pinjamdetail/pinjamdetail_aksi.php" method="POST" class="styled-form">
    <div class="form-group">
      <label for="judul">Judul Buku</label>
      <select name="judul" id="judul" required>
        <option value="">Pilih Judul Buku</option>
                    <?php
                    $buku = mysqli_query($sambung, "SELECT id_buku, judul FROM tbl_buku ORDER BY judul ASC");
                    while ($data = mysqli_fetch_array($buku)) {
                        echo "<option value='$data[id_buku]'>$data[judul]</option>";
                    }
                    ?>
      </select>

    </div>

    <div class="form-group">
                <label for="idpinjam">ID Pinjam</label>
                <select name="idpinjam" id="idpinjam" required>
                    <option value="">Pilih ID Pinjam</option>
                    <?php
                    $pinjam = mysqli_query($sambung, "SELECT id_pinjam FROM tb_pinjam ORDER BY id_pinjam ASC");
                    while ($data = mysqli_fetch_array($pinjam)) {
                        echo "<option value='$data[id_pinjam]'>$data[id_pinjam]</option>";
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
