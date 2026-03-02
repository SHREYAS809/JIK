<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Manage Job Listings</h4>
            <a href="<?= base_url('employer/post-job') ?>" class="btn btn-primary fw-bold">+ Post New Job</a>
        </div>

        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light small fw-bold text-muted">
                        <tr>
                            <th class="ps-4">Job Details</th>
                            <th>Date Posted</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($jobs)): ?>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold"><?= esc($job['title']) ?></div>
                                        <div class="text-muted small"><?= esc($job['category']) ?> • <?= esc($job['type']) ?></div>
                                    </td>
                                    <td><?= date('d M, Y', strtotime($job['created_at'])) ?></td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3">Active</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="<?= base_url('employer/applicants/' . $job['id']) ?>" class="btn btn-sm btn-outline-primary px-3 fw-bold">Applicants</a>
                                            <button type="button" class="btn btn-sm btn-outline-secondary px-3 fw-bold">Edit</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <p class="mb-0">You have no active job listings.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
