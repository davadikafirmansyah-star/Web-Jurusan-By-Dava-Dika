<?php
$conn = mysqli_connect("localhost", "root", "", "db_buku_tamu");

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (username, password) VALUES ('$username', '$password')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Registrasi berhasil!'); window.location='session_login.html';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>