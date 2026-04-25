<div class="form-container">
  <h2>📝 Form Edit Data Siswa</h2>
  <p>Silakan isi data siswa di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/siswa/siswaedit_aksi.php" method="POST" class="styled-form">
    <?php
    $id=$_GET["idsiswa"];

    include "../koneksi.php";

    $ambildatasiswa=mysqli_query($sambung,
                                    "SELECT * FROM tb_siswa WHERE id_siswa='$id'");

    ?>

    <div class="form-group">
      <label for="idsiswa">ID Siswa</label>
      <input type="text" id="idsiswa" name="idsiswa" placeholder="Masukkan ID siswa" required>
    </div>

    <div class="form-group">
      <label for="nip">NIS</label>
      <input type="text" id="nis" name="nis" placeholder="Masukkan NIS siswa" required>
    </div>

    <div class="form-group">
      <label for="namasiswa">Nama siswa</label>
      <input type="text" id="namasiswa" name="namasiswa" placeholder="Masukkan Nama siswa" required>
    </div>

    <div class="form-group">
      <label for="kelas">Kelas</label>
      <input type="text" id="kelas" name="kelas" placeholder="Masukkan Kelas siswa" required>
    </div>

    <div class="form-group">
      <label for="nohp">No HP</label>
      <input type="text" id="nohp" name="nohp" placeholder="Masukkan No HP" required>
    </div>

    <div class="form-actions">
      <button type="submit" name="tomboledit" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>
