<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex align-items-center mb-4">
            <a href="<?= base_url('employer/candidate-search') ?>"
                class="btn btn-outline-danger btn-sm rounded-pill px-3 me-3">
                <i class="bi bi-arrow-left me-1"></i> Back to Search
            </a>
            <h4 class="fw-bold m-0">Candidate Profile</h4>
        </div>

        <div class="card border-0 shadow-sm overflow-hidden mb-4" style="border-radius: 20px;">
            <!-- Profile Header -->
            <div class="bg-danger bg-opacity-10 p-5 text-center">
                <div class="position-relative d-inline-block">
                    <div class="bg-white p-2 rounded-circle shadow-sm" style="width: 150px; height: 150px;">
                        <?php if ($candidate['profile_pic']): ?>
                            <img src="<?= base_url('public/uploads/' . $candidate['profile_pic']) ?>"
                                class="rounded-circle w-100 h-100" style="object-fit: cover;">
                        <?php else: ?>
                            <div
                                class="bg-light rounded-circle w-100 h-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-person-fill display-2 text-muted"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <h2 class="fw-bold mt-4 mb-1">
                    <?= esc($candidate['name']) ?>
                </h2>
                <p class="text-danger fw-bold mb-0">
                    <?= esc($candidate['qualification']) ?>
                </p>
                <p class="text-muted small"><i class="bi bi-geo-alt me-1"></i>
                    <?= esc($candidate['address'] ?: 'Kolar, Karnataka') ?>
                </p>
            </div>

            <div class="card-body p-4 p-md-5">
                <div class="row">
                    <div class="col-md-8">
                        <!-- About -->
                        <div class="mb-5">
                            <h5 class="fw-bold mb-3 border-start border-danger border-4 ps-3">Professional Summary</h5>
                            <p class="text-muted leading-relaxed">
                                <?= $candidate['bio'] ?: 'No bio provided yet.' ?>
                            </p>
                        </div>

                        <!-- Skills -->
                        <div class="mb-5">
                            <h5 class="fw-bold mb-3 border-start border-danger border-4 ps-3">Key Skills</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <?php
                                $skills = explode(',', $candidate['skills']);
                                foreach ($skills as $s):
                                    if (trim($s)):
                                        ?>
                                        <span
                                            class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-normal">
                                            <?= trim(esc($s)) ?>
                                        </span>
                                    <?php endif; endforeach; ?>
                            </div>
                        </div>

                        <!-- Education -->
                        <div class="mb-5">
                            <h5 class="fw-bold mb-3 border-start border-danger border-4 ps-3">Education</h5>
                            <div class="card border-light bg-light bg-opacity-50 p-4 rounded-4">
                                <h6 class="fw-bold mb-1">
                                    <?= esc($candidate['qualification']) ?>
                                </h6>
                                <p class="text-muted small mb-0">Completed</p>
                            </div>
                        </div>

                        <!-- Professional Details Expansion -->
                        <div class="mb-5">
                            <h5 class="fw-bold mb-3 border-start border-danger border-4 ps-3">Professional Preferences
                            </h5>
                            <div class="row g-3">
                                <div class="col-6 col-md-4">
                                    <div class="p-3 border rounded-4 bg-light bg-opacity-25">
                                        <small class="text-muted d-block mb-1">Notice Period</small>
                                        <span
                                            class="fw-bold text-dark"><?= esc($candidate['notice_period'] ?: 'Immediate') ?></span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="p-3 border rounded-4 bg-light bg-opacity-25">
                                        <small class="text-muted d-block mb-1">Job Type</small>
                                        <span
                                            class="fw-bold text-dark"><?= esc($candidate['preferred_job_type'] ?: 'Full-time') ?></span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="p-3 border rounded-4 bg-light bg-opacity-25">
                                        <small class="text-muted d-block mb-1">Expected Salary</small>
                                        <span
                                            class="fw-bold text-dark">₹<?= number_format($candidate['expected_salary'] ?: 0) ?></span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="p-3 border rounded-4 bg-light bg-opacity-25">
                                        <small class="text-muted d-block mb-1">Experience</small>
                                        <span
                                            class="fw-bold text-dark"><?= esc($candidate['years_of_experience'] ?: 0) ?>
                                            Years</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Contact Info -->
                        <div class="card border-0 bg-light p-4 rounded-4 mb-4">
                            <h6 class="fw-bold mb-4">Contact Information</h6>
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-white rounded-3 p-2 shadow-sm me-3">
                                    <i class="bi bi-envelope text-danger"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <p class="small text-muted mb-0">Email</p>
                                    <p class="small fw-bold mb-0 text-truncate">
                                        <?= esc($candidate['email']) ?>
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="bg-white rounded-3 p-2 shadow-sm me-3">
                                    <i class="bi bi-telephone text-danger"></i>
                                </div>
                                <div>
                                    <p class="small text-muted mb-0">Phone</p>
                                    <p class="small fw-bold mb-0">
                                        <?= esc($candidate['phone']) ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <button class="btn btn-danger w-100 py-3 rounded-pill fw-bold shadow-sm mb-3">
                            <i class="bi bi-chat-dots me-2"></i> Message Candidate
                        </button>
                        <a href="<?= base_url('public/uploads/' . $candidate['resume_path']) ?>" download
                            class="btn btn-outline-danger w-100 py-3 rounded-pill fw-bold">
                            <i class="bi bi-download me-2"></i> Download Resume
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>