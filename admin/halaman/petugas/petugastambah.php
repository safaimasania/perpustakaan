<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="halaman/petugas/petugastambah_aksi.php" method="post">
        <table>
            <tr>
                <td>Nama petugas</td>
                <td><input type="text" name="namapetugas" placeholder="Masukkan namapetugas"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username" placeholder="Masukkan username"></td>
            </tr>
            <tr>
                <td>Hp</td>
                <td><input type="text" name="hp" placeholder="Masukkan hp"></td>
            </tr>
            <tr>
                <td>password</td>
                <td><input type="text" name="password" placeholder="Masukkan password"></td>
            </tr>
            <tr>
                <td>confirm password</td>
                <td><input type="password" name="cpass" placeholder="Masukkan password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="TombolTambah" value="tambah"></td>
            </tr>
        </table>
</body>
</html>