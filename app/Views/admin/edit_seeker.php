<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Edit Job Seeker</h4>

        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <form action="<?= base_url('admin/seekers/update/' . $seeker['id']) ?>" method="post">
                <?= csrf_field() ?>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Full Name</label>
                        <input type="text" name="name" class="form-control border-0 bg-light"
                            value="<?= esc($seeker['name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Email</label>
                        <input type="email" name="email" class="form-control border-0 bg-light"
                            value="<?= esc($seeker['email']) ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Phone</label>
                        <input type="text" name="phone" class="form-control border-0 bg-light"
                            value="<?= esc($seeker['phone']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Premium Status</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_premium" id="isPrem"
                                <?= $seeker['is_premium'] ? 'checked' : '' ?>>
                            <label class="form-check-label fw-bold" for="isPrem">Premium Access</label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Qualification</label>
                    <input type="text" name="qualification" class="form-control border-0 bg-light"
                        value="<?= esc($seeker['qualification']) ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Update Seeker</button>
                    <a href="<?= base_url('admin/seekers') ?>" class="btn btn-light px-4 fw-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>