<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Company Profile</h4>
        
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 16px;">
            <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                <div class="bg-primary bg-opacity-10 p-4 rounded-circle me-4">
                    <i class="bi bi-building text-primary fs-1"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1"><?= esc($employer['company_name']) ?></h5>
                    <p class="text-muted small mb-0"><i class="bi bi-geo-alt me-1"></i> <?= esc($employer['address'] ?: 'Address not set') ?></p>
                </div>
            </div>

            <form action="<?= base_url('employer/profile/save') ?>" method="post">
                <?= csrf_field() ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Company Name</label>
                        <input type="text" name="company_name" class="form-control border-0 bg-light" value="<?= esc($employer['company_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Industry Type</label>
                        <select class="form-select border-0 bg-light">
                            <option>Manufacturing</option>
                            <option>Information Technology</option>
                            <option>Agriculture</option>
                            <option>Logistics</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-muted text-uppercase">Headquarters Address</label>
                        <textarea name="address" class="form-control border-0 bg-light" rows="3"><?= esc($employer['address']) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Company Website</label>
                        <input type="url" class="form-control border-0 bg-light" placeholder="https://example.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Contact Email</label>
                        <input type="email" class="form-control border-0 bg-light" placeholder="hr@company.com">
                    </div>
                </div>
                <div class="mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
