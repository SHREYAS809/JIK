<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Admin Overview</h4>
        
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 16px;">
                    <h6 class="text-muted small fw-bold mb-2">Total Users</h6>
                    <h2 class="fw-bold mb-1 text-primary"><?= $totalUsers ?></h2>
                    <p class="small text-muted mb-0">Registered accounts</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 16px;">
                    <h6 class="text-muted small fw-bold mb-2">Employers</h6>
                    <h2 class="fw-bold mb-1 text-success"><?= $totalEmployers ?></h2>
                    <p class="small text-muted mb-0"><?= $pendingEmployers ?> Pending Verification</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 16px;">
                    <h6 class="text-muted small fw-bold mb-2">Job Listings</h6>
                    <h2 class="fw-bold mb-1 text-info"><?= $totalJobs ?></h2>
                    <p class="small text-muted mb-0">Live postings</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 16px;">
                    <h6 class="fw-bold mb-2 text-muted small">Applications</h6>
                    <h2 class="fw-bold mb-1 text-warning"><?= $totalApplications ?></h2>
                    <p class="small text-muted mb-0">Total submissions</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Jobs for Review -->
            <div class="col-md-7">
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Recent Job Posts</h6>
                        <a href="<?= base_url('admin/jobs') ?>" class="small text-decoration-none">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light small text-muted">
                                <tr>
                                    <th class="ps-3">Title</th>
                                    <th>Company</th>
                                    <th class="text-end pe-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jobsForReview)): ?>
                                    <?php foreach ($jobsForReview as $job): ?>
                                        <tr>
                                            <td class="ps-3 small fw-bold"><?= esc($job['title']) ?></td>
                                            <td class="small"><?= esc($job['company_name']) ?></td>
                                            <td class="text-end pe-3">
                                                <a href="<?= base_url('admin/jobs/status/'.$job['id'].'/active') ?>" class="btn btn-sm btn-link text-success p-0 me-2"><i class="bi bi-check-circle"></i></a>
                                                <a href="<?= base_url('admin/jobs/status/'.$job['id'].'/deleted') ?>" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small">No recent job posts.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Employer Verifications -->
            <div class="col-md-5">
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Pending Verifications</h6>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($verifications)): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($verifications as $v): ?>
                                    <li class="list-group-item p-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold small"><?= esc($v['company_name']) ?></div>
                                                <div class="text-muted" style="font-size: 0.75rem;">Applied: <?= date('d M', strtotime($v['created_at'])) ?></div>
                                            </div>
                                            <a href="<?= base_url('admin/employers/verify/'.$v['id']) ?>" class="btn btn-sm btn-primary rounded-pill px-3">Verify</a>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="p-4 text-center text-muted small">No pending verifications.</div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-white border-0 py-3 text-center border-top">
                        <a href="<?= base_url('admin/employers') ?>" class="btn btn-outline-secondary btn-sm w-100 fw-bold">Manage All Employers</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
