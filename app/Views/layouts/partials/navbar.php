<nav class="navbar navbar-expand-lg navbar-light bg-edu-primary border-bottom py-2 sticky-top">
    <div class="container-fluid px-4 position-relative">
        
        <div class="d-flex align-items-center">
            <button class="btn btn-light me-3 border-0 bg-transparent btn-hamburger d-lg-none" 
                    type="button" 
                    data-bs-toggle="offcanvas" 
                    data-bs-target="#sidebarMenu">
                <i class="fas fa-bars fs-5 text-accent icon-bar"></i>
            </button>
            
            <a class="navbar-brand d-flex align-items-center navbar-brand-center" href="<?= base_url('siswa/dashboard') ?>">
                <img src="../../img/edu_logo.png" alt="Logo" width="35" class="me-2">
                <span class="fw-bold fs-4 text-white">EDUSMA</span>
            </a>

            <div class="d-none d-lg-flex ms-4 navbar-nav-desktop">
                <a href="<?= base_url('siswa/dashboard') ?>" class="nav-link-custom <?= ($active_menu ?? '') == 'dashboard' ? 'active' : '' ?>">Dashboard</a>
                <a href="<?= base_url('siswa/kelas') ?>" class="nav-link-custom <?= ($active_menu ?? '') == 'kelas' ? 'active' : '' ?>">Kelas</a>
                <a href="<?= base_url('siswa/assignment') ?>" class="nav-link-custom <?= ($active_menu ?? '') == 'assignment' ? 'active' : '' ?>">Tugas</a>
                <a href="#" class="nav-link-custom">Nilai</a>
            </div>
        </div>

        <div class="ms-auto d-flex align-items-center">
            <button class="btn btn-light me-3 border-0 bg-transparent">
                <i class="fas fa-bell fs-5" style="color: gold;"></i>
            </button>
            <a href="<?= base_url('siswa/profile') ?>" class="d-flex align-items-center text-decoration-none">
                <span class="me-2 d-none d-sm-inline text-white">Hello, <span class="fw-bold text-accent">Taryadi</span></span>
                <img src="https://ui-avatars.com/api/?name=Taryadi&background=6c1a1a&color=fff" 
                class="rounded-circle border" width="35" alt="Avatar">
            </a>
        </div>
    </div>
</nav>