<?php

include '../config/koneksi.php';

$id = $_POST['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM surat_keluar WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

$file = $row['file_surat'];

if(isset($_FILES['file_surat']) && $_FILES['file_surat']['name'] != ''){

    $file = time().'_'.$_FILES['file_surat']['name'];

    move_uploaded_file(
        $_FILES['file_surat']['tmp_name'],
        '../uploads/surat_keluar/'.$file
    );
}

mysqli_query(
    $koneksi,
    "UPDATE surat_keluar SET

    nomor_surat='$_POST[nomor_surat]',
    tanggal_surat='$_POST[tanggal_surat]',
    tujuan='$_POST[tujuan]',
    perihal='$_POST[perihal]',
    keterangan='$_POST[keterangan]',
    file_surat='$file'

    WHERE id='$id'"
);

header("Location:index.php");