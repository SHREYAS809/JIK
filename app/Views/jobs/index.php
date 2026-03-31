<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Sidebar Filters -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 20px; border-radius: var(--radius-lg);">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0"><i class="bi bi-filter text-primary me-2"></i>Filters</h5>
                <a href="<?= base_url('jobs') ?>" class="small text-decoration-none">Clear</a>
            </div>

            <form action="<?= base_url('jobs') ?>" method="get" id="filterForm">
                <!-- Search -->
                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-3">Keyword Search</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0"
                            placeholder="e.g. Developer, Malur" value="<?= esc($search ?? '') ?>">
                    </div>
                </div>

                <!-- Job Categories -->
                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-2">Industry Category</label>
                    <input type="text" id="catSearch" class="form-control form-control-sm mb-2 border-0 bg-light"
                        placeholder="Search categories...">
                    <div class="filter-scroll" id="catList" style="max-height: 200px; overflow-y: auto;">
                        <?php
                        $db = \Config\Database::connect();
                        $db_categories = $db->table('categories')->get()->getResultArray();
                        foreach ($db_categories as $cat):
                            ?>
                            <div class="form-check small mb-2 category-item">
                                <input class="form-check-input" type="checkbox" name="cat[]" value="<?= $cat['id'] ?>"
                                    id="cat<?= $cat['id'] ?>" <?= (isset($selected_cats) && in_array($cat['id'], $selected_cats)) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="cat<?= $cat['id'] ?>"><?= esc($cat['name']) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <script>
                    document.getElementById('catSearch').addEventListener('keyup', function () {
                        const q = this.value.toLowerCase();
                        document.querySelectorAll('.category-item').forEach(item => {
                            const name = item.querySelector('label').textContent.toLowerCase();
                            item.style.display = name.includes(q) ? 'block' : 'none';
                        });
                    });
                </script>

                <!-- Job Type -->
                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-3">Job Type</label>
                    <div class="form-check small mb-2">
                        <input class="form-check-input" type="checkbox" name="type[]" value="full-time" id="typeFT"
                            <?= (isset($selected_types) && in_array('full-time', $selected_types)) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="typeFT">Full-time</label>
                    </div>
                    <div class="form-check small mb-2">
                        <input class="form-check-input" type="checkbox" name="type[]" value="part-time" id="typePT"
                            <?= (isset($selected_types) && in_array('part-time', $selected_types)) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="typePT">Part-time</label>
                    </div>
                    <div class="form-check small mb-2">
                        <input class="form-check-input" type="checkbox" name="is_women_friendly" value="1" id="typeWF"
                            <?= ($is_women_friendly ?? false) ? 'checked' : '' ?>>
                        <label class="form-check-label text-danger fw-bold" for="typeWF">
                            <i class="bi bi-gender-female me-1"></i>Women Friendly
                        </label>
                    </div>
                </div>

                <!-- Salary Range -->
                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-3">Monthly Salary</label>
                    <select name="salary" class="form-select form-select-sm">
                        <option value="">Any Range</option>
                        <option value="0-10000" <?= ($salary_range == '0-10000') ? 'selected' : '' ?>>Under ₹10,000
                        </option>
                        <option value="10000-20000" <?= ($salary_range == '10000-20000') ? 'selected' : '' ?>>₹10,000 -
                            ₹20,000</option>
                        <option value="20000-35000" <?= ($salary_range == '20000-35000') ? 'selected' : '' ?>>₹20,000 -
                            ₹35,000</option>
                        <option value="35000+" <?= ($salary_range == '35000+') ? 'selected' : '' ?>>Above ₹35,000</option>
                    </select>
                </div>

                <!-- Location -->
                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-3">Location (Taluk)</label>
                    <?php
                    $taluks = $db->table('taluks')->get()->getResultArray();
                    ?>
                    <select name="taluk" class="form-select form-select-sm">
                        <option value="">All Kolar</option>
                        <?php foreach ($taluks as $taluk): ?>
                            <option value="<?= $taluk['id'] ?>" <?= ($selected_taluk == $taluk['id']) ? 'selected' : '' ?>>
                                <?= esc($taluk['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm mt-2">
                    Apply Filters
                </button>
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
            <div class="card border-0 shadow-sm p-4 mb-3 job-card hover-shadow transition">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-2 flex-wrap gap-2">
                            <h5 class="fw-bold m-0 text-primary fs-5"><?= esc($job['title']) ?></h5>
                            <span class="badge bg-primary-light text-primary border border-primary-subtle small px-2 py-1">
                                <?= esc($job['category_name'] ?? $job['category']) ?>
                            </span>
                            <?php if ($job['is_women_friendly']): ?>
                                <span
                                    class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 small px-2 py-1">
                                    <i class="bi bi-gender-female me-1"></i>Women Friendly
                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-muted mb-3 d-flex align-items-center gap-2">
                            <span class="d-flex align-items-center"><i class="bi bi-building me-1"></i>
                                <?= esc($job['company']) ?></span>
                            <span class="text-muted">•</span>
                            <span class="d-flex align-items-center"><i class="bi bi-geo-alt me-1"></i>
                                <?= esc($job['location']) ?></span>
                        </p>
                        <div class="d-flex gap-3 flex-wrap small text-muted">
                            <div class="job-meta-pill">
                                <i class="bi bi-currency-rupee"></i> <?= esc($job['salary']) ?>
                            </div>
                            <div class="job-meta-pill">
                                <i class="bi bi-clock"></i> <?= esc($job['type']) ?>
                            </div>
                            <div class="job-meta-pill">
                                <i class="bi bi-calendar-event"></i> <?= esc(date('M d', strtotime($job['created_at']))) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0 d-flex justify-content-md-end align-items-center gap-2">
                        <?php if (session()->get('user_role') === 'seeker'): ?>
                            <a href="<?= base_url('seeker/save-job/' . $job['id']) ?>"
                                class="btn btn-light <?= in_array($job['id'], $savedJobs ?? []) ? 'text-primary' : 'text-muted' ?> border-0 shadow-xs"
                                title="Save Job">
                                <i class="bi bi-bookmark<?= in_array($job['id'], $savedJobs ?? []) ? '-fill' : '' ?>"></i>
                            </a>
                        <?php endif; ?>
                        <a href="<?= base_url('job-details/' . $job['id']) ?>" class="btn btn-primary px-4 fw-bold">View
                            Details</a>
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
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .1) !important;
    }

    .transition {
        transition: all 0.3s ease;
    }
</style>
<?= $this->endSection() ?>