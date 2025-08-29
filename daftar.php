<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
</head>
<body>
    <form action="simpan.php" method="post">
        <h1>FORM BUKU TAMU</h1>
        <h2>SMK NEGERI 1 PASURUAN</h2>
        <hr>
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama_tamu" size="20"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat_tamu" size="20"></td>
            </tr>
            <tr>
                <td>No. Telepon</td>
                <td><input type="text" name="notelp_tamu" size="20"></td>
            </tr>
            <tr>
                <td>Pesan</td>
                <td><input type="text" name="pesan_tamu" size="20"></td>
            </tr>
        </table>
        <input type="submit" value="Simpan">
        <input type="reset" value="Reset">
    </form>
</body>
</html>