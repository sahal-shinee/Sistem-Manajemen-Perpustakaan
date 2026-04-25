<?php
    $id=$_GET['idpenerbit'];
    
    include "../../../koneksi.php";

    mysqli_query($sambung,"DELETE FROM tb_penerbit WHERE id_penerbit='$id'");

    header("location:../../index.php?page=penerbit");
?>