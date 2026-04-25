<div class="form-container">
  <h2>📝 Form Edit Data Penulis</h2>
  <p>Silakan isi data penulis di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/penulis/penulisedit_aksi.php" method="POST" class="styled-form">
    <?php
    $id=$_GET["idpenulis"];

    include "../koneksi.php";

    $ambildatapenerbit=mysqli_query($sambung,
                                    "SELECT * FROM tb_penulis WHERE id_penulis='$id'");

    ?>

    <div class="form-group">
      <label for="idpenulis">ID Penulis</label>
      <input type="text" id="idpenulis" name="idpenulis" placeholder="Masukkan ID Penulis" required>
    </div>

    <div class="form-group">
      <label for="namapenulis">Nama Penulis</label>
      <input type="text" id="namapenulis" name="namapenulis" placeholder="Masukkan Nama Penulis" required>
    </div>

    <div class="form-actions">
      <button type="submit" name="tomboledit" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>
