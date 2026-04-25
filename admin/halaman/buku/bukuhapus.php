<?php
    $id=$_GET['idbuku'];
    
    include "../../../koneksi.php";

    mysqli_query($sambung,"DELETE FROM tbl_buku WHERE id_buku='$id'");

    header("location:../../index.php?page=buku");
?>