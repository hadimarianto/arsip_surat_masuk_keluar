<?php

include '../config/koneksi.php';

$id = $_POST['id'];

mysqli_query(
    $koneksi,
    "UPDATE surat_masuk SET

    nomor_surat='$_POST[nomor_surat]',
    tanggal_surat='$_POST[tanggal_surat]',
    tanggal_terima='$_POST[tanggal_terima]',
    pengirim='$_POST[pengirim]',
    perihal='$_POST[perihal]',
    keterangan='$_POST[keterangan]'

    WHERE id='$id'
"
);

header("Location:index.php");