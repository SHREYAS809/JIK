<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Job Alerts</h4>
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-4">Notification Settings</h6>
            
            <form action="#" method="post">
                <?= csrf_field() ?>
                <div class="mb-4">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="emailAlerts" checked>
                        <label class="form-check-label fw-bold small" for="emailAlerts">Email Notifications</label>
                        <div class="form-text small">Receive daily updates when jobs matching your profile are posted.</div>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="appAlerts">
                        <label class="form-check-label fw-bold small" for="appAlerts">Weekly Career Newsletter</label>
                        <div class="form-text small">Get career tips and local job market insights.</div>
                    </div>
                </div>

                <hr class="my-4 opacity-50">

                <h6 class="fw-bold mb-3 small text-muted">KEYWORDS & PREFERENCES</h6>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Alert Keywords</label>
                    <input type="text" class="form-control" placeholder="e.g. Accountant, Driver, Sales" value="Accounting, Finance">
                </div>
                
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary fw-bold">Save Alert Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
