<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Manage Job Seekers</h4>

        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light small fw-bold text-muted">
                        <tr>
                            <th class="ps-4">Seeker Name</th>
                            <th>Email Address</th>
                            <th>Joined On</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($seekers)): ?>
                            <?php foreach ($seekers as $s): ?>
                                <tr>
                                    <td class="ps-4 fw-bold small"><?= esc($s['name']) ?></td>
                                    <td class="small"><?= esc($s['email']) ?></td>
                                    <td class="small text-muted"><?= date('d M Y', strtotime($s['created_at'])) ?></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="<?= base_url('admin/seekers/edit/' . $s['id']) ?>"
                                                class="btn btn-sm btn-outline-primary fw-bold" title="Edit Seeker"><i
                                                    class="bi bi-pencil"></i></a>
                                            <a href="<?= base_url('admin/seekers/profile/' . $s['id']) ?>"
                                                class="btn btn-sm btn-outline-primary fw-bold" title="View Profile"><i
                                                    class="bi bi-eye"></i></a>
                                            <a href="<?= base_url('admin/seekers/delete/' . $s['id']) ?>"
                                                class="btn btn-sm btn-outline-danger fw-bold" title="Delete User"
                                                onclick="return confirm('Delete this seeker?')"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No job seekers registered yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>