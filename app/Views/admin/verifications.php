<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Pending Verifications</h4>

        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light small fw-bold text-muted">
                        <tr>
                            <th class="ps-4">Company Name</th>
                            <th>Email Address</th>
                            <th>Requested On</th>
                            <th class="text-end pe-4">Verification</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($verifications)): ?>
                            <?php foreach ($verifications as $v): ?>
                                <tr>
                                    <td class="ps-4 fw-bold small"><?= esc($v['company_name']) ?></td>
                                    <td class="small"><?= esc($v['email']) ?></td>
                                    <td class="small text-muted"><?= date('d M Y', strtotime($v['created_at'])) ?></td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('admin/employers/verify/'.$v['id']) ?>" class="btn btn-primary btn-sm fw-bold rounded-pill px-3">Approve Verification</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No pending verifications. All clear!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
