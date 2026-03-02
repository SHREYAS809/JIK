<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="card border-0 shadow-sm p-5">
            <h4 class="fw-bold mb-4">Manage Your Professional Profile</h4>
            <form action="<?= base_url('seeker/update-profile') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <h6 class="fw-bold text-primary mb-3 mt-2">Basic Information</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?= esc($user['name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= esc($user['phone']) ?>" placeholder="+91 XXXX XXXXXX">
                    </div>
                </div>

                <hr class="my-4 opacity-50">

                <h6 class="fw-bold text-primary mb-3">Resume / CV</h6>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Upload Resume (PDF, DOC, DOCX)</label>
                    <input type="file" name="resume" class="form-control">
                    <div class="form-text small">Max size: 2MB.</div>
                    <?php if ($user['resume_path']): ?>
                        <div class="mt-2 p-2 bg-light rounded d-flex align-items-center">
                            <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                            <span class="small me-3">Current Resume:</span>
                            <a href="<?= base_url($user['resume_path']) ?>" target="_blank" class="small text-decoration-none fw-bold">View Resume</a>
                        </div>
                    <?php endif; ?>
                </div>

                <hr class="my-4 opacity-50">

                <h6 class="fw-bold text-primary mb-3">Education & Experience</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Highest Qualification</label>
                        <select name="qualification" class="form-select">
                            <option value="">Select Qualification</option>
                            <option value="graduate">Graduate</option>
                            <option value="postgraduate">Postgraduate</option>
                            <option value="diploma">Diploma</option>
                            <option value="12th">12th Standard</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Key Skills</label>
                        <input type="text" name="skills" class="form-control" placeholder="e.g. Accounting, Data Entry, Hospitality">
                        <div class="form-text small">Separate skills with commas.</div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="submit" class="btn btn-primary px-5 fw-bold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
