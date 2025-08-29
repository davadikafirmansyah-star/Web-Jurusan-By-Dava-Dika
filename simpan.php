<?php
$conn = mysqli_connect("localhost", "root", "", "db_buku_tamu");

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

$nama = $_POST['nama_tamu'];
$alamat = $_POST['alamat_tamu'];
$telp = $_POST['notelp_tamu'];
$pesan = $_POST['pesan_tamu'];
$tanggal = date('Y-m-d H:i:s');

$sql = "INSERT INTO buku_tamu (nama_tamu, alamat_tamu, notelp_tamu, pesan_tamu, tanggal_bertamu) 
        VALUES ('$nama', '$alamat', '$telp', '$pesan', '$tanggal')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Data berhasil disimpan!'); window.location='tampil.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>