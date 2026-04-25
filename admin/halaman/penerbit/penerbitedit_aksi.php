<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboledit"]))
    {
        $a  = $_POST["idpenerbit"];
        $b  = $_POST["namapenerbit"];
        $c  = $_POST["kota"];

        mysqli_query($sambung,"UPDATE tb_penerbit SET nama_penerbit='$b',kota='$c' WHERE id_penerbit='$a'");
    }

    header("location:../../index.php?page=penerbit");
?>