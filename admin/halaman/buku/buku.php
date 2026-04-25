<div class="content-box">
    <h3 class="content-title">Data Buku</h3>

    <div class="table-wrapper">
        <table id="table-buku" class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Buku</th>  
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Nama Penulis</th>
                    <th>Nama penerbit</th>
                    <th>Kelola Data</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include "../koneksi.php";
                    $ambildata = mysqli_query($sambung, "SELECT * FROM tbl_buku  
                                INNER JOIN tb_penerbit ON tb_penerbit.id_penerbit=tbl_buku.id_penerbit
                                INNER JOIN tb_penulis ON tb_penulis.id_penulis=tbl_buku.id_penulis");
                    $nomor = 1;
                    while ($tampildata = mysqli_fetch_array($ambildata)) {
                ?>
                <tr>
                    <td><?php echo $nomor++?></td>
                    <td><?php echo $tampildata['id_buku']?></td>
                    <td><?php echo $tampildata['kode_buku']?></td>
                    <td><?php echo $tampildata['judul']?></td>    
                    <td><?php echo $tampildata['nama_penulis']?></td>
                    <td><?php echo $tampildata['nama_penerbit']?></td>
                    <td>
                        <a href="index.php?page=bukuedit&&idbuku=<?php echo $tampildata['id_buku']?>">Edit</a>

                        <a href="halaman/buku/bukuhapus.php?idbuku=<?php echo $tampildata['id_buku']?>"onclick = "return confirm('Yakin Mau Hapus?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Bagian kelola data penerbit -->
    <div class="action-section">
        <div class="separator"></div>
        <h4>Kelola Data Buku</h4>
        <a href="index.php?page=tambahbuku" class="add-btn">+ Tambah Buku</a>
    </div>

</div>

<script>
$(document).ready(function() {
    $('#table-buku').DataTable();
});
</script>
