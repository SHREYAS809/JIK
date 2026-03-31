<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Job Moderation</h4>

        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light small fw-bold text-muted">
                        <tr>
                            <th class="ps-4">Job Listing</th>
                            <th>Employer</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($jobs)): ?>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold small"><?= esc($job['title']) ?></div>
                                        <div class="text-muted x-small"><?= esc($job['location']) ?> • <?= esc($job['type']) ?>
                                        </div>
                                    </td>
                                    <td><span class="small fw-bold"><?= esc($job['company_name']) ?></span></td>
                                    <td>
                                        <span
                                            class="badge <?= $job['status'] == 'active' ? 'bg-success' : 'bg-secondary' ?> bg-opacity-10 <?= $job['status'] == 'active' ? 'text-success' : 'text-secondary' ?> px-3">
                                            <?= ucfirst(esc($job['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="<?= base_url('admin/jobs/edit/' . $job['id']) ?>"
                                                class="btn btn-sm btn-outline-primary fw-bold" title="Edit Listing"><i
                                                    class="bi bi-pencil"></i></a>
                                            <?php if ($job['status'] != 'active'): ?>
                                                <a href="<?= base_url('admin/jobs/status/' . $job['id'] . '/active') ?>"
                                                    class="btn btn-sm btn-outline-success fw-bold" title="Approve"><i
                                                        class="bi bi-check-circle"></i></a>
                                            <?php endif; ?>
                                            <a href="<?= base_url('admin/jobs/status/' . $job['id'] . '/deleted') ?>"
                                                class="btn btn-sm btn-outline-danger fw-bold" title="Delete"
                                                onclick="return confirm('Archive this listing?')"><i
                                                    class="bi bi-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No jobs found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>