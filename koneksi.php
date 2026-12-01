<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "pengaduan_sekolah");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>