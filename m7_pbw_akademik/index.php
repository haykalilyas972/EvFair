<?php
include 'koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>

<h2>Data Mahasiswa</h2>

<a href="tambah.php">+ Tambah Data Mahasiswa Baru</a><br><br>

<table border="1" cellpadding="10">
<tr>
    <th>NO</th>
    <th>NIM</th>
    <th>Nama</th>
    <th>Prodi</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)) { ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['nim']; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['prodi']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
        <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>