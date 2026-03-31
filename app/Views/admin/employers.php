<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Manage Employers</h4>

        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light small fw-bold text-muted">
                        <tr>
                            <th class="ps-4">Company Details</th>
                            <th>Contact Info</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($employers)): ?>
                            <?php foreach ($employers as $e): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="fw-bold small me-2"><?= esc($e['company_name']) ?></div>
                                            <?php if (isset($e['is_premium']) && $e['is_premium']): ?>
                                                <span class="badge bg-warning text-dark x-small px-2"><i
                                                        class="bi bi-star-fill me-1"></i>PREMIUM</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted x-small"><?= esc($e['address'] ?: 'Address not set') ?></div>
                                    </td>
                                    <td>
                                        <div class="small"><?= esc($e['email']) ?></div>
                                        <div class="text-muted x-small"><?= esc($e['phone'] ?: 'No phone') ?></div>
                                    </td>
                                    <td>
                                        <span
                                            class="badge <?= $e['verified_status'] == 'verified' ? 'bg-success' : 'bg-warning' ?> bg-opacity-10 <?= $e['verified_status'] == 'verified' ? 'text-success' : 'text-warning' ?> border <?= $e['verified_status'] == 'verified' ? 'border-success' : 'border-warning' ?> border-opacity-25 px-3">
                                            <?= ucfirst(esc($e['verified_status'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="<?= base_url('admin/employers/edit/' . $e['id']) ?>"
                                                class="btn btn-sm btn-outline-primary fw-bold" title="Edit Employer"><i
                                                    class="bi bi-pencil"></i></a>
                                            <?php if ($e['verified_status'] == 'pending'): ?>
                                                <a href="<?= base_url('admin/employers/verify/' . $e['id']) ?>"
                                                    class="btn btn-sm btn-outline-success fw-bold" title="Verify User"><i
                                                        class="bi bi-patch-check"></i></a>
                                            <?php endif; ?>
                                            <a href="<?= base_url('admin/employers/delete/' . $e['id']) ?>"
                                                class="btn btn-sm btn-outline-danger fw-bold" title="Delete User"
                                                onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No employers found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>