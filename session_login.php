<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "db_buku_tamu");

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username='$username'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['username'] = $username;
        header("Location: tampil.php");
    } else {
        echo "<script>alert('Password salah!'); window.location='session_login.html';</script>";
    }
} else {
    echo "<script>alert('Username tidak ditemukan!'); window.location='session_login.html';</script>";
}

mysqli_close($conn);
?>