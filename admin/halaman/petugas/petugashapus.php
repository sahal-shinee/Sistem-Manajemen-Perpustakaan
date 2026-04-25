<?php
    $id=$_GET['idpetugas'];
    
    include "../../../koneksi.php";

    mysqli_query($sambung,"DELETE FROM tb_petugas WHERE id_petugas='$id'");

    header("location:../../index.php?page=petugas");
?>