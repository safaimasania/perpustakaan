<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="halaman/buku/bukutambah_aksi.php" method="post">
        <table>
            <tr>
                <td>id buku</td>
                <td><input type="text" name="idbuku" placeholder="Masukkan ID Buku"></td>
            </tr>
            <tr>
                <td>Judul</td>
                <td><input type="text" name="judul" placeholder="Masukkan Judul Buku"></td>
            </tr>
            <tr>
                <td>Pengarang</td>
                <td><input type="text" name="pengarang" placeholder="Masukkan Pengarang"></td>
            </tr>
            <tr>
                <td>Penerbit</td>
                <td><input type="text" name="penerbit" placeholder="Masukkan Penerbit"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tomboltambah" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body>
</html>