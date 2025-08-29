<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tamu</title>
</head>
<body>
    <h1>DAFTAR TAMU</h1>
    <h2>SMK NEGERI 1 KOTA PASURUAN</h2>
    <hr>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Tamu</th>
            <th>Alamat</th>
            <th>No. Telepon</th>
            <th>Pesan Tamu</th>
            <th>Tanggal Bertamu</th>
            <th>Aksi</th>
        </tr>
        <?php
        $conn = mysqli_connect("localhost", "root", "", "db_buku_tamu");

        if (!$conn) {
            die("Koneksi Gagal: " . mysqli_connect_error());
        }

        $sql = "SELECT * FROM buku_tamu ORDER BY tanggal_bertamu DESC";
        $hasil = mysqli_query($conn, $sql);

        if (mysqli_num_rows($hasil) > 0) {
            $n = 1;
            while ($row = mysqli_fetch_assoc($hasil)) {
                echo "<tr>
                        <td>{$n}</td>
                        <td>{$row['nama_tamu']}</td>
                        <td>{$row['alamat_tamu']}</td>
                        <td>{$row['notelp_tamu']}</td>
                        <td>{$row['pesan_tamu']}</td>
                        <td>{$row['tanggal_bertamu']}</td>
                        <td><a href='hapus.php?id={$row['id']}'>Hapus</a></td>
                      </tr>";
                $n++;
            }
        } else {
            echo "<tr><td colspan='7'><center>Tidak Ada Data</center></td></tr>";
        }

        mysqli_close($conn);
        ?>
    </table>
</body>
</html>