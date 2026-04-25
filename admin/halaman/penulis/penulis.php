<div class="content-box">
    <h3 class="content-title">Data Penulis</h3>

    <div class="table-wrapper">
        <table id="table-buku" class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Penulis</th>
                    <th>Nama Penulis</th>
                    <th>Kelola Data</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include "../koneksi.php";
                    $no = 1;
                    $data = mysqli_query($sambung, "SELECT * FROM tb_penulis");
                    while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['id_penulis']; ?></td>
                    <td><?= $d['nama_penulis']; ?></td>
                    <td>
                        <a href="index.php?page=penulisedit&&idpenulis=<?= $d['id_penulis']; ?>">Edit</a>
                        <a href="halaman/penulis/penulishapus.php?idpenulis=<?= $d['id_penulis']; ?>" onclick="return confirm('Yakin Mau Hapus?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <div class="action-section">
        <div class="separator"></div>
        <h4>Kelola Data Penulis</h4>
        <a href="index.php?page=tambahpenulis" class="add-btn">+ Tambah Penulis</a>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#table-buku').DataTable();
});
</script>
