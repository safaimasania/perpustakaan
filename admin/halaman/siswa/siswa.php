<?php
    include "../koneksi.php";

    $query = "SELECT * FROM tbl_siswa";
    $data = mysqli_query($conn, $query);
    
?>
<h3>Data siswa koleksi</h3>

<h5><a href= "index.php?page=siswatambah">[+] Tambah siswa</a></h5>

<table border=1 align="center">
    <tr>
        <th>No</th>
        <th>Nis</th>
        <th>Nama siswa</th>
        <th>kelas</th>
        <th>Alamat</th>
        <th>Hp</th>
        <th>Aksi</th>
    </tr>
    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($data)) {
    echo "<tr>";
    echo "<td> $no </td>";
    echo "<td> $row[nis] </td>";
    echo "<td> $row[namasiswa] </td>";
    echo "<td> $row[kelas] </td>";
    echo "<td> $row[alamat] </td>";
    echo "<td> $row[hp] </td>";
    echo"<td>";
    echo "<a href='../admin/index.php?page=siswaubah&idsiswa=".$row['idsiswa']."'> Edit </a> |";
    echo "<a href='halaman/siswa/siswahapus.php?page=siswahapus&nis=".$row['nis']."'> Hapus </a> ";
    echo "</td>";
    echo "</tr>";
    $no++;

    }
    ?>
</table>