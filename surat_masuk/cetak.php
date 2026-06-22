<?php

include '../config/koneksi.php';

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM surat_masuk ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Cetak Surat Masuk</title>

<style>

body{
    font-family: Arial;
}

table{
    width:100%;
    border-collapse:collapse;
}

table, th, td{
    border:1px solid black;
}

th, td{
    padding:8px;
}

</style>

</head>

<body>

<h2 align="center">
LAPORAN SURAT MASUK
</h2>

<table>

<tr>
    <th>No</th>
    <th>Nomor Surat</th>
    <th>Tanggal Surat</th>
    <th>Tanggal Terima</th>
    <th>Pengirim</th>
    <th>Perihal</th>
</tr>

<?php
$no=1;

while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>
<td><?= $row['nomor_surat']; ?></td>
<td><?= $row['tanggal_surat']; ?></td>
<td><?= $row['tanggal_terima']; ?></td>
<td><?= $row['pengirim']; ?></td>
<td><?= $row['perihal']; ?></td>

</tr>

<?php } ?>

</table>

<script>
window.print();
</script>

</body>
</html>