<?php
    include "../../../koneksi.php";

    if(isset($_POST["tomboledit"]))
    {
        $a  = $_POST["idpenulis"];
        $b  = $_POST["namapenulis"];

        mysqli_query($sambung,"UPDATE tb_penulis SET nama_penulis='$b' WHERE id_penulis='$a'");
    }

    header("location:../../index.php?page=penulis");
?>