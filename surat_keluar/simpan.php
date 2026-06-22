<?php

include '../config/koneksi.php';

$file = '';

if(isset($_FILES['file_surat']) && $_FILES['file_surat']['name']!=''){

    $file = time().'_'.$_FILES['file_surat']['name'];

    move_uploaded_file(
        $_FILES['file_surat']['tmp_name'],
        '../uploads/surat_keluar/'.$file
    );
}

mysqli_query($koneksi,"
INSERT INTO surat_keluar
(
nomor_surat,
tanggal_surat,
tujuan,
perihal,
keterangan,
file_surat
)
VALUES
(
'$_POST[nomor_surat]',
'$_POST[tanggal_surat]',
'$_POST[tujuan]',
'$_POST[perihal]',
'$_POST[keterangan]',
'$file'
)
");

header("Location:index.php");