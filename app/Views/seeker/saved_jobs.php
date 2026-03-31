<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Saved Jobs</h4>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4 pb-2 pt-2">
                <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close pb-2 pt-2" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($savedJobs)): ?>
            <div class="card border-0 shadow-sm p-5 text-center">
                <div class="mb-4">
                    <i class="bi bi-bookmark-heart text-muted" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold">No saved jobs yet</h5>
                <p class="text-muted small">Save jobs that interest you to apply for them later. Your bookmarked listings
                    will appear here.</p>
                <div class="mt-3">
                    <a href="<?= base_url('jobs') ?>" class="btn btn-primary px-4 fw-bold">Explore Jobs</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($savedJobs as $job): ?>
                    <div class="col-12 mb-3">
                        <div class="card border-0 shadow-sm p-4 hover-shadow transition">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center mb-2">
                                        <h5 class="fw-bold m-0 me-3 text-primary"><?= esc($job['title']) ?></h5>
                                        <span
                                            class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 small"><?= esc($job['category']) ?></span>
                                    </div>
                                    <p class="text-muted mb-3"><i class="bi bi-building"></i>
                                        <?= esc($job['company'] ?? 'Unknown Company') ?> • <i class="bi bi-geo-alt"></i>
                                        <?= esc($job['location']) ?></p>
                                    <div class="d-flex gap-3 small text-muted">
                                        <span><strong class="text-dark"><?= esc($job['salary']) ?></strong></span>
                                        <span>•</span>
                                        <span><?= esc($job['type']) ?></span>
                                        <span>•</span>
                                        <span>Saved
                                            <?= esc(date('M d, Y', strtotime($job['saved_at'] ?? $job['created_at']))) ?></span>
                                    </div>
                                </div>
                                <div
                                    class="col-md-4 text-md-end mt-3 mt-md-0 d-flex justify-content-md-end align-items-center gap-2">
                                    <a href="<?= base_url('seeker/unsave-job/' . $job['id']) ?>"
                                        class="btn btn-light text-primary border-0 shadow-sm" title="Unsave Job">
                                        <i class="bi bi-bookmark-fill"></i>
                                    </a>
                                    <a href="<?= base_url('job-details/' . $job['id']) ?>"
                                        class="btn btn-outline-primary px-4 fw-bold">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>
<?= $this->endSection() ?>