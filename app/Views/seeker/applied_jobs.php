<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">My Applied Jobs</h4>
        <div class="card border-0 shadow-sm p-4">
            <?php if (!empty($appliedJobs)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light small fw-bold">
                            <tr>
                                <th>Job Title</th>
                                <th>Company</th>
                                <th>Date Applied</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appliedJobs as $app): ?>
                                <tr>
                                    <td><span class="fw-bold"><?= esc($app['title']) ?></span></td>
                                    <td><?= esc($app['company']) ?></td>
                                    <td><?= date('d M Y', strtotime($app['applied_at'])) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $app['status'] == 'shortlisted' ? 'success' : ($app['status'] == 'rejected' ? 'danger' : 'primary') ?> bg-opacity-10 text-<?= $app['status'] == 'shortlisted' ? 'success' : ($app['status'] == 'rejected' ? 'danger' : 'primary') ?> border border-<?= $app['status'] == 'shortlisted' ? 'success' : ($app['status'] == 'rejected' ? 'danger' : 'primary') ?> border-opacity-25 small">
                                            <?= ucfirst($app['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <p class="text-muted">You haven't applied to any jobs yet.</p>
                    <a href="<?= base_url('jobs') ?>" class="btn btn-primary btn-sm">Browse Jobs</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
