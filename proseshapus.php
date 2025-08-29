<?php
include 'session_check.php';
$id = $_GET['id'];
echo "<script>
    let konfirmasi = confirm('Apakah Anda yakin ingin menghapus data ini?');
    if (konfirmasi) {
        window.location = 'hapus.php?id=$id';
    } else {
        window.location = 'tampil.php';
    }
</script>";
?>