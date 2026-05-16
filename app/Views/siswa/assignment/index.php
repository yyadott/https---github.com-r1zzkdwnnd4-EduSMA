<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas</title>
    <link rel="shortcut icon" type="image/png" href="img/edu_logo.png">
    <link rel="stylesheet" href="<?= base_url('style.css'); ?>">
</head>
<body>

<?= $this->extend('layouts/main_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <h2 class="fw-bold text-dark mb-4">Daftar Tugas Siswa</h2>
    <div class="row g-4">
        <?php
        // Data dummy mata pelajaran SMA
        $tugas = [
            ['mapel' => 'Matematika', 'icon' => 'fa-calculator', 'color' => '#1b4332', 'desc' => 'Latihan halaman 50-52', 'date' => '20 Mei', 'status' => 'Belum Selesai'],
            ['mapel' => 'B. Indonesia', 'icon' => 'fa-book-open', 'color' => '#d90429', 'desc' => 'Ringkasan Cerpen', 'date' => '22 Mei', 'status' => 'Selesai'],
            ['mapel' => 'IPA (Fisika)', 'icon' => 'fa-atom', 'color' => '#f48c06', 'desc' => 'Percobaan Fotosintesis', 'date' => '25 Mei', 'status' => 'Belum Selesai'],
            ['mapel' => 'B. Inggris', 'icon' => 'fa-language', 'color' => '#023e8a', 'desc' => 'Listening Section Part A', 'date' => '26 Mei', 'status' => 'Belum Selesai'],
            ['mapel' => 'Ekonomi', 'icon' => 'fa-chart-pie', 'color' => '#52b788', 'desc' => 'Analisis Jurnal Umum', 'date' => '27 Mei', 'status' => 'Selesai'],
            ['mapel' => 'Sejarah', 'icon' => 'fa-monument', 'color' => '#9d4edd', 'desc' => 'Esai Perang Dunia II', 'date' => '30 Mei', 'status' => 'Belum Selesai'],
        ];

        foreach ($tugas as $t) : ?>
        <div class="col-md-4 col-sm-6">
            <div class="card card-portal border-0 rounded-0 h-100" style="background-color: <?= $t['color'] ?>;">
                <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-5">
                    <div class="icon-portal mb-3">
                        <i class="fas <?= $t['icon'] ?> text-white"></i>
                    </div>
                    <h5 class="card-title text-white fw-bold mb-1"><?= $t['mapel'] ?></h5>
                    <p class="text-white-50 small mb-3"><?= $t['desc'] ?></p>
                    
                    <div class="d-flex justify-content-between w-100 mt-auto pt-3 border-top border-white-50">
                        <small class="text-white"><i class="far fa-clock me-1"></i> <?= $t['date'] ?></small>
                        <small class="badge <?= $t['status'] == 'Selesai' ? 'bg-success' : 'bg-warning text-dark' ?> rounded-pill">
                            <?= $t['status'] ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>

    <!-- Panggil Partials Footer -->
    <?= $this->include('layouts/partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>