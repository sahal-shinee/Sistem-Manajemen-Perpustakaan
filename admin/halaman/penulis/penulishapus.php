<?php
    $id=$_GET['idpenulis'];
    
    include "../../../koneksi.php";

    mysqli_query($sambung,"DELETE FROM tb_penulis WHERE id_penulis='$id'");

    header("location:../../index.php?page=penulis");
?>