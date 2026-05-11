<?php
include "../koneksi.php";

$idpinjam = isset($_GET['idpinjam']) ? (int) $_GET['idpinjam'] : 0;

$sql = "SELECT * FROM tbl_peminjam WHERE idpinjam = $idpinjam";
$query = mysqli_query($conn, $sql);

$query_petugas = "SELECT * FROM tbl_petugas";
$query_siswa = "SELECT * FROM tbl_siswa";
$query_buku = "SELECT * FROM tbl_buku";

$data_petugas = mysqli_query($conn, $query_petugas);
$data_siswa = mysqli_query($conn, $query_siswa);
$data_buku = mysqli_query($conn, $query_buku);

$row = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah pinjam</title>
</head>
<body>
    <h3>Edit pinjam</h3>
    <?php if ($row): ?>
    <form action="halaman/pinjam/pinjamubah_aksi.php" method="post">
        <input type="hidden" name="idpinjam" value="<?php echo $row['idpinjam']; ?>">
        <table>
            <tr>
                <td>Petugas</td>
                <td>
                    <select name="idpetugas" required>
                        <option value="">Pilih Petugas</option>
                        <?php while ($petugas = mysqli_fetch_assoc($data_petugas)): ?>
                            <option value="<?php echo $petugas['idpetugas']; ?>" <?php echo ($petugas['idpetugas'] == $row['idpetugas']) ? 'selected' : ''; ?>><?php echo $petugas['namapetugas']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Siswa</td>
                <td>
                    <select name="idsiswa" required>
                        <option value="">Pilih Siswa</option>
                        <?php while ($siswa = mysqli_fetch_assoc($data_siswa)): ?>
                            <option value="<?php echo $siswa['idsiswa']; ?>" <?php echo ($siswa['idsiswa'] == $row['idsiswa']) ? 'selected' : ''; ?>><?php echo $siswa['namasiswa']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Buku</td>
                <td>
                    <select name="idbuku" required>
                        <option value="">Pilih Buku</option>
                        <?php while ($buku = mysqli_fetch_assoc($data_buku)): ?>
                            <option value="<?php echo $buku['idbuku']; ?>" <?php echo ($buku['idbuku'] == $row['idbuku']) ? 'selected' : ''; ?>><?php echo $buku['judul']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="TombolUbah" value="Ubah"></td>
            </tr>
        </table>
    </form>
    <?php else: ?>
        <p>Rekam pinjam tidak ditemukan.</p>
    <?php endif; ?>
</body>
</html>