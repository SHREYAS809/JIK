<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Edit Employer Profile</h4>

        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <form action="<?= base_url('admin/employers/update/' . $employer['id']) ?>" method="post">
                <?= csrf_field() ?>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Company Name</label>
                        <input type="text" name="company_name" class="form-control border-0 bg-light"
                            value="<?= esc($employer['company_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Email (Read-only)</label>
                        <input type="text" class="form-control border-0 bg-light" value="<?= esc($employer['email']) ?>"
                            readonly>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Verification Status</label>
                        <select name="verified_status" class="form-select border-0 bg-light">
                            <option value="pending" <?= $employer['verified_status'] == 'pending' ? 'selected' : '' ?>
                                >Pending</option>
                            <option value="verified" <?= $employer['verified_status'] == 'verified' ? 'selected' : '' ?>
                                >Verified</option>
                            <option value="suspended" <?= $employer['verified_status'] == 'suspended' ? 'selected' : '' ?>
                                >Suspended</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Premium Status</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_premium" id="isPrem"
                                <?= $employer['is_premium'] ? 'checked' : '' ?>>
                            <label class="form-check-label fw-bold" for="isPrem">Premium Badge Active</label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Company Address</label>
                    <textarea name="address" class="form-control border-0 bg-light"
                        rows="3"><?= esc($employer['address']) ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Update Employer</button>
                    <a href="<?= base_url('admin/employers') ?>" class="btn btn-light px-4 fw-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>