<div class="form-container">
    <h2>📝 Form Edit Data Peminjaman</h2>
    <p>Silakan isi data Peminjaman di bawah ini dengan benar sebelum menyimpan.</p>

    <form action="../admin/halaman/pinjam/pinjamedit_aksi.php" method="POST" class="styled-form">

    <?php 
    $id=$_GET['idpinjam'];

    include "../koneksi.php";

    $ambildatapinjam = mysqli_query($sambung, 
                                    "SELECT  * FROM tb_pinjam
                                    INNER JOIN tb_siswa ON tb_siswa.id_siswa=tb_pinjam.id_siswa
                                    INNER JOIN tb_petugas ON tb_petugas.id_petugas=tb_pinjam.id_petugas
                                    WHERE id_pinjam='$id'");
    ?>

    <div class="form-group">
        <label for="idpinjam">ID Peminjaman</label>
        <input type="text" id="idpinjam" name="idpinjam" placeholder="Masukkan ID Peminjaman" required >
    </div>

    <div class="form-group">
        <label for="namasiswa">Nama Siswa</label>
        <select name="namasiswa" id="namasiswa" required>
            <option value="">Pilih Siswa</option>
                        <?php
                        $siswa = mysqli_query($sambung, "SELECT id_siswa, nama_siswa FROM tb_siswa ORDER BY nama_siswa ASC");
                        while ($data = mysqli_fetch_array($siswa)) {
                            echo "<option value= '$data[id_siswa]'>$data[nama_siswa]</option>";
                        }

                        ?>

        </select>

    </div>

    <div class="form-group">
        <label for="namapetugas">Nama Petugas</label>
        <select name="namapetugas" id="namapetugas">
            <option value="">Pilih Petugas</option>
            <?php
            $petugas = mysqli_query($sambung, "SELECT id_petugas, nama_petugas FROM tb_petugas ORDER BY nama_petugas ASC");
            while ($data = mysqli_fetch_array($petugas)) {
                echo "<option value = '$data[id_petugas]'>$data[nama_petugas]</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="waktupinjam">Waktu Peminjaman</label>
        <input type="date" name="waktupinjam" id="waktupinjam" placeholder="Masukkan Waktu Pinjam" required>
    </div>

    <div class="form-actions">
        <button type="submit" name="tomboledit" class="btn-submit">
            💾 Simpan Data 
        </button>
    </div>

    </form>

</div>