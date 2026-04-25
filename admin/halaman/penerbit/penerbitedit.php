<div class="form-container">
  <h2>📝 Form Edit Data Penerbit</h2>
  <p>Silakan isi data penerbit di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/penerbit/penerbitedit_aksi.php" method="POST" class="styled-form">
    <?php
    $id=$_GET["idpenerbit"];

    include "../koneksi.php";

    $ambildatapenerbit=mysqli_query($sambung,
                                    "SELECT * FROM tb_penerbit WHERE id_penerbit='$id'");

    ?>

    <div class="form-group">
      <label for="id_buku">ID Penerbit</label>
      <input type="text" id="idpenerbit" name="idpenerbit" placeholder="Masukkan ID Penerbit" required>
    </div>

    <div class="form-group">
      <label for="namapenerbit">Nama Penerbit</label>
      <input type="text" id="namapenerbit" name="namapenerbit" placeholder="Masukkan Nama Penerbit" required>
    </div>

    <div class="form-group">
      <label for="Kota">Kota</label>
      <input type="text" id="kota" name="kota" placeholder="Masukkan Nama Kota" required>
    </div>

    <div class="form-actions">
      <button type="submit" name="tomboledit" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>
