<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

include '../templates/header.php';
?>

<div class="d-flex">

<?php include '../templates/sidebar.php'; ?>

<div class="content p-4">

    <h3>Tambah Surat Masuk</h3>

    <form action="simpan.php" method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Nomor Surat</label>
            <input type="text" name="nomor_surat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Terima</label>
            <input type="date" name="tanggal_terima" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Pengirim</label>
            <input type="text" name="pengirim" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Perihal</label>
            <input type="text" name="perihal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>File Surat (PDF)</label>
            <input type="file" name="file_surat" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="index.php" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</div>

<?php include '../templates/footer.php'; ?>