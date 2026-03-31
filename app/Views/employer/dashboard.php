<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="bi bi-building text-primary me-2"></i> Employer Dashboard
                <?php if (isset($user['is_premium']) && $user['is_premium']): ?>
                    <span class="badge bg-warning text-dark small ms-2" style="font-size: 0.7rem;"><i
                            class="bi bi-star-fill"></i> PREMIUM</span>
                <?php endif; ?>
            </h4>
            <span class="text-muted small"><?= date('l, F j, Y') ?></span>
        </div>

        <div class="row g-4">
            <!-- Stats Overview -->
            <div class="col-md-4">
                <div class="card hover-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted small fw-bold mb-0">Active Listings</h6>
                        <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-list-check fs-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold text-dark mb-1"><?= $activeListings ?></h2>
                    <p class="small text-muted mb-0">Total jobs currently live</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card hover-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted small fw-bold mb-0">Total Applicants</h6>
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-people fs-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold text-dark mb-1"><?= $totalApplicants ?></h2>
                    <p class="small text-muted mb-0">Across all job posts</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 bg-primary bg-opacity-10 border"
                    style="border-radius: var(--radius-lg); border-color: var(--primary-light) !important;">
                    <h6 class="text-primary small fw-bold mb-3"><i class="bi bi-lightning-fill"></i> Quick Actions</h6>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('employer/post-job') ?>"
                            class="btn btn-primary rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-plus-circle me-1"></i> Post a Job
                        </a>
                        <a href="<?= base_url('employer/applicants') ?>"
                            class="btn btn-outline-primary rounded-pill fw-bold bg-white text-primary btn-sm border-0 shadow-sm">
                            View All Applicants
                        </a>
                    </div>
                </div>
            </div>

            <!-- Active Listings Table -->
            <div class="col-md-12">
                <div class="card shadow-sm mt-2 border"
                    style="border-radius: var(--radius-lg); overflow: hidden; border-color: var(--border-color) !important;">
                    <div
                        class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Recent Job Listings</h5>
                        <a href="<?= base_url('employer/manage-jobs') ?>"
                            class="btn btn-sm btn-outline-secondary rounded-pill fw-bold small">View All <i
                                class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle m-0">
                                <thead class="bg-light small fw-bold text-muted">
                                    <tr>
                                        <th class="ps-4 py-3">Job Title</th>
                                        <th class="py-3">Category</th>
                                        <th class="py-3">Applicants</th>
                                        <th class="py-3">Status</th>
                                        <th class="text-end pe-4 py-3">Manage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($listings)): ?>
                                        <?php foreach ($listings as $job): ?>
                                            <tr>
                                                <td class="ps-4 py-3">
                                                    <div class="fw-bold text-dark"><?= esc($job['title']) ?></div>
                                                    <div class="text-muted small"><i class="bi bi-geo-alt"></i>
                                                        <?= esc($job['location']) ?></div>
                                                </td>
                                                <td class="py-3"><span
                                                        class="badge bg-light text-dark border fw-normal"><?= esc($job['category']) ?></span>
                                                </td>
                                                <td class="py-3">
                                                    <span
                                                        class="badge bg-primary bg-opacity-10 text-primary fw-bold rounded-pill px-3 py-2">
                                                        <i class="bi bi-person-lines-fill me-1"></i>
                                                        <?= $job['applicant_count'] ?> Applicants
                                                    </span>
                                                </td>
                                                <td class="py-3">
                                                    <span class="badge bg-success text-white small rounded-pill shadow-sm px-3">
                                                        <i class="bi bi-circle-fill"
                                                            style="font-size: 0.5rem; vertical-align: middle; margin-right: 2px;"></i>
                                                        Active
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4 py-3">
                                                    <a href="<?= base_url('employer/applicants/' . $job['id']) ?>"
                                                        class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-4 hover-shadow">Manage</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted small">
                                                <div class="d-flex flex-column align-items-center justify-content-center">
                                                    <i
                                                        class="bi bi-file-earmark-plus display-4 text-muted opacity-25 mb-3"></i>
                                                    <p class="mb-3 fs-6">No jobs posted yet. Start hiring by adding your
                                                        first listing.</p>
                                                    <a href="<?= base_url('employer/post-job') ?>"
                                                        class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                                                        <i class="bi bi-plus-lg me-2"></i> Create Listing
                                                    </a>
                                                </div>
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