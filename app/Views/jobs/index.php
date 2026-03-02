<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Sidebar Filters -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 20px;">
            <h5 class="fw-bold mb-4">Filters</h5>
            <form action="<?= base_url('jobs') ?>" method="get">
                <div class="mb-4">
                    <label class="form-label fw-semibold">Job Category</label>
                    <div class="form-check small mb-2">
                        <input class="form-check-input" type="checkbox" name="cat[]" value="gov" id="catGov">
                        <label class="form-check-label" for="catGov">Government</label>
                    </div>
                    <div class="form-check small mb-2">
                        <input class="form-check-input" type="checkbox" name="cat[]" value="pvt" id="catPvt">
                        <label class="form-check-label" for="catPvt">Private Sector</label>
                    </div>
                    <div class="form-check small mb-2">
                        <input class="form-check-input" type="checkbox" name="cat[]" value="health" id="catHealth">
                        <label class="form-check-label" for="catHealth">Healthcare</label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Salary Range</label>
                    <select name="salary" class="form-select form-select-sm">
                        <option value="">Any</option>
                        <option value="0-15k">Under ₹15,000</option>
                        <option value="15k-30k">₹15,000 - ₹30,000</option>
                        <option value="30k+">Above ₹30,000</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Job Type</label>
                    <div class="form-check small mb-2">
                        <input class="form-check-input" type="radio" name="type" value="ft" id="typeFT">
                        <label class="form-check-label" for="typeFT">Full-time</label>
                    </div>
                    <div class="form-check small mb-2">
                        <input class="form-check-input" type="radio" name="type" value="ct" id="typeCT">
                        <label class="form-check-label" for="typeCT">Contract</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-sm fw-bold">Apply Filters</button>
                <a href="<?= base_url('jobs') ?>" class="btn btn-link w-100 btn-sm text-decoration-none mt-2">Clear All</a>
            </form>
        </div>
    </div>

    <!-- Job Listings -->
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><?= count($jobs) ?> Jobs Available in Kolar</h4>
            <select class="form-select form-select-sm w-auto">
                <option>Newest First</option>
                <option>Salary: High to Low</option>
            </select>
        </div>

        <?php foreach ($jobs as $job): ?>
            <div class="card border-0 shadow-sm p-4 mb-3 hover-shadow transition">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-2">
                            <h5 class="fw-bold m-0 me-3 text-primary"><?= $job['title'] ?></h5>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 small"><?= $job['category'] ?></span>
                        </div>
                        <p class="text-muted mb-3"><i class="bi bi-building"></i> <?= $job['company'] ?> • <i class="bi bi-geo-alt"></i> <?= $job['location'] ?></p>
                        <div class="d-flex gap-3 small text-muted">
                            <span><strong class="text-dark"><?= $job['salary'] ?></strong></span>
                            <span>•</span>
                            <span><?= $job['type'] ?></span>
                            <span>•</span>
                            <span>Posted <?= $job['created_at'] ?></span>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="<?= base_url('job-details/' . $job['id']) ?>" class="btn btn-outline-primary px-4 fw-bold">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
        </nav>
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-2px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.1) !important;
    }
    .transition {
        transition: all 0.3s ease;
    }
</style>
<?= $this->endSection() ?>
