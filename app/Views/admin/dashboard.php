<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="bi bi-speedometer2 text-primary me-2"></i> Admin Overview</h4>
            <span class="text-muted small"><?= date('l, F j, Y') ?></span>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card hover-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="text-muted small fw-bold mb-0">Total Users</h6>
                        <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-3"><i
                                class="bi bi-people-fill"></i></div>
                    </div>
                    <h2 class="fw-bold mb-1 text-dark"><?= $totalUsers ?></h2>
                    <p class="small text-muted mb-0">Registered accounts</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card hover-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="text-muted small fw-bold mb-0">Employers</h6>
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-3"><i
                                class="bi bi-buildings-fill"></i></div>
                    </div>
                    <h2 class="fw-bold mb-1 text-dark"><?= $totalEmployers ?></h2>
                    <p class="small text-warning fw-bold mb-0"><i class="bi bi-exclamation-circle"></i>
                        <?= $pendingEmployers ?> Pending</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card hover-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="text-muted small fw-bold mb-0">Job Listings</h6>
                        <div class="bg-danger bg-opacity-10 text-danger p-2 rounded-3"><i
                                class="bi bi-briefcase-fill"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-1 text-dark"><?= $totalJobs ?></h2>
                    <p class="small text-muted mb-0">Live postings</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 h-100 border-0 shadow-sm"
                    style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%); border-radius: var(--radius-lg);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="text-white text-opacity-75 small fw-bold mb-0">Applications</h6>
                        <div class="bg-white bg-opacity-25 text-white p-2 rounded-3"><i
                                class="bi bi-file-earmark-text-fill"></i></div>
                    </div>
                    <h2 class="fw-bold mb-1 text-white"><?= $totalApplications ?></h2>
                    <p class="small text-white text-opacity-75 mb-0">Total submissions</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Jobs for Review -->
            <div class="col-md-7">
                <div class="card shadow-sm mb-4 border"
                    style="border-radius: var(--radius-lg); overflow: hidden; border-color: var(--border-color) !important;">
                    <div
                        class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Recent Job Posts</h6>
                        <a href="<?= base_url('admin/jobs') ?>"
                            class="small fw-bold text-decoration-none btn btn-sm btn-outline-primary rounded-pill px-3">View
                            All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light small text-muted">
                                <tr>
                                    <th class="ps-4 py-3">Title</th>
                                    <th class="py-3">Company</th>
                                    <th class="text-end pe-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jobsForReview)): ?>
                                    <?php foreach ($jobsForReview as $job): ?>
                                        <tr>
                                            <td class="ps-4 py-3 text-dark fw-bold small"><?= esc($job['title']) ?></td>
                                            <td class="py-3 small text-muted"><?= esc($job['company_name']) ?></td>
                                            <td class="text-end pe-4 py-3">
                                                <a href="<?= base_url('admin/jobs/status/' . $job['id'] . '/active') ?>"
                                                    class="btn btn-sm btn-success rounded-pill px-3 py-1 me-1 shadow-sm"><i
                                                        class="bi bi-check-lg"></i></a>
                                                <a href="<?= base_url('admin/jobs/status/' . $job['id'] . '/deleted') ?>"
                                                    class="btn btn-sm btn-danger rounded-pill px-3 py-1 shadow-sm"><i
                                                        class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted small">
                                            <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                                            No recent job posts for review.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Employer Verifications -->
            <div class="col-md-5">
                <div class="card shadow-sm mb-4 border"
                    style="border-radius: var(--radius-lg); overflow: hidden; border-color: var(--border-color) !important;">
                    <div
                        class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Pending Verifications</h6>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($verifications)): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($verifications as $v): ?>
                                    <li class="list-group-item p-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="bi bi-building"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark small"><?= esc($v['company_name']) ?></div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">Applied:
                                                        <?= date('d M', strtotime($v['created_at'])) ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="<?= base_url('admin/employers/verify/' . $v['id']) ?>"
                                                class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">Review</a>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="p-5 text-center text-muted small">
                                <i class="bi bi-shield-check fs-2 d-block mb-2 text-success opacity-50"></i>
                                All employers are verified!
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-light border-0 py-3 text-center border-top">
                        <a href="<?= base_url('admin/employers') ?>"
                            class="btn btn-outline-secondary btn-sm w-100 fw-bold rounded-pill">Manage All Employers</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>