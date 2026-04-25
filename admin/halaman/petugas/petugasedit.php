<div class="form-container">
  <h2>📝 Form Edit Data Petugas</h2>
  <p>Silakan isi data petugas di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/petugas/petugasedit_aksi.php" method="POST" class="styled-form">
    <?php
    $id=$_GET["idpetugas"];

    include "../koneksi.php";

    $ambildatapetugas=mysqli_query($sambung,
                                    "SELECT * FROM tb_petugas WHERE id_petugas='$id'");

    ?>

    <div class="form-group">
      <label for="idpetugas">ID Petugas</label>
      <input type="text" id="idpetugas" name="idpetugas" placeholder="Masukkan ID Petugas" required>
    </div>

    <div class="form-group">
      <label for="nip">NIP</label>
      <input type="text" id="nip" name="nip" placeholder="Masukkan NIP Petugas" required>
    </div>

    <div class="form-group">
      <label for="namapetugas">Nama Petugas</label>
      <input type="text" id="namapetugas" name="namapetugas" placeholder="Masukkan Nama Petugas" required>
    </div>

    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Masukkan Username Petugas" required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="text" id="password" name="password" placeholder="Masukkan Password" required>
    </div>

    <div class="form-actions">
      <button type="submit" name="tomboledit" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>
