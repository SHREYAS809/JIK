<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="bi bi-gear text-danger me-2"></i> System Settings</h4>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/settings/save') ?>" method="post">
            <?= csrf_field() ?>

            <!-- General Settings -->
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
                <h6 class="fw-bold mb-4 pb-2 border-bottom">General Configuration</h6>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Site Name</label>
                        <input type="text" name="site_name" class="form-control border-0 bg-light py-2"
                            value="Jobs in Kolar">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Admin Email</label>
                        <input type="email" name="admin_email" class="form-control border-0 bg-light py-2"
                            value="admin@jobsinkolar.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Maintenance Mode</label>
                        <select name="maintenance_mode" class="form-select border-0 bg-light py-2">
                            <option value="off">Disabled (Site is Live)</option>
                            <option value="on">Enabled (Under Maintenance)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Allow New
                            Registrations</label>
                        <select name="allow_registrations" class="form-select border-0 bg-light py-2">
                            <option value="yes">Yes — Open to Public</option>
                            <option value="no">No — Closed</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Default Currency</label>
                        <select name="currency" class="form-select border-0 bg-light py-2">
                            <option value="INR">₹ INR (Indian Rupee)</option>
                            <option value="USD">$ USD</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Jobs Per Page</label>
                        <input type="number" name="jobs_per_page" class="form-control border-0 bg-light py-2" value="10"
                            min="5" max="50">
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-danger fw-bold px-5 rounded-pill shadow-sm">Save
                        Settings</button>
                </div>
            </div>
        </form>

        <!-- Admin Account Management -->
        <div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
            <h6 class="fw-bold mb-4 pb-2 border-bottom">Admin Account</h6>
            <form action="<?= base_url('admin/settings/save') ?>" method="post">
                <?= csrf_field() ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">New Password</label>
                        <input type="password" name="new_password" class="form-control border-0 bg-light py-2"
                            placeholder="Leave blank to keep current">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control border-0 bg-light py-2"
                            placeholder="Repeat new password">
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-outline-danger fw-bold px-5 rounded-pill">Update
                        Password</button>
                </div>
            </form>
        </div>

        <!-- Danger Zone -->
        <div class="card border-0 shadow-sm p-4 rounded-4 border border-danger border-opacity-25">
            <h6 class="fw-bold text-danger mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Danger Zone</h6>
            <p class="small text-muted mb-4">Actions here are <strong>irreversible</strong>. Proceed with extreme
                caution.</p>
            <div class="d-flex gap-3 flex-wrap">
                <button class="btn btn-outline-danger btn-sm fw-bold px-4 rounded-pill"
                    onclick="return confirm('Are you sure? This cannot be undone.')">
                    <i class="bi bi-trash me-1"></i> Clear All Application Logs
                </button>
                <button class="btn btn-outline-warning btn-sm fw-bold px-4 rounded-pill"
                    onclick="return confirm('Reset all stats?')">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Platform Stats
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>