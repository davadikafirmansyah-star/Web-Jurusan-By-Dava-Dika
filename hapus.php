<?php
include 'session_check.php';
$id = $_GET['id'];
$conn = mysqli_connect("localhost", "root", "", "db_buku_tamu");

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

$sql = "DELETE FROM buku_tamu WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='tampil.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>