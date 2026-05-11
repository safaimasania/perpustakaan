<?php
include "../koneksi.php";
$query_petugas = "SELECT * FROM tbl_petugas WHERE username ='" . $_SESSION['username'] . "' LIMIT 1";
$query_siswa = "SELECT * FROM tbl_siswa";
$query_buku = "SELECT * FROM tbl_buku";

$data_petugas = mysqli_query($conn, $query_petugas);
$data_siswa = mysqli_query($conn, $query_siswa);
$data_buku = mysqli_query($conn, $query_buku);

$data = mysqli_fetch_assoc($data_petugas);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman</title>
</head>
<body>
    <form action="halaman/pinjam/pinjamtambah_aksi.php" method="post">
        <table>
                <td><input type="text" name="petugas" hidden value="<?php echo $data['idpetugas']; ?>"></td>
            <tr>
                <td>Nama Petugas</td>
                <td><input readonly type="text" value="<?php echo $data['namapetugas']; ?>"></td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                
                <td>
                    <select name="idsiswa">
                        <option value="">Pilih Siswa</option>
                        <?php
                        while ($row_siswa = mysqli_fetch_assoc($data_siswa)) {
                            echo "<option value='" . $row_siswa['idsiswa'] . "'>" . $row_siswa['namasiswa'] . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Judul Buku</td>
                <td>
                    <select name="idbuku">
                        <option value="">Pilih Buku</option>
                        <?php
                        while ($row_buku = mysqli_fetch_assoc($data_buku)) {
                            echo "<option value='" . $row_buku['idbuku'] . "'>" . $row_buku['judul'] . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
                <td></td>
                <td><input type="submit" name="TombolTambah" value="tambah"></td>
            </tr>
        </table>
</body>
</html>