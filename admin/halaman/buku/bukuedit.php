<div class="form-container">
  <h2>📝 Form Edit Data Buku</h2>
  <p>Silakan isi data buku di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/buku/bukuedit_aksi.php" method="POST" class="styled-form">
    <?php
    $id=$_GET["idbuku"];

    include "../koneksi.php";

    $ambildatabuku=mysqli_query($sambung,
                                    "SELECT * FROM tbl_buku 
                                    INNER JOIN tb_penulis ON tb_penulis.id_penulis=tbl_buku.id_penulis
                                    INNER JOIN tb_penerbit ON tb_penerbit.id_penerbit=tbl_buku.id_penerbit
                                    WHERE id_buku='$id'
                                    ");
    ?>


    <div class="form-group">
      <label for="id_buku">ID Buku</label>
      <input type="text" id="idbuku" name="idbuku" placeholder="Masukkan ID Buku" required>
    </div>

    <div class="form-group">
      <label for="kodebuku">Kode Buku</label>
      <input type="text" id="kodebuku" name="kodebuku" placeholder="Masukkan Kode Buku" required>
    </div>

    <div class="form-group">
      <label for="judulbuku">Judul Buku</label>
      <input type="text" id="judulbuku" name="judulbuku" placeholder="Masukkan Judul Buku" required>
    </div>
    
    <div class="form-group">
      <label for="penulis">Nama Penulis</label>
      <select name="penulis" id="penulis" required>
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
      <select name="penerbit" id="penerbit" required>
        <option value="">Pilih Penerbit</option>
                    <?php
                    $penerbit = mysqli_query($sambung, "SELECT id_penerbit, nama_penerbit FROM tb_penerbit ORDER BY nama_penerbit ASC");
                    while ($data = mysqli_fetch_array($penerbit)) {
                        echo "<option value='$data[id_penerbit]'>$data[nama_penerbit]</option>";
                    }
                    ?>
      </select>

    </div>

    <div class="form-actions">
      <button type="submit" name="tomboledit" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>
