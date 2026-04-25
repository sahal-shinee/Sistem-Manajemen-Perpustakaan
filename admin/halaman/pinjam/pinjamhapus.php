<?php
    $id=$_GET['idpinjam'];
    
    include "../../../koneksi.php";

    mysqli_query($sambung,"DELETE FROM tb_pinjam WHERE id_pinjam='$id'");

    header("location:../../index.php?page=pinjam");
?>