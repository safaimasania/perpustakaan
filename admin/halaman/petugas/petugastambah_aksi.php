<?php
include '../../../koneksi.php';
if (isset($_POST['TombolTambah'])) {
    $namapetugas = $_POST['namapetugas'];
    $username = $_POST['username'];
    $hp = $_POST['hp'];
    $password = $_POST['password'];
    $password = $_POST['cpass'];

    if ($password !=$password){
        echo "<script>alert('Password tidak cocok!');</script>";
        header('Location: ../../index.php?page=petugastambah');
        exit();
    }

    $sql = "INSERT INTO tbl_petugas (namapetugas, username, hp, password)
    VALUE ('$namapetugas', '$username', '$hp', '$password')";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('Data berhasil disimpan!');</script>";
        header('Location: ../../index.php?page=petugas');
    } else {
        echo "<script>alert('Data gagal disimpan!');</script>";
        header('Location: ../../index.php?page=petugastambah');
    }   
}

?>