<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Woilah Highschool XDX</title>
    <link rel="shortcut icon" type="image/png" href="img/edu_logo.png">
</head>
<body class="bg-light">
    
<?= $this->extend('layouts/main_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="mb-5">
        <h2 class="fw-bold text-dark">Dashboard</h2>
        <p class="text-muted">Halo, <span class="text-edu-primary fw-bold">Taryadi</span>. Berikut adalah ringkasan aktivitas akademik kamu hari ini.</p>
    </div>

    <div class="row g-4 mb-5">
        <?php
        $stats = [
            ['title' => 'Kelas Aktif', 'value' => '8', 'icon' => 'fa-chalkboard-teacher', 'color' => 'bg-primary'],
            ['title' => 'Tugas Baru', 'value' => '5', 'icon' => 'fa-tasks', 'color' => 'bg-warning'],
            ['title' => 'Tugas Selesai', 'value' => '12', 'icon' => 'fa-check-circle', 'color' => 'bg-success'],
            ['title' => 'IPK Semester', 'value' => '3.85', 'icon' => 'fa-chart-line', 'color' => 'bg-info'],
        ];
        foreach ($stats as $s) : ?>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 card-stats-3d h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="icon-shape <?= $s['color'] ?> text-white rounded-3 p-3 shadow-sm">
                            <i class="fas <?= $s['icon'] ?> fs-4"></i>
                        </div>
                    </div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-1"><?= $s['title'] ?></h6>
                    <h3 class="fw-bold mb-0"><?= $s['value'] ?></h3>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 mb-4 overflow-hidden position-relative shadow-lg text-white" 
             style="background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('../../img/anaksma.jpg'); 
                    background-size: cover; 
                    background-position: center; 
                    min-height: 300px;">
                <div class="card-body p-5 z-index-2 position-relative">
                    <h3 class="fw-bold">Pengumuman Penting!</h3>
                    <p class="opacity-75">Ujian Tengah Semester (UTS) akan dilaksanakan pada tanggal 20 Mei 2026. Pastikan kamu sudah melengkapi semua administrasi.</p>

                    <button class="btn btn-light text-edu-primary fw-bold rounded-pill px-4 mt-2 shadow">Detail Pengumuman</button>
                </div>
                <div class="banner-decoration"></div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-4">Tugas Mendatang</h5>
                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0 py-3 d-flex align-items-center border-0 border-bottom">
                        <div class="p-3 bg-light rounded-3 me-3"><i class="fas fa-code text-edu-primary"></i></div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">RAG Chatbot Implementation</h6>
                            <small class="text-muted">Interaksi Manusia & Komputer • Deadline: Besok</small>
                        </div>
                        <span class="badge bg-soft-danger text-danger rounded-pill px-3">Urgent</span>
                    </div>
                    <div class="list-group-item px-0 py-3 d-flex align-items-center border-0">
                        <div class="p-3 bg-light rounded-3 me-3"><i class="fas fa-microscope text-edu-primary"></i></div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">Proposal Metodologi Penelitian</h6>
                            <small class="text-muted">Metodologi Penelitian • Deadline: 3 Hari lagi</small>
                        </div>
                        <span class="badge bg-soft-primary text-primary rounded-pill px-3">On Progress</span>
                    </div>
                    <div class="list-group-item px-0 py-3 d-flex align-items-center border-0">
                        <div class="p-3 bg-light rounded-3 me-3"><i class="fas fa-microscope text-edu-primary"></i></div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">Proposal Metodologi Penelitian</h6>
                            <small class="text-muted">Metodologi Penelitian • Deadline: 3 Hari lagi</small>
                        </div>
                        <span class="badge bg-soft-primary text-primary rounded-pill px-3">On Progress</span>
                    </div>
                    <div class="list-group-item px-0 py-3 d-flex align-items-center border-0">
                        <div class="p-3 bg-light rounded-3 me-3"><i class="fas fa-microscope text-edu-primary"></i></div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">Proposal Metodologi Penelitian</h6>
                            <small class="text-muted">Metodologi Penelitian • Deadline: 3 Hari lagi</small>
                        </div>
                        <span class="badge bg-soft-primary text-primary rounded-pill px-3">On Progress</span>
                    </div>
                    <div class="list-group-item px-0 py-3 d-flex align-items-center border-0">
                        <div class="p-3 bg-light rounded-3 me-3"><i class="fas fa-microscope text-edu-primary"></i></div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">Proposal Metodologi Penelitian</h6>
                            <small class="text-muted">Metodologi Penelitian • Deadline: 3 Hari lagi</small>
                        </div>
                        <span class="badge bg-soft-primary text-primary rounded-pill px-3">On Progress</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3 text-center">Jadwal Hari Ini</h5>
                <div class="timeline">
                    <div class="timeline-item pb-3 border-start border-2 border-edu-primary ps-3 position-relative ms-2">
                        <span class="dot-timeline bg-edu-primary"></span>
                        <small class="text-edu-primary fw-bold">08:50 - 10:30</small>
                        <h6 class="fw-bold mb-0">IMK - Lab Komputer</h6>
                    </div>
                    <div class="timeline-item pb-0 border-start border-2 border-light ps-3 position-relative ms-2">
                        <span class="dot-timeline bg-light"></span>
                        <small class="text-muted">13:00 - 14:30</small>
                        <h6 class="fw-bold mb-0">Metodologi Penelitian</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

    <!-- Panggil Partials Footer -->
    <?= $this->include('layouts/partials/footer') ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    const wrapper = document.getElementById('searchWrapper');
    const btnTrigger = document.getElementById('btnTrigger');
    const btnClose = document.getElementById('btnClose');
    const searchInput = document.getElementById('searchInput');

    // Klik pada area mana saja di bulatan akan membuka search
    wrapper.addEventListener('click', function(e) {
        if (!this.classList.contains('active')) {
            this.classList.add('active');
            setTimeout(() => {
                searchInput.focus();
                btnClose.classList.remove('d-none');
            }, 300);
        }
    });

    btnClose.addEventListener('click', function(e) {
        e.stopPropagation(); // Agar tidak trigger event wrapper
        wrapper.classList.remove('active');
        this.classList.add('d-none');
        searchInput.value = '';
    });
</script>

</body>
</html>