<div class="form-container">
  <h2>📝 Form Tambah Data Pinjam</h2>
  <p>Silakan isi data pinjam di bawah ini dengan benar sebelum menyimpan.</p>

  <form action="../admin/halaman/pinjam/pinjamtambah_aksi.php" method="POST" class="styled-form">
    <div class="form-group">
      <label for="namasiswa">Nama Siswa</label>
      <select name="idsiswa" id="idsiswa" required>
        <option value="">Pilih Siswa</option>
                    <?php
                    $siswa = mysqli_query($sambung, "SELECT id_siswa, nama_siswa FROM tb_siswa ORDER BY nama_siswa ASC");
                    while ($data = mysqli_fetch_array($siswa)) {
                        echo "<option value='$data[id_siswa]'>$data[nama_siswa]</option>";
                    }
                    ?>
      </select>

    </div>

    <div class="form-group">
                <label for="petugas">Petugas:</label>
                <select name="idpetugas" id="idpetugas" required>
                    <option value="">Pilih Petugas</option>
                    <?php
                    $petugas = mysqli_query($sambung, "SELECT id_petugas, nama_petugas FROM tb_petugas ORDER BY nama_petugas ASC");
                    while ($data = mysqli_fetch_array($petugas)) {
                        echo "<option value='$data[id_petugas]'>$data[nama_petugas]</option>";
                    }
                    ?>
                </select>
      </div>

      <div class="form-group">
        <label for="buku">Buku:</label>
        <div id="buku-container">
          <div class="buku-item">
            <select name="buku[]" id="" required>
              <option value="">Pilih Buku</option>
              <?php
              $buku = mysqli_query($sambung, "SELECT * FROM tbl_buku");
              while($tampilbuku=mysqli_fetch_array($buku)) {
                  echo "<option value='".$tampilbuku['id_buku']."'>".$tampilbuku['judul']."</option>"; }

              ?>
            </select>
              <button type="button" onclick="tambahBuku()">
                  Tambah Buku
              </button>
          </div>  
        </div>
      </div>

    <div class="form-group">
      <label for="tanggalpinjam">Tanggal Pinjam</label>
      <input type="date" id="tanggalpinjam" name="tanggalpinjam" placeholder="Masukkan Tanggal Pinjam" required>
    </div>

    <div class="form-actions">
      <button type="submit" name="tomboltambah" class="btn-submit">
        💾 Simpan Data
      </button>
    </div>
  </form>

</div>

<script>
function tambahBuku() {
    let container = document.getElementById("buku-container");

    // buat div baru untuk 1 select + hapus
    let div = document.createElement("div");
    div.className = "buku-item";

    // clone select
    let select = container.querySelector("select").cloneNode(true);
    select.value = ""; // reset pilihan

    // buat tombol hapus
    let btnHapus = document.createElement("button");
    btnHapus.type = "button";
    btnHapus.innerText = "Hapus Buku";
    btnHapus.onclick = function() {
        div.remove();
    };

    // gabungkan
    div.appendChild(select);
    div.appendChild(btnHapus);

    // tambahkan ke container
    container.appendChild(div);
}
</script>
