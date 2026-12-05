<?php
// Koneksi database MySQL
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_Praktikum"
);

// Mengecek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil data mata kuliah
$query = "SELECT * FROM matakuliah
          ORDER BY semester ASC, kode_mk ASC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
</head>
<body>

<h2>Daftar Mata Kuliah</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Jenis</th>
        <th>Dosen Pengampu</th>
    </tr>

    <?php
    $no = 1;

    while ($data = mysqli_fetch_assoc($result)) {
    ?>

    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['kode_mk']; ?></td>
        <td><?php echo $data['nama_mk']; ?></td>
        <td><?php echo $data['sks']; ?></td>
        <td><?php echo $data['semester']; ?></td>
        <td><?php echo $data['jenis']; ?></td>
        <td><?php echo $data['dosen_pengampu']; ?></td>
    </tr>

    <?php
    }
    ?>
</table>

<?php
// Menghitung total SKS
$query_total = "SELECT SUM(sks) AS total_sks
                FROM matakuliah";

$result_total = mysqli_query($koneksi, $query_total);
$data_total = mysqli_fetch_assoc($result_total);
?>

<h3>
    Total SKS:
    <?php echo $data_total['total_sks']; ?> SKS
</h3>

</body>
</html>