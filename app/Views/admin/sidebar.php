<div class="card border-0 shadow-sm mb-4 overflow-hidden" style="border-radius: var(--radius-lg); background: #fff;">
    <div class="p-4 text-center border-bottom">
        <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
            style="width: 60px; height: 60px; color: var(--primary-color);">
            <i class="bi bi-shield-lock fs-2"></i>
        </div>
        <h6 class="fw-bold mb-1 text-dark"><?= esc(session()->get('user_name') ?? 'Admin') ?></h6>
        <small class="text-muted">Administrator</small>
    </div>
    <div class="nav flex-column nav-pills p-3 py-4">
        <a class="nav-link <?= strpos(current_url(), 'admin/dashboard') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('admin/dashboard') ?>">
            <i class="bi bi-speedometer2 me-3 fs-5"></i> Dashboard
        </a>
        <a class="nav-link <?= strpos(current_url(), 'admin/seekers') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('admin/seekers') ?>">
            <i class="bi bi-people me-3 fs-5"></i> Manage Users
        </a>
        <a class="nav-link <?= strpos(current_url(), 'admin/employers') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('admin/employers') ?>">
            <i class="bi bi-building me-3 fs-5"></i> Manage Employers
        </a>
        <a href="<?= base_url('admin/jobs') ?>"
            class="nav-link text-dark py-2 px-3 rounded mb-1 <?= strpos(current_url(), 'admin/jobs') !== false ? 'active' : '' ?>">
            <i class="bi bi-briefcase me-2"></i> Manage Jobs
        </a>
        <a href="<?= base_url('admin/categories') ?>"
            class="nav-link text-dark py-2 px-3 rounded mb-1 <?= strpos(current_url(), 'admin/categories') !== false ? 'active' : '' ?>">
            <i class="bi bi-grid me-2"></i> Manage Categories
        </a>
        <a href="<?= base_url('admin/locations') ?>"
            class="nav-link text-dark py-2 px-3 rounded mb-1 <?= strpos(current_url(), 'admin/locations') !== false ? 'active' : '' ?>">
            <i class="bi bi-geo-alt me-2"></i> Manage Locations
        </a>
        <a href="<?= base_url('admin/reports') ?>"
            class="nav-link text-dark py-2 px-3 rounded mb-1 <?= strpos(current_url(), 'admin/reports') !== false ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line me-2"></i> Reports & Analytics
        </a>
        <a class="nav-link <?= strpos(current_url(), 'admin/settings') !== false ? 'active' : '' ?> mb-3 d-flex align-items-center"
            href="<?= base_url('admin/settings') ?>">
            <i class="bi bi-gear me-3 fs-5"></i> System Settings
        </a>

        <hr class="my-2 opacity-10">

        <a class="nav-link d-flex align-items-center mt-2 text-danger" href="<?= base_url('logout') ?>">
            <i class="bi bi-box-arrow-right me-3 fs-5"></i> Logout
        </a>
    </div>
</div>

<style>
    .nav-pills .nav-link {
        color: #475569 !important;
        font-weight: 600;
        border-radius: var(--radius-md);
        padding: 0.8rem 1.2rem;
        transition: all 0.2s ease;
    }

    .nav-pills .nav-link:hover {
        background-color: var(--primary-light);
        color: var(--primary-color) !important;
    }

    .nav-pills .nav-link.active {
        background-color: var(--primary-color) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px var(--primary-light);
    }
</style>