<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Career Resources</h4>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <h5 class="fw-bold mb-3">Interview Tips</h5>
                    <p class="small text-muted">Learn how to answer common interview questions and impress recruiters at local companies in Kolar.</p>
                    <a href="#" class="mt-auto fw-bold text-decoration-none small text-primary">Read Guide →</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <h5 class="fw-bold mb-3">Resume Best Practices</h5>
                    <p class="small text-muted">Discover the top mistakes to avoid and how to highlight your local experience effectively.</p>
                    <a href="#" class="mt-auto fw-bold text-decoration-none small text-primary">Read Guide →</a>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card bg-primary text-white p-4 border-0 shadow-sm d-flex flex-row align-items-center">
                    <div class="me-4"><i class="bi bi-lightbulb" style="font-size: 2rem;"></i></div>
                    <div>
                        <h6 class="fw-bold mb-1">Coming Soon: Skill Certification</h6>
                        <p class="small mb-0 opacity-75">We are partnering with local institutes to provide certified training programs for youth in Kolar district.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
