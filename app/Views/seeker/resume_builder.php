<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Resume Builder</h4>
            <div class="d-flex gap-2">
                <form action="<?= base_url('seeker/resume-builder/import-profile') ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-light btn-sm fw-bold border">
                        <i class="bi bi-person-check me-1"></i> Import Profile
                    </button>
                </form>
                <button type="button" class="btn btn-light btn-sm fw-bold border" data-bs-toggle="modal" data-bs-target="#importFileModal">
                    <i class="bi bi-file-earmark-arrow-up me-1"></i> Import From File
                </button>
                <a href="<?= base_url('seeker/resume-builder/preview') ?>" class="btn btn-outline-primary btn-sm fw-bold">
                    <i class="bi bi-eye me-1"></i> Preview & Print
                </a>
            </div>
        </div>

        <!-- Import From File Modal -->
        <div class="modal fade" id="importFileModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header border-bottom-0">
                        <h5 class="modal-title fw-bold">Import From File</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?= base_url('seeker/resume-builder/import-file') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="modal-body">
                            <p class="small text-muted mb-4">Upload your existing resume (PDF or DOCX). Our system will attempt to extract your professional details automatically.</p>
                            <input type="file" name="resume_file" class="form-control" required>
                            <div class="form-text small mt-2">Maximum file size: 2MB.</div>
                        </div>
                        <div class="modal-footer border-top-0">
                            <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary fw-bold">Scan & Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4 mb-4">
            <form action="<?= base_url('seeker/resume-builder/save') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="row g-4">
                    <!-- Professional Summary -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold small text-muted">PROFESSIONAL SUMMARY</label>
                        <textarea name="bio" class="form-control" rows="3" placeholder="Write a short bio about your professional background and goals..."><?= esc($user['bio'] ?? '') ?></textarea>
                    </div>

                    <!-- Education -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold small text-muted">EDUCATION</label>
                        <textarea name="education" class="form-control" rows="4" placeholder="e.g. B.Com From Kolar Degree College (2020-2023) - 75%"><?= esc($user['education'] ?? '') ?></textarea>
                        <div class="form-text small">List your degrees, institutions, and years.</div>
                    </div>

                    <!-- Experience -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold small text-muted">WORK EXPERIENCE</label>
                        <textarea name="experience" class="form-control" rows="5" placeholder="e.g. Data Entry Operator at local firm (2 years) - Managed daily records..."><?= esc($user['experience'] ?? '') ?></textarea>
                        <div class="form-text small">Describe your previous roles and responsibilities.</div>
                    </div>

                    <!-- Skills (Sync with Profile) -->
                    <div class="col-md-12">
                        <label class="form-label fw-bold small text-muted">KEY SKILLS</label>
                        <input type="text" name="skills" class="form-control" value="<?= esc($user['skills'] ?? '') ?>" placeholder="e.g. Excel, Tally, Communication">
                        <div class="form-text small">Separate skills with commas.</div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top d-flex justify-content-between">
                    <p class="small text-muted mb-0">Changes saved here will reflect in your professional profile.</p>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Save Resume Details</button>
                </div>
            </form>
        </div>

        <!-- Tips Section -->
        <div class="alert alert-info border-0 shadow-sm d-flex small">
            <i class="bi bi-lightbulb fs-4 me-3"></i>
            <div>
                <h6 class="fw-bold mb-1">Resume Tip</h6>
                <p class="mb-0 text-muted">Keep your summary concise and highlight your local connection to Kolar. Employers in the region value reliability and local presence.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
