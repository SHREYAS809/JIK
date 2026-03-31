<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="bi bi-people-fill text-danger me-2"></i> Advanced Candidate Search</h4>
            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> PREMIUM ACCESS</span>
        </div>

        <!-- Premier Filter Card -->
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px; background: #fff;">
            <form action="<?= base_url('employer/candidate-search') ?>" method="get" class="row g-4">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Who are you looking for?</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control bg-light border-0"
                            placeholder="Fullstack Developer, Accountant..." value="<?= esc(request()->getGet('q')) ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Preferred Location</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" name="location" class="form-control bg-light border-0"
                            placeholder="e.g. Bangarapet, Kolar" value="<?= esc(request()->getGet('location')) ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted text-uppercase">Notice Period</label>
                    <select name="notice" class="form-select bg-light border-0">
                        <option value="">Any</option>
                        <option value="Immediate" <?= request()->getGet('notice') == 'Immediate' ? 'selected' : '' ?>>
                            Immediate</option>
                        <option value="15 Days" <?= request()->getGet('notice') == '15 Days' ? 'selected' : '' ?>>15 Days
                        </option>
                        <option value="30 Days" <?= request()->getGet('notice') == '30 Days' ? 'selected' : '' ?>>30 Days
                        </option>
                        <option value="45+ Days" <?= request()->getGet('notice') == '45+ Days' ? 'selected' : '' ?>>45+
                            Days</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger w-100 fw-bold py-2"><i
                            class="bi bi-funnel-fill me-1"></i> Apply Filters</button>
                </div>

                <!-- Advanced Options -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-1">Experience Level</label>
                    <select name="exp" class="form-select bg-light border-0 py-2">
                        <option value="">Any Experience</option>
                        <option value="0" <?= request()->getGet('exp') === '0' ? 'selected' : '' ?>>Fresher</option>
                        <option value="1" <?= request()->getGet('exp') == '1' ? 'selected' : '' ?>>1+ Years</option>
                        <option value="3" <?= request()->getGet('exp') == '3' ? 'selected' : '' ?>>3+ Years</option>
                        <option value="5" <?= request()->getGet('exp') == '5' ? 'selected' : '' ?>>5+ Years</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-1">Job Preference</label>
                    <select name="job_type" class="form-select bg-light border-0 py-2">
                        <option value="">Any Job Type</option>
                        <option value="Full-time" <?= request()->getGet('job_type') == 'Full-time' ? 'selected' : '' ?>>
                            Full-time</option>
                        <option value="Part-time" <?= request()->getGet('job_type') == 'Part-time' ? 'selected' : '' ?>>
                            Part-time</option>
                        <option value="Remote" <?= request()->getGet('job_type') == 'Remote' ? 'selected' : '' ?>>Remote /
                            WFH</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-1">Gender</label>
                    <select name="gender" class="form-select bg-light border-0 py-2">
                        <option value="">Any Gender</option>
                        <option value="male" <?= request()->getGet('gender') == 'male' ? 'selected' : '' ?>>Male</option>
                        <option value="female" <?= request()->getGet('gender') == 'female' ? 'selected' : '' ?>>Female
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-1">Expected Salary (Min)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">₹</span>
                        <input type="number" name="min_salary" class="form-control bg-light border-0 py-2"
                            placeholder="e.g. 20000" value="<?= esc(request()->getGet('min_salary')) ?>">
                    </div>
                </div>
            </form>
        </div>

        <!-- Results -->
        <div class="row g-4">
            <?php if (!empty($candidates)): ?>
                <?php foreach ($candidates as $c): ?>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 16px;">
                            <div class="d-flex gap-3 mb-3">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 60px; height: 60px;">
                                    <?php if ($c['profile_pic']): ?>
                                        <img src="<?= base_url('public/uploads/' . $c['profile_pic']) ?>"
                                            class="rounded-circle w-100 h-100" style="object-fit: cover;">
                                    <?php else: ?>
                                        <i class="bi bi-person-fill fs-2 text-muted"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0">
                                        <?= esc($c['name']) ?>
                                    </h5>
                                    <p class="text-muted small mb-0">
                                        <?= esc($c['qualification']) ?>
                                    </p>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold text-muted text-uppercase d-block mb-1">Skills</label>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php
                                    $skills = explode(',', $c['skills']);
                                    foreach ($skills as $s):
                                        if (trim($s)):
                                            ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger fw-normal">
                                                <?= trim(esc($s)) ?>
                                            </span>
                                        <?php endif; endforeach; ?>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="bi bi-geo-alt me-1"></i>
                                    <?= esc($c['address'] ? $c['address'] : 'Kolar') ?>
                                </span>
                                <a href="<?= base_url('employer/candidate-view/' . $c['id']) ?>"
                                    class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">View Profile</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-person-x display-4 text-muted opacity-25"></i>
                    <p class="text-muted mt-2">No candidates found matching your criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>