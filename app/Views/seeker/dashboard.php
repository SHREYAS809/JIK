<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Sidebar -->
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>

    <!-- Main Content -->
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="bi bi-person-badge text-primary me-2"></i> Employee Dashboard</h4>
            <span class="text-muted small"><?= date('l, F j, Y') ?></span>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card hover-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted small fw-bold mb-0">Total Applications</h6>
                        <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-send-check fs-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold text-dark mb-1"><?= $totalApplications ?></h2>
                    <p class="small text-muted mb-0">Jobs you've applied to</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card hover-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-muted small fw-bold mb-0">Shortlisted</h6>
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 45px; height: 45px;">
                            <i class="bi bi-star-fill fs-5"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold text-dark mb-1"><?= $shortlistedCount ?></h2>
                    <p class="small text-muted mb-0">Review requests from employers</p>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border"
            style="border-radius: var(--radius-lg); overflow: hidden; border-color: var(--border-color) !important;">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Recent Applications</h5>
                <a href="<?= base_url('seeker/applied-jobs') ?>"
                    class="btn btn-sm btn-outline-secondary rounded-pill fw-bold small">View All <i
                        class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead class="bg-light small fw-bold text-muted">
                            <tr>
                                <th class="ps-4 py-3">Job Title</th>
                                <th class="py-3">Status</th>
                                <th class="text-end pe-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($appliedJobs)): ?>
                                <?php foreach (array_slice($appliedJobs, 0, 5) as $application): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="fw-bold text-dark"><?= esc($application['title']) ?></div>
                                            <div class="text-muted small"><i class="bi bi-building"></i>
                                                <?= esc($application['company']) ?></div>
                                            <div class="text-muted small mt-1"><i class="bi bi-cash"></i>
                                                <?= esc($application['salary'] ?? 'Not specified') ?></div>
                                        </td>
                                        <td class="py-3">
                                            <?php
                                            $statusClass = 'bg-secondary';
                                            $icon = 'bi-clock';
                                            if ($application['status'] === 'shortlisted') {
                                                $statusClass = 'bg-success';
                                                $icon = 'bi-check-circle-fill';
                                            }
                                            if ($application['status'] === 'rejected') {
                                                $statusClass = 'bg-danger';
                                                $icon = 'bi-x-circle-fill';
                                            }
                                            ?>
                                            <span
                                                class="badge <?= $statusClass ?> bg-opacity-10 text-<?= str_replace('bg-', '', $statusClass) ?> small px-3 py-2 rounded-pill fw-bold border border-<?= str_replace('bg-', '', $statusClass) ?> border-opacity-25">
                                                <i class="bi <?= $icon ?> me-1"></i> <?= ucfirst($application['status']) ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4 py-3">
                                            <a href="<?= base_url('job-details/' . $application['job_id']) ?>"
                                                class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-4 hover-shadow">Details</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted small">
                                        <div class="d-flex flex-column align-items-center justify-content-center">
                                            <i class="bi bi-file-earmark-break display-4 text-muted opacity-25 mb-3"></i>
                                            <p class="mb-3 fs-6">No recent applications found. Start exploring!</p>
                                            <a href="<?= base_url('jobs') ?>"
                                                class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                                                <i class="bi bi-search me-2"></i> Browse Jobs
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
<?= $this->endSection() ?>