<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="bi bi-building text-danger me-2"></i> Company Profile</h4>
            <?php if ($employer['verified_status'] === 'verified'): ?>
                <span
                    class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                    <i class="bi bi-patch-check-fill me-1"></i> Verified Business
                </span>
            <?php else: ?>
                <span
                    class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill">
                    <i class="bi bi-clock-history me-1"></i> Verification Pending
                </span>
            <?php endif; ?>
        </div>

        <form action="<?= base_url('employer/profile/save') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <!-- Basic Information Card -->
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                <h5 class="fw-bold mb-4 pb-2 border-bottom text-dark">Basic Information</h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Company Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-briefcase"></i></span>
                            <input type="text" name="company_name" class="form-control border-0 bg-light py-2"
                                value="<?= esc($employer['company_name']) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Industry Type</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-tags"></i></span>
                            <input type="text" name="industry" list="industry-list"
                                class="form-control border-0 bg-light py-2" placeholder="Search or type new industry..."
                                value="<?= esc($employer['industry']) ?>">
                        </div>
                        <datalist id="industry-list">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= esc($cat['name']) ?>">
                                <?php endforeach; ?>
                        </datalist>
                        <small class="text-muted" style="font-size: 0.75rem;">Can't find your industry? Just type it in
                            to add it!</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Company Size</label>
                        <select name="company_size" class="form-select border-0 bg-light py-2">
                            <option value="1-10" <?= $employer['company_size'] == '1-10' ? 'selected' : '' ?>>1-10
                                Employees</option>
                            <option value="11-50" <?= $employer['company_size'] == '11-50' ? 'selected' : '' ?>>11-50
                                Employees</option>
                            <option value="51-200" <?= $employer['company_size'] == '51-200' ? 'selected' : '' ?>>51-200
                                Employees</option>
                            <option value="201-500" <?= $employer['company_size'] == '201-500' ? 'selected' : '' ?>>201-500
                                Employees</option>
                            <option value="500+" <?= $employer['company_size'] == '500+' ? 'selected' : '' ?>>500+
                                Employees</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Founded In (Year)</label>
                        <input type="date" name="founded_date" class="form-control border-0 bg-light py-2"
                            value="<?= esc($employer['founded_date']) ?>">
                    </div>
                </div>
            </div>

            <!-- Contact & Social Card -->
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                <h5 class="fw-bold mb-4 pb-2 border-bottom text-dark">Contact & Social Media</h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Official Website</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-globe"></i></span>
                            <input type="url" name="website" class="form-control border-0 bg-light py-2"
                                placeholder="https://example.com" value="<?= esc($employer['website']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Corporate Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-0 bg-light py-2"
                                placeholder="hr@company.com" value="<?= esc($employer['email']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Phone Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-telephone"></i></span>
                            <input type="tel" name="phone" class="form-control border-0 bg-light py-2"
                                placeholder="+91 00000 00000" value="<?= esc($employer['phone']) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">LinkedIn Profile</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-linkedin"></i></span>
                            <input type="url" name="linkedin" class="form-control border-0 bg-light py-2"
                                placeholder="LinkedIn URL" value="<?= esc($employer['linkedin']) ?>">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-muted text-uppercase">Headquarters Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-geo-alt"></i></span>
                            <textarea name="address" class="form-control border-0 bg-light py-2"
                                rows="2"><?= esc($employer['address']) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- About Company Card -->
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                <h5 class="fw-bold mb-4 pb-2 border-bottom text-dark">About Company</h5>
                <div class="col-md-12">
                    <label class="form-label small fw-bold text-muted text-uppercase">Company Bio (Public
                        Description)</label>
                    <textarea name="bio" class="form-control border-0 bg-light py-2" rows="4"
                        placeholder="Describe your company culture, mission, and what you do..."><?= esc($employer['bio']) ?></textarea>
                </div>
            </div>

            <div class="mt-4 pt-3 pb-5 text-end">
                <button type="reset" class="btn btn-light px-4 fw-bold me-2 rounded-pill">Reset Changes</button>
                <button type="submit" class="btn btn-danger px-5 fw-bold rounded-pill shadow-sm">Save Profile
                    Changes</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>