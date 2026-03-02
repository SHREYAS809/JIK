<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold border-start border-primary border-4 ps-3">Post a New Job Opening</h4>
            <a href="<?= base_url('employer/dashboard') ?>" class="btn btn-outline-secondary btn-sm fw-bold">Back to Dashboard</a>
        </div>

        <div class="card border-0 shadow-sm p-5" style="border-radius: 16px;">
            <form action="<?= base_url('employer/save-job') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-muted text-uppercase">Job Title</label>
                        <input type="text" name="title" class="form-control form-control-lg border-0 bg-light" placeholder="e.g. Senior Accountant, Production Manager" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Category</label>
                        <select name="category" class="form-select border-0 bg-light" required>
                            <option value="">Select Category</option>
                            <option value="Office">Office & Administration</option>
                            <option value="Industrial">Industrial & Manufacturing</option>
                            <option value="Retail">Retail & Sales</option>
                            <option value="Technical">Technical & IT</option>
                            <option value="Healthcare">Healthcare</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Job type</label>
                        <select name="type" class="form-select border-0 bg-light" required>
                            <option value="full-time">Full-time</option>
                            <option value="part-time">Part-time</option>
                            <option value="contract">Contract</option>
                            <option value="internship">Internship</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Location</label>
                        <input type="text" name="location" class="form-control border-0 bg-light" placeholder="e.g. Kolar Central, Malur" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Salary Range (Optional)</label>
                        <input type="text" name="salary" class="form-control border-0 bg-light" placeholder="e.g. ₹20,000 - ₹30,000">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Job Description</label>
                    <textarea name="description" class="form-control border-0 bg-light" rows="6" placeholder="Describe the responsibilities, requirements, and benefits..." required></textarea>
                </div>

                <div class="d-grid mt-5">
                    <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold shadow-sm" style="border-radius: 12px;">Publish Job Listing</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
