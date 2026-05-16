<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
     <link rel="shortcut icon" type="image/png" href="img/edu_logo.png">
</head>
<body>
    
</body>
</html>

<?= $this->extend('layouts/main_layout') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Profil Siswa</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <img src="<?= base_url('../../img/anaksma.jpg') ?>" alt="Profile Picture" class="img-fluid rounded-circle mb-3">
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Nama Lengkap</th>
                                        <td>: <?= $siswa['nama_lengkap'] ?? 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <th>NISN</th>
                                        <td>: <?= $siswa['nisn'] ?? 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Kelas</th>
                                        <td>: <?= $siswa['kelas'] ?? 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>: <?= $siswa['email'] ?? 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td>: <?= $siswa['alamat'] ?? 'N/A' ?></td>
                                    </tr>
                                </table>
                                <a href="<?= base_url('siswa/profile/edit') ?>" class="btn btn-primary">Edit Profil</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= $this->endSection() ?>

    <!-- Panggil Partials Footer -->
    <?= $this->include('layouts/partials/footer') ?>

    <!-- Tambahkan link ke Bootstrap CSS dan JS jika belum ada --> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>