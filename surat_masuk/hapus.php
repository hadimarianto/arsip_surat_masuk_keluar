<?php

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query(
    $koneksi,
    "DELETE FROM surat_masuk
    WHERE id='$id'"
);

header("Location:index.php");