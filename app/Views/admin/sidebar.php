<div class="card border-0 shadow-lg mb-4 overflow-hidden" style="background-color: #1a1c23; border-radius: 16px;">
    <div class="p-4 text-center border-bottom border-white border-opacity-10 bg-dark">
        <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
            <i class="bi bi-shield-lock text-danger fs-2"></i>
        </div>
        <h6 class="text-white fw-bold mb-0">Admin Control</h6>
        <small class="text-white-50">System Management</small>
    </div>
    <div class="nav flex-column nav-pills p-3 py-4">
        <a class="nav-link <?= current_url() == base_url('admin/dashboard') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('admin/dashboard') ?>">
            <i class="bi bi-speedometer2 me-3 fs-5"></i> Dashboard
        </a>
        <a class="nav-link <?= strpos(current_url(), 'admin/seekers') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('admin/seekers') ?>">
            <i class="bi bi-people me-3 fs-5"></i> Manage Seekers
        </a>
        <a class="nav-link <?= strpos(current_url(), 'admin/employers') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('admin/employers') ?>">
            <i class="bi bi-building me-3 fs-5"></i> Manage Employers
        </a>
        <a class="nav-link <?= strpos(current_url(), 'admin/jobs') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('admin/jobs') ?>">
            <i class="bi bi-briefcase me-3 fs-5"></i> Job Moderation
        </a>
        <a class="nav-link <?= strpos(current_url(), 'admin/verifications') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('admin/verifications') ?>">
            <i class="bi bi-patch-check me-3 fs-5"></i> Verifications
        </a>
        <a class="nav-link <?= strpos(current_url(), 'admin/analytics') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('admin/analytics') ?>">
            <i class="bi bi-bar-chart-line me-3 fs-5"></i> System Analytics
        </a>
        <a class="nav-link <?= strpos(current_url(), 'admin/settings') !== false ? 'active' : '' ?> mb-3 d-flex align-items-center" href="<?= base_url('admin/settings') ?>">
            <i class="bi bi-gear me-3 fs-5"></i> Site Settings
        </a>
        
        <hr class="border-white border-opacity-10 my-2">
        
        <a class="nav-link text-danger-emphasis d-flex align-items-center mt-2" href="<?= base_url('logout') ?>">
            <i class="bi bi-box-arrow-right me-3 fs-5"></i> Logout
        </a>
    </div>
</div>

<style>
    .nav-pills .nav-link {
        color: #9ca3af !important;
        font-weight: 500;
        border-radius: 12px;
        padding: 0.8rem 1.2rem;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    .nav-pills .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.05);
        color: #ffffff !important;
        transform: translateX(5px);
    }
    .nav-pills .nav-link.active {
        background-color: #dc3545 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
    }
    .nav-pills .nav-link i {
        opacity: 0.7;
    }
    .nav-pills .nav-link.active i {
        opacity: 1;
    }
</style>
