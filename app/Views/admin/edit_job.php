<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Edit Job Listing</h4>

        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
            <form action="<?= base_url('admin/jobs/update/' . $job['id']) ?>" method="post">
                <?= csrf_field() ?>

                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-muted text-uppercase">Job Title</label>
                        <input type="text" name="title" class="form-control border-0 bg-light"
                            value="<?= esc($job['title']) ?>" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Category</label>
                        <select name="category_id" class="form-select border-0 bg-light" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $job['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Job type</label>
                        <select name="type" class="form-select border-0 bg-light" required>
                            <?php foreach (['full-time', 'part-time', 'contract', 'internship'] as $t): ?>
                                <option value="<?= $t ?>" <?= $job['type'] == $t ? 'selected' : '' ?>>
                                    <?= ucfirst($t) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Status</label>
                        <select name="status" class="form-select border-0 bg-light">
                            <option value="active" <?= $job['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="paused" <?= $job['status'] == 'paused' ? 'selected' : '' ?>>Paused</option>
                            <option value="deleted" <?= $job['status'] == 'deleted' ? 'selected' : '' ?>>Deleted/Archived
                            </option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Taluk</label>
                        <select name="taluk_id" class="form-select border-0 bg-light">
                            <option value="">Select Taluk</option>
                            <?php foreach ($taluks as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= $job['taluk_id'] == $t['id'] ? 'selected' : '' ?>>
                                    <?= esc($t['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Specific Location</label>
                        <input type="text" name="location" class="form-control border-0 bg-light"
                            value="<?= esc($job['location']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Salary Range</label>
                        <input type="text" name="salary" class="form-control border-0 bg-light"
                            value="<?= esc($job['salary']) ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_women_friendly" id="isWomen"
                            <?= $job['is_women_friendly'] ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold" for="isWomen">Women Friendly Job?</label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Job Description</label>
                    <textarea name="description" class="form-control border-0 bg-light"
                        rows="10"><?= esc($job['description']) ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Update Job</button>
                    <a href="<?= base_url('admin/jobs') ?>" class="btn btn-light px-4 fw-bold">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>