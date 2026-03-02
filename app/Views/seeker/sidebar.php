<div class="card border-0 shadow-lg mb-4 overflow-hidden" style="background-color: #001f3f; border-radius: 16px;">
    <div class="p-4 text-center border-bottom border-white border-opacity-10">
        <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
            <i class="bi bi-person-circle text-white fs-2"></i>
        </div>
        <h6 class="text-white fw-bold mb-0">Seeker Panel</h6>
        <small class="text-white-50">Manage your applications</small>
    </div>
    <div class="nav flex-column nav-pills p-3 py-4">
        <a class="nav-link <?= current_url() == base_url('seeker/dashboard') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('seeker/dashboard') ?>">
            <i class="bi bi-speedometer2 me-3 fs-5"></i> Dashboard
        </a>
        <a class="nav-link <?= current_url() == base_url('seeker/profile') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('seeker/profile') ?>">
            <i class="bi bi-person me-3 fs-5"></i> My Profile
        </a>
        <a class="nav-link <?= current_url() == base_url('seeker/applied-jobs') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('seeker/applied-jobs') ?>">
            <i class="bi bi-briefcase me-3 fs-5"></i> Applied Jobs
        </a>
        <a class="nav-link <?= current_url() == base_url('seeker/saved-jobs') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('seeker/saved-jobs') ?>">
            <i class="bi bi-bookmark me-3 fs-5"></i> Saved Jobs
        </a>
        <a class="nav-link <?= current_url() == base_url('seeker/skill-assessment') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('seeker/skill-assessment') ?>">
            <i class="bi bi-journal-check me-3 fs-5"></i> Skill Assessment
        </a>
        <a class="nav-link <?= current_url() == base_url('seeker/resume-builder') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('seeker/resume-builder') ?>">
            <i class="bi bi-file-earmark-person me-3 fs-5"></i> Resume Builder
        </a>
        <a class="nav-link <?= current_url() == base_url('seeker/job-alerts') ? 'active' : '' ?> mb-2 d-flex align-items-center" href="<?= base_url('seeker/job-alerts') ?>">
            <i class="bi bi-bell me-3 fs-5"></i> Job Alerts
        </a>
        <a class="nav-link <?= current_url() == base_url('seeker/career-resources') ? 'active' : '' ?> mb-3 d-flex align-items-center" href="<?= base_url('seeker/career-resources') ?>">
            <i class="bi bi-book me-3 fs-5"></i> Career Resources
        </a>
        
        <hr class="border-white border-opacity-10 my-2">
        
        <a class="nav-link text-danger-emphasis d-flex align-items-center mt-2" href="<?= base_url('logout') ?>">
            <i class="bi bi-box-arrow-right me-3 fs-5"></i> Logout
        </a>
    </div>
</div>

<style>
    .nav-pills .nav-link {
        color: #cbd5e1 !important; /* light grey/blue */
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
        background-color: #3b82f6 !important; /* Bright blue for active state */
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
    }
    .nav-pills .nav-link i {
        opacity: 0.7;
    }
    .nav-pills .nav-link.active i {
        opacity: 1;
    }
</style>
