<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Main Job Details -->
    <div class="col-md-8">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('jobs') ?>">Jobs</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= $job['title'] ?></li>
            </ol>
        </nav>

        <div class="card p-4 p-md-5 mb-4 shadow-sm border"
            style="border-radius: var(--radius-xl); border-color: var(--border-color) !important;">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h2 class="fw-bold mb-1"><?= $job['title'] ?></h2>
                    <p class="text-primary fs-5 mb-0"><?= $job['company'] ?></p>
                </div>
                <span
                    class="badge bg-success bg-opacity-10 text-success px-3 py-2 border border-success border-opacity-25"><?= $job['type'] ?></span>
            </div>

            <div class="row g-3 mb-5 py-4 border-top border-bottom">
                <div class="col-md-4">
                    <small class="text-muted d-block">Location</small>
                    <span class="fw-semibold"><i class="bi bi-geo-alt"></i> <?= $job['location'] ?></span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Offered Salary</small>
                    <span class="fw-semibold text-primary"><?= $job['salary'] ?> / Month</span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Category</small>
                    <span class="fw-semibold"><?= $job['category'] ?></span>
                </div>
            </div>

            <div class="mb-5">
                <h5 class="fw-bold mb-3">Job Description</h5>
                <p class="text-muted lh-lg"><?= $job['description'] ?></p>
            </div>

            <div class="mb-5">
                <h5 class="fw-bold mb-3">Requirements</h5>
                <p class="text-muted lh-lg"><?= nl2br($job['requirements']) ?></p>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                <?php if (isset($hasApplied) && $hasApplied): ?>
                    <button class="btn btn-success btn-lg px-5 fw-bold" disabled><i
                            class="bi bi-check-circle me-2"></i>Already Applied</button>
                <?php else: ?>
                    <button class="btn btn-primary btn-lg px-5 fw-bold" data-bs-toggle="modal"
                        data-bs-target="#applyModal">Apply for this Position</button>
                <?php endif; ?>

                <?php if (session()->get('user_role') === 'seeker'): ?>
                    <?php if (isset($hasSaved) && $hasSaved): ?>
                        <a href="<?= base_url('seeker/unsave-job/' . $job['id']) ?>"
                            class="btn btn-light text-primary border shadow-sm btn-lg px-4"><i
                                class="bi bi-bookmark-fill me-2"></i> Saved</a>
                    <?php else: ?>
                        <a href="<?= base_url('seeker/save-job/' . $job['id']) ?>"
                            class="btn btn-outline-secondary btn-lg px-4"><i class="bi bi-bookmark me-2"></i> Save Job</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary btn-lg px-4"><i
                            class="bi bi-bookmark me-2"></i> Save Job</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sidebar / Company Info -->
    <div class="col-md-4">
        <div class="card p-4 mb-4 shadow-sm border"
            style="border-radius: var(--radius-lg); border-color: var(--border-color) !important;">
            <h5 class="fw-bold mb-4">Company Overview</h5>
            <div class="d-flex align-items-center mb-4">
                <div class="bg-light rounded p-3 me-3 opacity-75">🏢</div>
                <div>
                    <p class="fw-bold mb-0"><?= $job['company'] ?></p>
                    <small class="text-muted">Verified Enterprise</small>
                </div>
            </div>
            <p class="text-muted small">This is a verified employer on Jobs in Kolar. Your applications are secure and
                handled directly by the recruitment team.</p>
            <hr>
            <div class="small">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Posted on:</span>
                    <span><?= date('M d, Y', strtotime($job['created_at'])) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Applicants:</span>
                    <span class="fw-bold text-success">12</span>
                </div>
            </div>
        </div>

        <div class="card bg-primary bg-opacity-10 p-4 shadow-sm border"
            style="border-radius: var(--radius-lg); border-color: var(--primary-light) !important;">
            <h6 class="fw-bold text-primary mb-2">Safety Tip</h6>
            <p class="small text-muted mb-0">Never pay any registration fee or security deposit to employers. Official
                job portals never ask for money for job placement.</p>
        </div>
    </div>
</div>

<!-- Apply Modal -->
<div class="modal fade" id="applyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Quick Apply</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="<?= base_url('seeker/apply/' . $job['id']) ?>" method="post"
                    enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Resume (PDF/DOCX)</label>
                        <input type="file" name="resume" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Cover Note (Optional)</label>
                        <textarea name="note" class="form-control" rows="3"
                            placeholder="Why are you a good fit?"></textarea>
                    </div>
                    <?php if (!session()->get('logged_in')): ?>
                        <div class="alert alert-warning small">You must be <a href="<?= base_url('login') ?>">logged in</a>
                            as a Job Seeker to apply.</div>
                    <?php else: ?>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Submit Application</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>