<div class="content-box">
    <h3 class="content-title">Data Peminjaman</h3>

    <div class="table-wrapper">
        <table id="table-buku" class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Pinjam</th>
                    <th>Nama Siswa</th>
                    <th>Nama Petugas</th>
                    <th>Tanggal Pinjam</th>
                    <th>Kelola Data</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include "../koneksi.php";
                    $ambildata = mysqli_query($sambung, "SELECT * FROM tb_pinjam  
                                INNER JOIN tb_siswa ON tb_siswa.id_siswa=tb_pinjam.id_siswa
                                INNER JOIN tb_petugas ON tb_petugas.id_petugas=tb_pinjam.id_petugas");
                    $nomor = 1;
                    while ($tampildata = mysqli_fetch_array($ambildata)) {
                        $idpinjam = $tampildata['id_pinjam'];

                        // ambil semua buku untuk pinjaman ini 
                        $ambildata_pinjam = mysqli_query($sambung, "SELECT 
                                                        tb_pinjamandetail.id_pinjamandetail,
                                                        tbl_buku.judul
                                                        FROM tb_pinjamandetail INNER JOIN tbl_buku ON 
                                                        tb_pinjamandetail.id_buku = tbl_buku.id_buku
                                                        WHERE tb_pinjamandetail.id_pinjam = '$idpinjam'");

                                                        $rowspan = mysqli_num_rows($ambildata_pinjam);
                                                        $firstRow = true;

                                                        while($datapinjam = 
                                                        mysqli_fetch_array($ambildata_pinjam)) 

                ?>
                <tr>
                    <td><?php echo $nomor++?></td>
                    <td><?php echo $tampildata['id_pinjam']?></td>
                    <td><?php echo $tampildata['nama_siswa']?></td>
                    <td><?php echo $tampildata['nama_petugas']?></td>
                    <td><?php echo $tampildata['waktu_pinjam']?></td>
                    <td>
                        <a href="index.php?page=pinjamedit&&idpinjam=<?= $tampildata['id_pinjam']?>">Edit</a>
                        <a href="halaman/pinjam/pinjamhapus.php?idpinjam=<?= $tampildata['id_pinjam']?>" onclick="return confirm ('Yakin Mau Hapus?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Bagian kelola data pinjam -->
    <div class="action-section">
        <div class="separator"></div>
        <h4>Kelola Data Peminjaman</h4>
        <a href="index.php?page=tambahpinjam" class="add-btn">+ Tambah Peminjaman</a>
    </div>

    <div class="action-section">
        <div class="separator"></div>
        <h4>Data Peminjaman Detail</h4>
        <a href="index.php?page=pinjamdetail" class="add-btn"> Lihat Data</a>
    </div>

</div>

<script>
$(document).ready(function() {
    $('#table-buku').DataTable();
});
</script>

