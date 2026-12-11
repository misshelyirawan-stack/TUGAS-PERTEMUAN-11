<?php
    $server = "localhost";
    $user = "root";
    $pass = "";
    $database = "database_baru";
    $conn = mysqli_connect ($server, $user, $pass, $database);
if (!$conn) {
    die ("<script> alert('Gagal koneksi')
            </script>");}
?>