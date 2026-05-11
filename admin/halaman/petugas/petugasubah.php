<?php
include "../koneksi.php";

$idpetugas =$_GET['idpetugas'];

$sql = "SELECT * FROM tbl_petugas WHERE idpetugas = $idpetugas";
$query = mysqli_query($conn, $sql); 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah petugas</title>
</head>
<body>
    <h3>Edit petugas</h3>
    <form action="halaman/petugas/petugasubah_aksi.php" method="post">
        <?php
        while($row = mysqli_fetch_assoc($query)) {
        ?>
        <form>
        <table>
            <tr>
                <td>Id Petugas</td>
                <td><input type="text" name="idpetugas" hidden value="<?php echo $row['idpetugas']; ?>"></td>
            </tr>
            <tr>
                <td>Nama Petugas</td>
                <td><input type="text" name="namapetugas" value="<?php echo $row['namapetugas']; ?>"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" value="<?php echo $row['username']; ?>"></td>
            </tr>
            <tr>
                <td>Hp</td>
                <td><input type="text" name="hp" value="<?php echo $row['hp']; ?>"></td>
            </tr>
            <tr>
                <td>password</td>
                <td><input type="text" name="password" value="<?php echo $row['password']; ?>"></td>
            </tr>
             <tr>
                <td> confirm password</td>
                <td><input type="text" name="pass"></td>
            </tr>
             <tr>

                <td></td>
                <td><input type="submit" name="Tombolubah" value="Ubah"></td>
            </tr>

        </table>
        <?php
        }
        ?>
    </form>
</body>
</html>