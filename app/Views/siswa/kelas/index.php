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

<div class="py-2">
    <!-- Search & Quick Filters -->
    <div class="row g-3 align-items-center mb-5">
        <div class="col-12">
        <!-- TAMPILAN DESKTOP (Horizontal Buttons) -->
        <div class="d-none d-md-flex gap-3">
            <!-- Search Section -->
            <h2 class="fw-bold text-main mb-5">My Course</h2>
            <div class="row justify-content-center mt-3">
                <div class="col-auto">
                    <div class="search-pill-container" id="searchWrapper">
                        <div class="d-flex align-items-center h-100">
                            <!-- Tombol Bulat Lonjong -->
                            <button class="btn-pill-trigger" id="btnTrigger" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        <!-- Input yang tersembunyi -->
                        <input type="text" class="input-expand-pill" id="searchInput" placeholder="Find your course...">
                        <!-- Tombol Close -->
                        <button class="btn-close-pill d-none" id="btnClose" type="button">
                            <i class="fas fa-times"></i>
                        </button>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Header Akses Cepat (Hanya Muncul di Mobile) -->
        <div class="d-md-none bg-edu-primary text-white p-4 mt-2" style="border-radius: 0 0 40px 40px; margin: -25px -25px 25px -25px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
        <h6 class="mb-0 fw-bold">Akses cepat e-learning</h6>
        <div>
            <i class="fas fa-bullhorn me-3"></i>
            <i class="fas fa-bars"></i>
        </div>
    </div>

    <!-- TAMPILAN MOBILE (Circular Stacked) -->
    <div class="d-flex justify-content-around mb-2">
        <a href="#" class="quick-access-mobile text-white">
            <div class="icon-circle position-relative bg-white text-success">
                <i class="fas fa-file-signature text-edu-primary"></i>
            </div>
            <span class="small fw-bold">List To Do</span>
        </a>
        <a href="#" class="quick-access-mobile text-white">
            <div class="icon-circle bg-white text-success">
                <i class="fas fa-user-graduate text-edu-primary"></i>
            </div>
            <span class="small fw-bold">List Exam</span>
        </a>
        <a href="#" class="quick-access-mobile text-white">
            <div class="icon-circle bg-white text-success">
                <i class="fas fa-comment-dots text-edu-primary"></i>
            </div>
            <span class="small fw-bold text-center">Komentar<br>Pribadi</span>
        </a>
            </div>
            <!-- Search Section Mobile-->
            <div class="col-md-4 s-auto d-flex align-items-center justify-content-center mb-4 mt-4">
            <div class="input-group">
                <input type="text" class="form-control border-end-0" placeholder="Search course ..">
                <button class="btn btn-edu text-white px-4 bg-edu-primary">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        </div>
    </div>
</div>

    <!-- Course Cards -->
<div class="row g-4">
    <?php 
    $courses = [
        ['code' => 'IF621631', 'name' => 'INTERAKSI MANUSIA DAN KOMPUTER', 'day' => 'Kamis', 'time' => '08:50 - 10:30', 'lecturer' => 'Rezki Yuniarti'],
        ['code' => 'IF621732', 'name' => 'METODOLOGI PENELITIAN', 'day' => 'Senin', 'time' => '13:00 - 14:30', 'lecturer' => 'Dr. Ridwan Ilyas'],
        ['code' => 'IF621633', 'name' => 'TEORI BAHASA OTOMATA', 'day' => 'Senin', 'time' => '10:40 - 12:20', 'lecturer' => 'Agus Komarudin'],
         ['code' => 'IF621631', 'name' => 'INTERAKSI MANUSIA DAN KOMPUTER', 'day' => 'Kamis', 'time' => '08:50 - 10:30', 'lecturer' => 'Rezki Yuniarti'],
        ['code' => 'IF621732', 'name' => 'METODOLOGI PENELITIAN', 'day' => 'Senin', 'time' => '13:00 - 14:30', 'lecturer' => 'Dr. Ridwan Ilyas'],
        ['code' => 'IF621633', 'name' => 'TEORI BAHASA OTOMATA', 'day' => 'Senin', 'time' => '10:40 - 12:20', 'lecturer' => 'Agus Komarudin'],
         ['code' => 'IF621631', 'name' => 'INTERAKSI MANUSIA DAN KOMPUTER', 'day' => 'Kamis', 'time' => '08:50 - 10:30', 'lecturer' => 'Rezki Yuniarti'],
        ['code' => 'IF621732', 'name' => 'METODOLOGI PENELITIAN', 'day' => 'Senin', 'time' => '13:00 - 14:30', 'lecturer' => 'Dr. Ridwan Ilyas'],
        ['code' => 'IF621633', 'name' => 'TEORI BAHASA OTOMATA', 'day' => 'Senin', 'time' => '10:40 - 12:20', 'lecturer' => 'Agus Komarudin'],
    ];
    foreach ($courses as $c) : ?>
    <div class="col-md-4">
        <div class="card-3d rounded-4 overflow-hidden shadow-sm h-100">
            <div class="card-body p-4 position-relative">
                <!-- Badge Floating -->
                <span class="badge bg-edu-primary mb-3 shadow-sm" style="border-radius: 8px;">2025/2026 Genap</span>
                
                <h5 class="fw-bold text-dark mb-2" style="line-height: 1.4; height: 3em; overflow: hidden;">
                    <?= $c['code'] ?> | <?= $c['name'] ?>
                </h5>
                
                <p class="text-edu-primary small fw-bold mb-3 d-flex align-items-center">
                    <span class="dot-status me-2"></span> Reguler | Kelas DSEA
                </p>
                
                <div class="course-details bg-light p-3 rounded-3 mb-4 shadow-inner">
                    <div class="d-flex justify-content-between mb-2 border-bottom pb-1 border-white">
                        <span class="small text-muted"><i class="fas fa-calendar-day me-1"></i> <?= $c['day'] ?></span>
                        <span class="small text-muted"><i class="fas fa-clock me-1"></i> <?= $c['time'] ?></span>
                    </div>
                    <div class="d-flex align-items-center mt-2">
                        <i class="fas fa-user-tie me-2 text-secondary"></i>
                        <span class="small fw-semibold"><?= $c['lecturer'] ?></span>
                    </div>
                </div>

                <button class="btn btn-masuk-kelas w-100 py-2 fw-bold text-white shadow-3d">
                    Masuk Kelas <i class="fas fa-arrow-right ms-2 animate-arrow"></i>
                </button>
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