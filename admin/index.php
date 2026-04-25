<?php
session_start();
header("Cache-Control: no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
    <!-- CSS utama -->
    <link rel="stylesheet" type="text/css" href="../css/style.css">

    <!-- CSS bawaan DataTables -->
    <link rel="stylesheet" type="text/css" href="../js/DataTables/datatables.min.css">

    <!-- jQuery dulu -->
    <script type="text/javascript" src="../js/jquery-3.7.1.min.js"></script>

    <!-- Baru plugin DataTables -->
    <script type="text/javascript" src="../js/DataTables/datatables.min.js"></script>
    
</head>
<body>

    <div>

        <?php
            include "template/header.php";
            include "template/menu.php";
            include "template/sidebar.php";
            include "template/content.php";
            include "template/footer.php";

        ?>

    </div>
    
</body>
</html>