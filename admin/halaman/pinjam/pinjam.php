<?php
    include "../koneksi.php";

    // $query = "SELECT * FROM tbl_peminjam";
    $query = "SELECT tbl_peminjam.*, tbl_petugas.namapetugas AS petugas_nama, tbl_siswa.namasiswa AS siswa_nama, tbl_buku.judul AS buku_judul
    FROM tbl_peminjam
    LEFT JOIN tbl_petugas ON tbl_petugas.idpetugas = tbl_peminjam.idpetugas
    LEFT JOIN tbl_siswa ON tbl_siswa.idsiswa = tbl_peminjam.idsiswa
    LEFT JOIN tbl_buku ON tbl_buku.idbuku = tbl_peminjam.idbuku";

    $data = mysqli_query($conn, $query);
    
?>
<h3>Data Peminjaman</h3>

<h5><a href= "index.php?page=pinjamtambah">[+] Tambah Peminjaman</a></h5>

<table border=1 align="center">
    <tr>
        <th>No</th>
        <th>Siswa</th>
        <th>Petugas</th>
        <th>Buku</th>
        <th>Aksi</th>
        
    </tr>
    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($data)) {
    echo "<tr>";
    echo "<td> $no </td>";
    echo "<td>" . $row['siswa_nama'] . "</td>";
    echo "<td> " . $row['petugas_nama'] . " </td>";
    echo "<td> " . $row['buku_judul'] . " </td>";
    echo"<td>";
    echo "<a href='../admin/index.php?page=pinjamubah&idpinjam=".$row['idpinjam']."'> Edit </a> |";
    echo "<a href='halaman/pinjam/pinjamhapus.php?idpinjam=".$row['idpinjam']."'> Hapus </a> ";
    echo "</td>";
    echo "</tr>";
    $no++;

    }
    ?>
</table>