<div class="card border-0 shadow-lg mb-4 overflow-hidden" style="background-color: #0d1117; border-radius: 16px;">
    <div class="p-4 text-center border-bottom border-white border-opacity-10">
        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
            <i class="bi bi-building text-primary fs-2"></i>
        </div>
        <h6 class="text-white fw-bold mb-0">Employer Console</h6>
        <small class="text-white-50">Manage your hiring</small>
    </div>
    <div class="nav flex-column nav-pills p-3 py-4">
        <a class="nav-link <?= current_url() == base_url('employer/dashboard') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('employer/dashboard') ?>">
            <i class="bi bi-speedometer2 me-3 fs-5"></i> Dashboard
        </a>
        <a class="nav-link <?= current_url() == base_url('employer/profile') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('employer/profile') ?>">
            <i class="bi bi-building-gear me-3 fs-5"></i> Company Profile
        </a>
        <a class="nav-link <?= current_url() == base_url('employer/manage-jobs') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('employer/manage-jobs') ?>">
            <i class="bi bi-list-task me-3 fs-5"></i> Manage Jobs
        </a>
        <a class="nav-link <?= current_url() == base_url('employer/applicants') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('employer/applicants') ?>">
            <i class="bi bi-people me-3 fs-5"></i> Applicants (ATS)
        </a>
        <a class="nav-link <?= current_url() == base_url('employer/interviews') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('employer/interviews') ?>">
            <i class="bi bi-calendar-event me-3 fs-5"></i> Interview Scheduler
        </a>
        <a class="nav-link <?= current_url() == base_url('employer/analytics') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('employer/analytics') ?>">
            <i class="bi bi-graph-up-arrow me-3 fs-5"></i> Hiring Analytics
        </a>
        <a class="nav-link <?= current_url() == base_url('employer/billing') ? 'active' : '' ?> mb-3 d-flex align-items-center" href="<?= base_url('employer/billing') ?>">
            <i class="bi bi-credit-card me-3 fs-5"></i> Billing & Plans
        </a>
        
        <hr class="border-white border-opacity-10 my-2">
        
        <a class="nav-link text-danger-emphasis d-flex align-items-center mt-2" href="<?= base_url('logout') ?>">
            <i class="bi bi-box-arrow-right me-3 fs-5"></i> Logout
        </a>
    </div>
</div>

<style>
    .nav-pills .nav-link {
        color: #8b949e !important;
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
        background-color: #0d6efd !important;
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.4);
    }
    .nav-pills .nav-link i {
        opacity: 0.7;
    }
    .nav-pills .nav-link.active i {
        opacity: 1;
    }
</style>
