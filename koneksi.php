<?php
    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "perpuspplg1";

    $conn = mysqli_connect($server, $username, $password, $database);
    if (!$conn) {
        echo "KONEKSI GAGAL SAYYY...!!!!";
    }
?>