<?php
$conn = mysqli_connect("localhost", "root", "", "m7_pbw_akademik");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>