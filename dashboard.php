<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$masuk = mysqli_num_rows(
    mysqli_query($koneksi,"SELECT * FROM surat_masuk")
);

$keluar = mysqli_num_rows(
    mysqli_query($koneksi,"SELECT * FROM surat_keluar")
);

include 'templates/header.php';
?>

<div class="d-flex">

<div class="sidebar">

    <h4 class="text-white text-center py-3">
        Arsip Surat
    </h4>

    <a href="dashboard.php">Dashboard</a>
    <a href="surat_masuk/index.php">Surat Masuk</a>
    <a href="surat_keluar/index.php">Surat Keluar</a>
    <a href="logout.php">Logout</a>

</div>

<div class="content p-4">

    <h3>Dashboard</h3>

    <div class="alert alert-success">
        Selamat datang,
        <b><?= $_SESSION['nama']; ?></b>
    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Surat Masuk</h5>
                    <h1><?= $masuk ?></h1>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Surat Keluar</h5>
                    <h1><?= $keluar ?></h1>
                </div>
            </div>
        </div>

    </div>

</div>

</div>

<?php include 'templates/footer.php'; ?>