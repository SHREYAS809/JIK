<?php
$profilePic = !empty(session()->get('profile_pic'))
    ? base_url(session()->get('profile_pic'))
    : base_url('assets/images/default-avatar.png');
?>
<div class="card border-0 shadow-sm mb-4 overflow-hidden" style="border-radius: var(--radius-lg); background: #fff;">
    <div class="p-4 text-center border-bottom">
        <div class="mx-auto mb-3" style="width: 70px; height: 70px;">
            <img src="<?= $profilePic ?>" alt="Profile"
                style="width: 70px; height: 70px; object-fit: cover; border-radius: 50%; border: 3px solid var(--primary-light); box-shadow: var(--shadow-sm);">
        </div>
        <h6 class="fw-bold mb-1 text-dark"><?= esc(session()->get('user_name') ?? 'Job Seeker') ?></h6>
        <small class="text-muted">Job Seeker</small>
    </div>
    <div class="nav flex-column nav-pills p-3 py-4">
        <a class="nav-link <?= strpos(current_url(), 'seeker/dashboard') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('seeker/dashboard') ?>">
            <i class="bi bi-speedometer2 me-3 fs-5"></i> Dashboard
        </a>
        <a class="nav-link <?= strpos(current_url(), '/jobs') !== false && strpos(current_url(), 'seeker') === false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('jobs') ?>">
            <i class="bi bi-search me-3 fs-5"></i> Browse Jobs
        </a>
        <a class="nav-link <?= strpos(current_url(), 'seeker/applied-jobs') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('seeker/applied-jobs') ?>">
            <i class="bi bi-briefcase me-3 fs-5"></i> Applied Jobs
        </a>
        <a class="nav-link <?= strpos(current_url(), 'seeker/saved-jobs') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('seeker/saved-jobs') ?>">
            <i class="bi bi-bookmark me-3 fs-5"></i> Saved Jobs
        </a>
        <a class="nav-link <?= strpos(current_url(), 'seeker/resume-builder') !== false ? 'active' : '' ?> mb-2 d-flex align-items-center"
            href="<?= base_url('seeker/resume-builder') ?>">
            <i class="bi bi-file-earmark-person me-3 fs-5"></i> Resume Builder
        </a>
        <a class="nav-link <?= strpos(current_url(), 'seeker/profile') !== false ? 'active' : '' ?> mb-3 d-flex align-items-center"
            href="<?= base_url('seeker/profile') ?>">
            <i class="bi bi-person-gear me-3 fs-5"></i> Profile Settings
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