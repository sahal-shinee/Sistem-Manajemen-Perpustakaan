<?php
    $id=$_GET['idpinjamandetail'];
    
    include "../../../koneksi.php";

    mysqli_query($sambung,"DELETE FROM tb_pinjamandetail WHERE id_pinjamandetail='$id'");

    header("location:../../index.php?page=pinjamdetail");
?>