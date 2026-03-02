<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold border-start border-primary border-4 ps-3">Job Applicants</h4>
            <a href="<?= base_url('employer/dashboard') ?>" class="btn btn-outline-secondary btn-sm fw-bold">Back to Dashboard</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead class="bg-light small fw-bold text-muted">
                            <tr>
                                <th class="ps-4">Applicant Name</th>
                                <th>Job Applied For</th>
                                <th>Application Date</th>
                                <th>Resume</th>
                                <th class="text-end pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($applicants)): ?>
                                <?php foreach ($applicants as $app): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold"><?= esc($app['name']) ?></td>
                                        <td><?= esc($app['job_title']) ?></td>
                                        <td><?= date('d M Y', strtotime($app['created_at'])) ?></td>
                                        <td><a href="#" class="btn btn-link btn-sm p-0">View Resume</a></td>
                                        <td class="text-end pe-4">
                                            <span class="badge bg-warning bg-opacity-10 text-warning small"><?= ucfirst(esc($app['status'])) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted small">
                                        <p class="mb-0">No applications received yet for this job.</p>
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
