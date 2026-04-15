<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    // CEK NIM, KECUALI DATA SENDIRI
    $cek = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim' AND id != $id");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('NIM sudah digunakan oleh data lain!');</script>";
    } else {
        if (strlen($nim) > 13) {
    echo "<script>alert('NIM maksimal 13 karakter!');</script>";
} elseif (strlen($nama) > 100) {
    echo "<script>alert('Nama maksimal 100 karakter!');</script>";
} elseif (strlen($prodi) > 50) {
    echo "<script>alert('Prodi maksimal 50 karakter!');</script>";
} else {
    // lanjut update
}
        mysqli_query($conn, "UPDATE mahasiswa SET 
            nim='$nim',
            nama='$nama',
            prodi='$prodi'
            WHERE id=$id
        ");

        header("Location: index.php");
    }
}
?>

<h2>Edit Data</h2>

<form method="POST">
    NIM: 
    <input type="text" name="nim" value="<?= $row['nim']; ?>" required maxlength="13" required minlength="13">
    <br><br>

    Nama: 
    <input type="text" name="nama" value="<?= $row['nama']; ?>" required maxlength="100">
    <br><br>

    Prodi: 
    <input type="text" name="prodi" value="<?= $row['prodi']; ?>" required maxlength="50">
    <br><br>

    <button type="submit" name="submit">Update</button>
</form>