<div class="content-box">
    <h3 class="content-title">Data Pinjam  Detail</h3>

    <div class="table-wrapper">
        <table id="table-buku" class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Pinjam Detail</th>
                    <th>Judul Buku </th>
                    <th>ID Pinjam</th>
                    <th>Kelola Data</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include "../koneksi.php";
                    $ambildata = mysqli_query($sambung, "SELECT * FROM tb_pinjamandetail 
                                INNER JOIN tbl_buku ON tbl_buku.id_buku=tb_pinjamandetail.id_buku
                                INNER JOIN tb_pinjam ON tb_pinjam.id_pinjam=tb_pinjamandetail.id_pinjam");
                    $nomor = 1;
                    while ($tampildata = mysqli_fetch_array($ambildata)) {
                ?>
                <tr>
                    <td><?php echo $nomor++?></td>
                    <td><?php echo $tampildata['id_pinjamandetail']?></td>
                    <td><?php echo $tampildata['judul']?></td>
                    <td><?php echo $tampildata['id_pinjam']?></td>
                    <td>
                        <a href="index.php?page=pinjamdetailedit&&idpinjamandetail=<?= $tampildata['id_pinjamandetail']?>">Edit</a>
                        <a href="halaman/pinjamdetail/pinjamdetail_hapus.php?idpinjamandetail=<?= $tampildata['id_pinjamandetail']?>
                        "onclick = "return confirm ('Yakin Mau hapus?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script>
$(document).ready(function() {
    $('#table-buku').DataTable();
});
</script>
