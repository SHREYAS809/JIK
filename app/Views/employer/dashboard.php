<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="row g-4">
            <!-- Stats Overview -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted small fw-bold mb-0">Active Listings</h6>
                        <i class="bi bi-list-check text-primary fs-4"></i>
                    </div>
                    <h2 class="fw-bold text-primary mb-1"><?= $activeListings ?></h2>
                    <p class="small text-muted mb-0">Total jobs currently live</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted small fw-bold mb-0">Total Applicants</h6>
                        <i class="bi bi-people text-success fs-4"></i>
                    </div>
                    <h2 class="fw-bold text-success mb-1"><?= $totalApplicants ?></h2>
                    <p class="small text-muted mb-0">Across all job posts</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100 bg-primary bg-opacity-10 border-primary border-opacity-10">
                    <h6 class="text-primary small fw-bold mb-3">Quick Actions</h6>
                    <a href="<?= base_url('employer/post-job') ?>" class="btn btn-primary w-100 fw-bold mb-2">
                        <i class="bi bi-plus-circle me-1"></i> Post a Job
                    </a>
                    <a href="<?= base_url('employer/applicants') ?>" class="btn btn-outline-primary w-100 fw-bold btn-sm">
                        View All Applicants
                    </a>
                </div>
            </div>

            <!-- Active Listings Table -->
            <div class="col-md-12">
                <div class="card border-0 shadow-sm mt-2">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Recent Job Listings</h5>
                        <a href="<?= base_url('employer/manage-jobs') ?>" class="text-decoration-none small fw-bold">View All <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle m-0">
                                <thead class="bg-light small fw-bold text-muted">
                                    <tr>
                                        <th class="ps-4">Job Title</th>
                                        <th>Category</th>
                                        <th>Applicants</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Manage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($listings)): ?>
                                        <?php foreach ($listings as $job): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="fw-bold"><?= esc($job['title']) ?></div>
                                                    <div class="text-muted small"><?= esc($job['location']) ?></div>
                                                </td>
                                                <td><span class="small"><?= esc($job['category']) ?></span></td>
                                                <td>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary fw-bold">
                                                        <?= $job['applicant_count'] ?> Applicants
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success bg-opacity-10 text-success small border border-success border-opacity-25">
                                                        Active
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <a href="<?= base_url('employer/applicants/' . $job['id']) ?>" class="btn btn-outline-primary btn-sm fw-bold">Manage</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted small">
                                                <p class="mb-3">No jobs posted yet. Start hiring by adding your first listing.</p>
                                                <a href="<?= base_url('employer/post-job') ?>" class="btn btn-outline-primary btn-sm px-4 fw-bold">+ Add Listing</a>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
