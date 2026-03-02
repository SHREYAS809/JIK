<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Skill Assessment</h4>
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="fw-bold text-primary mb-3">Upgrade Your Profile</h6>
            <p class="small text-muted mb-4">Taking professional assessments helps you stand out to employers. Verified skills increase your chances of being shortlisted by 3.5x.</p>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border p-3 h-100">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-info bg-opacity-10 text-info small">Technical</span>
                            <span class="small text-muted">15 Mins</span>
                        </div>
                        <h6 class="fw-bold">Basic Accounting</h6>
                        <p class="small text-muted mb-3">Verify your knowledge of ledger entry and financial statements.</p>
                        <a href="<?= base_url('seeker/skill-test/accounting') ?>" class="btn btn-outline-primary btn-sm fw-bold mt-auto">Start Test</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border p-3 h-100">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-warning bg-opacity-10 text-warning small">Soft Skills</span>
                            <span class="small text-muted">10 Mins</span>
                        </div>
                        <h6 class="fw-bold">Business Communication</h6>
                        <p class="small text-muted mb-3">Test your professional writing and verbal interaction skills.</p>
                        <a href="<?= base_url('seeker/skill-test/communication') ?>" class="btn btn-outline-primary btn-sm fw-bold mt-auto">Start Test</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
