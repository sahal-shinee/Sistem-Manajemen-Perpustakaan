<?php
    $id=$_GET['idsiswa'];
    
    include "../../../koneksi.php";

    mysqli_query($sambung,"DELETE FROM tb_siswa WHERE id_siswa='$id'");

    header("location:../../index.php?page=siswa");
?>