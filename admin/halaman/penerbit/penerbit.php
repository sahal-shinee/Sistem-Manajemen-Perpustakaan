<div class="content-box">
    <h3 class="content-title">Data Penerbit</h3>

    <!-- Tabel data penerbit -->
    <div class="table-wrapper">
        <table id="table-buku" class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Penerbit</th>
                    <th>Nama Penerbit</th>
                    <th>Kota</th>
                    <th>Kelola Data</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include "../koneksi.php";
                    $ambildata = mysqli_query($sambung, "SELECT * FROM tb_penerbit");
                    $nomor = 1;
                    while ($tampildata = mysqli_fetch_array($ambildata)) {
                ?>
                <tr>
                    <td><?php echo $nomor++ ?></td>
                    <td><?php echo $tampildata['id_penerbit'] ?></td>
                    <td><?php echo $tampildata['nama_penerbit'] ?></td>
                    <td><?php echo $tampildata['kota'] ?></td>
                    <td>

                        <a href="index.php?page=penerbitedit&&idpenerbit=<?php echo $tampildata['id_penerbit']?>">Edit</a>

                        <a href="halaman/penerbit/penerbithapus.php?idpenerbit=<?php echo $tampildata['id_penerbit']?>"onclick = "return confirm('Yakin Mau Hapus?')">Delete</a>

                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Bagian kelola data penerbit -->
    <div class="action-section">
        <div class="separator"></div>
        <h4>Kelola Data Penerbit</h4>
        <a href="index.php?page=tambahpenerbit" class="add-btn">+ Tambah Penerbit</a>
    </div>

</div>

<script>
$(document).ready(function() {
    $('#table-buku').DataTable();
});
</script>
