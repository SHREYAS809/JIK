<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Sidebar -->
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>

    <!-- Main Content -->
    <div class="col-md-9">
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h6 class="text-muted small fw-bold mb-3">Total Applications</h6>
                    <h2 class="fw-bold text-primary mb-1"><?= $totalApplications ?></h2>
                    <p class="small text-muted mb-0">Jobs you've applied to</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h6 class="text-muted small fw-bold mb-3">Shortlisted</h6>
                    <h2 class="fw-bold text-success mb-1"><?= $shortlistedCount ?></h2>
                    <p class="small text-muted mb-0">Review requests from employers</p>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h5 class="fw-bold mb-0">Recent Applications</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead class="bg-light small fw-bold text-muted">
                            <tr>
                                <th class="ps-4">Job Title</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($appliedJobs)): ?>
                                <?php foreach (array_slice($appliedJobs, 0, 5) as $application): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold"><?= esc($application['title']) ?></div>
                                            <div class="text-muted small"><?= esc($application['company']) ?></div>
                                        </td>
                                        <td>
                                            <?php 
                                                $statusClass = 'bg-secondary';
                                                if ($application['status'] === 'shortlisted') $statusClass = 'bg-success';
                                                if ($application['status'] === 'rejected') $statusClass = 'bg-danger';
                                            ?>
                                            <span class="badge <?= $statusClass ?> bg-opacity-10 text-<?= str_replace('bg-', '', $statusClass) ?> small border border-<?= str_replace('bg-', '', $statusClass) ?> border-opacity-25">
                                                <?= ucfirst($application['status']) ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="<?= base_url('job-details/' . $application['job_id']) ?>" class="btn btn-outline-secondary btn-sm fw-bold">Details</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted small">
                                        No recent activity. <a href="<?= base_url('jobs') ?>" class="text-primary fw-bold text-decoration-none">Search Jobs</a>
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
