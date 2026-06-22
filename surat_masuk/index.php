<?php

session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM surat_masuk ORDER BY id DESC"
);

include '../templates/header.php';

?>

<div class="d-flex">

    <?php include '../templates/sidebar.php'; ?>

    <div class="content p-4">

        <div class="d-flex justify-content-between mb-3">
            <h3>Data Surat Masuk</h3>

            <a href="tambah.php" class="btn btn-primary">
                Tambah Surat
            </a>

            <a href="cetak.php" target="_blank" class="btn btn-success">
                Cetak Data
            </a>
        </div>

        <table class="table table-bordered table-striped datatable">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal Surat</th>
                    <th>Tanggal Terima</th>
                    <th>Pengirim</th>
                    <th>Perihal</th>
                    <th>File</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php
            $no = 1;

            while($row = mysqli_fetch_assoc($data)){
            ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $row['nomor_surat']; ?></td>

                    <td><?= $row['tanggal_surat']; ?></td>

                    <td><?= $row['tanggal_terima']; ?></td>

                    <td><?= $row['pengirim']; ?></td>

                    <td><?= $row['perihal']; ?></td>

                    <td>

                        <?php if(!empty($row['file_surat'])){ ?>

                            <a href="../uploads/surat_masuk/<?= $row['file_surat']; ?>"
                               target="_blank"
                               class="btn btn-info btn-sm">
                                Lihat
                            </a>

                        <?php } else { ?>

                            -

                        <?php } ?>

                    </td>

                    <td>

                        <a href="edit.php?id=<?= $row['id']; ?>"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="hapus.php?id=<?= $row['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php include '../templates/footer.php'; ?>