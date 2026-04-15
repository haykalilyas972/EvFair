<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    // CEK NIM SUDAH ADA ATAU BELUM
    $cek = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
    
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('NIM sudah terdaftar!');</script>";
    } else {
        if (strlen($nim) > 13) {
    echo "<script>alert('NIM maksimal 13 karakter!');</script>";
} elseif (strlen($nama) > 100) {
    echo "<script>alert('Nama maksimal 100 karakter!');</script>";
} elseif (strlen($prodi) > 50) {
    echo "<script>alert('Prodi maksimal 50 karakter!');</script>";
} else {
    
}
        mysqli_query($conn, "INSERT INTO mahasiswa (nim, nama, prodi) 
        VALUES ('$nim', '$nama', '$prodi')");
        
        header("Location: index.php");
    }
}
?>

<h2>Tambah Data</h2>

<form method="POST">
    NIM: 
    <input type="text" name="nim" required maxlength="13" required minlength="13">
    <br><br>

    Nama: 
    <input type="text" name="nama" required maxlength="100">
    <br><br>

    Prodi: 
    <input type="text" name="prodi" required maxlength="50">
    <br><br>

    <button type="submit" name="submit">Tambah</button>
</form>