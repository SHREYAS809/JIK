<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Site Settings</h4>
        
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 16px;">
            <h6 class="fw-bold mb-4 pb-2 border-bottom">General Configuration</h6>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Site Name</label>
                    <input type="text" class="form-control" value="Jobs in Kolar">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Admin Email</label>
                    <input type="email" class="form-control" value="admin@jik.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Maintenance Mode</label>
                    <select class="form-select">
                        <option value="off">Disabled (Live)</option>
                        <option value="on">Enabled (Maintenance)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Allow New Registrations</label>
                    <select class="form-select">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 pt-3 text-end">
                <button class="btn btn-primary fw-bold">Save System Settings</button>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4 text-center bg-danger bg-opacity-10" style="border-radius: 16px;">
            <h6 class="fw-bold text-danger mb-3">Danger Zone</h6>
            <p class="small text-danger opacity-75">Actions here are irreversible. Please proceed with extreme caution.</p>
            <div class="d-flex justify-content-center gap-2">
                <button class="btn btn-outline-danger btn-sm fw-bold">Clear All Logs</button>
                <button class="btn btn-outline-danger btn-sm fw-bold">Reset Stats</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
