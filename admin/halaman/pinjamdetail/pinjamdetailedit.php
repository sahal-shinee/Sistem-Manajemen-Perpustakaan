<div class="form-container">
    <h2>📝 Form Edit Data Peminjaman Detail</h2>
    <p>Silakan isi data Peminjaman Detail di bawah ini dengan benar sebelum menyimpan.</p>

    <form action="../admin/halaman/pinjamdetail/pinjamdetailedit_aksi.php" method="POST" class="styled-form" >
        
    <?php 
    $id=$_GET['idpinjamandetail'];

    include "../koneksi.php";

    $ambildatapinjamdetail = mysqli_query($sambung, "SELECT * FROM tb_pinjamandetail
                                        INNER JOIN tbl_buku ON tbl_buku.id_buku=tb_pinjamandetail.id_buku 
                                        INNER JOIN tb_pinjam ON tb_pinjam.id_pinjam=tb_pinjamandetail.id_pinjam
                                        WHERE id_pinjamandetail='$id'");
    ?>

    <div class="form-group">
        <label for="idpinjamdetail">ID Peminjaman Detail</label>
        <input type="text" id="idpinjamandetail" name="idpinjamandetail" placeholder="Masukkan ID Peminjaman Detail" required>
    </div>

    <div class="form-group">
        <label for="judulbuku">Judul Buku</label>
        <select name="judulbuku" id="judulbuku">
            <option value="">Pilih Judul Buku</option>
            <?php 
            $buku = mysqli_query($sambung, "SELECT id_buku, judul FROM tbl_buku ORDER BY judul ASC");
            while($data = mysqli_fetch_array($buku)) {
                echo "<option value='$data[id_buku]'>$data[judul]</option>";
            }
            ?>
        </select>

    </div>

    <div class="form-group">
        <label for="idpinjam">ID Pinjam</label>
        <select name="idpinjam" id="idpinjam">
            <option value="">Pilih ID Pinjam</option>
            <?php 
            $pinjam = mysqli_query($sambung, "SELECT id_pinjam FROM tb_pinjam ORDER BY id_pinjam");
            while($data = mysqli_fetch_array($pinjam)) {
                echo "<option value='$data[id_pinjam]'>$data[id_pinjam]</option>";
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