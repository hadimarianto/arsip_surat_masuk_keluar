<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM surat_masuk WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

include '../templates/header.php';
?>

<div class="d-flex">

<?php include '../templates/sidebar.php'; ?>

<div class="content p-4">

<h3>Edit Surat Masuk</h3>

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<div class="mb-3">
<label>Nomor Surat</label>
<input type="text"
name="nomor_surat"
class="form-control"
value="<?= $row['nomor_surat']; ?>"
required>
</div>

<div class="mb-3">
<label>Tanggal Surat</label>
<input type="date"
name="tanggal_surat"
class="form-control"
value="<?= $row['tanggal_surat']; ?>"
required>
</div>

<div class="mb-3">
<label>Tanggal Terima</label>
<input type="date"
name="tanggal_terima"
class="form-control"
value="<?= $row['tanggal_terima']; ?>"
required>
</div>

<div class="mb-3">
<label>Pengirim</label>
<input type="text"
name="pengirim"
class="form-control"
value="<?= $row['pengirim']; ?>"
required>
</div>

<div class="mb-3">
<label>Perihal</label>
<input type="text"
name="perihal"
class="form-control"
value="<?= $row['perihal']; ?>"
required>
</div>

<div class="mb-3">
<label>Keterangan</label>
<textarea
name="keterangan"
class="form-control"><?= $row['keterangan']; ?></textarea>
</div>

<button type="submit"
class="btn btn-success">
Update
</button>

<a href="index.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

<?php include '../templates/footer.php'; ?>