<div class="card border-0 shadow-sm mb-4 overflow-hidden" style="border-radius: var(--radius-lg); background: #fff;">
    <div class="p-4 text-center border-bottom">
        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
            style="width: 60px; height: 60px; color: var(--primary-color);">
            <i class="bi bi-building fs-2"></i>
        </div>
        <h6 class="fw-bold mb-1 text-dark"><?= esc(session()->get('user_name') ?? 'Employer') ?></h6>
        <small class="text-muted">Employer Dashboard</small>
    </div>
    <div class="nav flex-column nav-pills p-3 py-4">
        <a class="nav-link <?= strpos(current_url(), 'employer/dashboard') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('employer/dashboard') ?>">
            <i class="bi bi-speedometer2 me-3 fs-5"></i> Dashboard
        </a>
        <a class="nav-link <?= strpos(current_url(), 'employer/post-job') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('employer/post-job') ?>">
            <i class="bi bi-plus-circle me-3 fs-5"></i> Post a Job
        </a>
        <a class="nav-link <?= strpos(current_url(), 'employer/manage-jobs') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('employer/manage-jobs') ?>">
            <i class="bi bi-list-task me-3 fs-5"></i> Manage Jobs
        </a>
        <a class="nav-link <?= strpos(current_url(), 'employer/applicants') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('employer/applicants') ?>">
            <i class="bi bi-people me-3 fs-5"></i> View Applicants
        </a>
        <a class="nav-link <?= strpos(current_url(), 'employer/candidate-search') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('employer/candidate-search') ?>">
            <i class="bi bi-search me-3 fs-5"></i> Candidate Search <span class="badge bg-warning text-dark ms-1 small"
                style="font-size: 0.6rem;">PREMIUM</span>
        </a>
        <a class="nav-link <?= strpos(current_url(), 'employer/profile') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('employer/profile') ?>">
            <i class="bi bi-building-gear me-3 fs-5"></i> Company Profile
        </a>
        <a class="nav-link <?= strpos(current_url(), 'employer/billing') !== false ? 'active' : '' ?> mb-3 d-flex align-items-center"
            href="<?= base_url('employer/billing') ?>">
            <i class="bi bi-gear me-3 fs-5"></i> Account Settings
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