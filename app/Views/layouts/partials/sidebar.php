<!-- Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start d-lg-none"
     data-bs-scroll="true" 
     tabindex="-1" 
     id="sidebarMenu" 
     style="width: 280px; border-right: 2px solid var(--clr-primary);">

    <div class="offcanvas-header border-bottom py-3">
        <div class="d-flex align-items-center">
            <img src="../../img/edu_logo.png" alt="Logo" width="40" class="me-2">
            <h5 class="offcanvas-title fw-bold text-dark" id="sidebarMenuLabel">EDUSMA</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    
    <div class="offcanvas-body p-0">
        <!-- Section COURSE -->
        <div class="px-4 pt-4 pb-2">
            <small class="text-muted fw-bold text-uppercase" style="letter-spacing: 1px;">Course</small>
        </div>
        <div class="list-group list-group-flush">

           <a href="<?= base_url('siswa/dashboard') ?>"
            class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex align-items-center 
            <?= ($active_menu ?? '') == 'dashboard' ? 'active-sidebar-item' : 'text-muted' ?>">
            <i class="fas fa-home me-3 fs-5"></i> Dashboard
            </a>

            <a href="<?= base_url('siswa/kelas') ?>"
            class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex align-items-center 
            <?= ($active_menu ?? '') == 'kelas' ? 'active-sidebar-item' : 'text-muted' ?>">
            <i class="fas fa-graduation-cap me-3 fs-5"></i> Kelas
            </a>

            <a href="#" class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex align-items-center text-muted">
                <i class="fas fa-clipboard-list me-3 fs-5"></i> Tugas
            </a>

            <a href="#" class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex align-items-center text-muted">
                <i class="fas fa-check-circle me-3 fs-5"></i> Nilai
            </a>
        </div>

        <!-- Section MANAGE -->
        <div class="px-4 pt-4 pb-2">
            <small class="text-muted fw-bold text-uppercase" style="letter-spacing: 1px;">Manage</small>
        </div>
        <div class="list-group list-group-flush">
            
             <a href="<?= base_url('siswa/profile') ?>"
            class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex align-items-center 
            <?= ($active_menu ?? '') == 'profile' ? 'active-sidebar-item' : 'text-muted' ?>">
            <i class="fas fa-user-circle me-3 fs-5"></i> Profile
            </a>

            <a href="#" class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex align-items-center text-muted">
                <i class="fas fa-newspaper me-3 fs-5"></i> What's new
            </a>
        </div>
    </div>
</div>