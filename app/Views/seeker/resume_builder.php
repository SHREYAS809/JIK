<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    /* ===== Resume Builder Steps & Wizard - Modernized ===== */
    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 3.5rem;
        position: relative;
        padding: 0 10px;
    }

    .step-indicator::before {
        content: "";
        position: absolute;
        top: 22px;
        left: 0;
        width: 100%;
        height: 3px;
        background: #f1f5f9;
        z-index: 0;
    }

    .step-progress-bar {
        position: absolute;
        top: 22px;
        left: 0;
        height: 3px;
        background: var(--primary-color);
        z-index: 0;
        transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        width: 0%;
    }

    .step-dot {
        width: 44px;
        height: 44px;
        background: #fff;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        z-index: 1;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        color: #94a3b8;
        box-shadow: var(--shadow-sm);
    }

    .step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        flex: 1;
        cursor: pointer;
        position: relative;
    }

    .step-item.active .step-dot {
        border-color: var(--primary-color);
        background: var(--primary-color);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(211, 47, 47, 0.3);
    }

    .step-item.completed .step-dot {
        border-color: var(--primary-color);
        background: #fff;
        color: var(--primary-color);
    }

    .step-label {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.5px;
        transition: all 0.3s;
    }

    .step-item.active .step-label {
        color: var(--primary-color);
    }

    .form-step {
        display: none;
        animation: stepSlideIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .form-step.active {
        display: block;
    }

    @keyframes stepSlideIn {
        from {
            opacity: 0;
            transform: translateX(15px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* ===== Premium Cards & UI Elements ===== */
    .section-card {
        border-radius: var(--radius-xl);
        border: 1px solid var(--border-color);
        background: #fff;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .section-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary-light);
    }

    .section-header {
        background: var(--surface-color);
        border-bottom: 1px solid var(--border-color);
        padding: 1.5rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .section-header h5 {
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.3px;
    }

    .entry-block {
        background: #fff;
        border: 1.5px solid #f1f5f9;
        border-radius: var(--radius-lg);
        padding: 24px;
        position: relative;
        margin-bottom: 1.5rem;
        transition: all 0.2s;
    }

    .entry-block:hover {
        border-color: var(--primary-light);
        background: var(--surface-color);
    }

    .remove-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #fee2e2;
        border: none;
        color: #ef4444;
        cursor: pointer;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .remove-btn:hover {
        background: #fecaca;
        transform: rotate(90deg);
    }

    .add-btn {
        border: 2px dashed #e2e8f0;
        color: var(--text-muted);
        background: transparent;
        border-radius: var(--radius-lg);
        padding: 15px;
        font-weight: 700;
        width: 100%;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .add-btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: var(--primary-light);
    }

    /* ===== Form Polish ===== */
    .btn-step {
        padding: 0.8rem 2rem;
        font-weight: 700;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ===== Print / PDF Styles ===== */
    @media print {
        body * {
            visibility: hidden !important;
        }

        #resume-preview,
        #resume-preview * {
            visibility: visible !important;
        }

        #resume-preview {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            margin: 0;
            padding: 0;
            background: white !important;
        }

        .modal-header,
        .modal-footer,
        .navbar,
        .footer,
        .btn,
        .step-indicator {
            display: none !important;
        }
    }
</style>

<div class="row">
    <!-- Sidebar -->
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>

    <!-- Main Content -->
    <div class="col-md-9">
        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step-progress-bar" id="stepProgressBar"></div>
            <div class="step-item active" onclick="goToStep(1)">
                <div class="step-dot"><i class="bi bi-person"></i></div>
                <div class="step-label">Basic</div>
            </div>
            <div class="step-item" onclick="goToStep(2)">
                <div class="step-dot"><i class="bi bi-book"></i></div>
                <div class="step-label">Education</div>
            </div>
            <div class="step-item" onclick="goToStep(3)">
                <div class="step-dot"><i class="bi bi-briefcase"></i></div>
                <div class="step-label">Experience</div>
            </div>
            <div class="step-item" onclick="goToStep(4)">
                <div class="step-dot"><i class="bi bi-rocket-takeoff"></i></div>
                <div class="step-label">Projects</div>
            </div>
            <div class="step-item" onclick="goToStep(5)">
                <div class="step-dot"><i class="bi bi-gear"></i></div>
                <div class="step-label">Skills</div>
            </div>
            <div class="step-item" onclick="goToStep(6)">
                <div class="step-dot"><i class="bi bi-check2-circle"></i></div>
                <div class="step-label">Finish</div>
            </div>
        </div>

        <form id="resumeForm" action="<?= base_url('seeker/resume-builder/save') ?>" method="post">
            <?= csrf_field() ?>

            <!-- STEP 1: Basic Info & Objective -->
            <div class="form-step active" id="step1">
                <div class="section-card mb-4">
                    <div class="section-header">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-person-circle fs-4 text-primary"></i>
                            <h5 class="mb-0">Personal Information</h5>
                        </div>
                        <span class="badge badge-soft-primary">Step 1 of 5</span>
                    </div>
                    <div class="section-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Full Name <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i
                                            class="bi bi-person text-muted"></i></span>
                                    <input type="text" name="name" class="form-control border-start-0"
                                        value="<?= esc($user['name'] ?? '') ?>" required placeholder="John Doe">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i
                                            class="bi bi-telephone text-muted"></i></span>
                                    <input type="text" name="phone" class="form-control border-start-0"
                                        value="<?= esc($user['phone'] ?? '') ?>" placeholder="+91 98765 43210">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i
                                            class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control border-start-0 bg-light"
                                        value="<?= esc($user['email'] ?? '') ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i
                                            class="bi bi-geo-alt text-muted"></i></span>
                                    <input type="text" name="address" class="form-control border-start-0"
                                        value="<?= esc($user['address'] ?? '') ?>" placeholder="Bengaluru, Karnataka">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">LinkedIn Profile URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i
                                            class="bi bi-linkedin text-muted"></i></span>
                                    <input type="url" name="linkedin" class="form-control border-start-0"
                                        value="<?= esc($user['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/username">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Portfolio / Other Link</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i
                                            class="bi bi-globe text-muted"></i></span>
                                    <input type="url" name="portfolio" class="form-control border-start-0"
                                        value="<?= esc($user['portfolio'] ?? '') ?>" placeholder="https://mywebsite.com">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-card mb-4">
                    <div class="section-header">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-journal-text fs-4 text-primary"></i>
                            <h5 class="mb-0">Professional Summary</h5>
                        </div>
                    </div>
                    <div class="section-body">
                        <textarea name="bio" class="form-control" rows="4"
                            placeholder="Brief professional summary about yourself..."><?= esc($user['bio'] ?? '') ?></textarea>
                        <div class="form-text mt-2 ms-3">Write 2-3 sentences about your career goals and key strengths.</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn btn-primary btn-step shadow-sm" onclick="nextStep(2)">
                        Continue to Education <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 2: Education -->
            <div class="form-step" id="step2">
                <div class="section-card mb-4">
                    <div class="section-header">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-mortarboard fs-4 text-primary"></i>
                            <h5 class="mb-0">Education Background</h5>
                        </div>
                        <span class="badge badge-soft-primary">Step 2 of 5</span>
                    </div>
                    <div class="section-body">
                        <div id="education-container">
                            <?php
                            $eduList = json_decode($user['education_json'] ?? '[]', true);
                            if (empty($eduList))
                                $eduList = [[]];
                            foreach ($eduList as $i => $edu):
                                ?>
                                        <div class="entry-block">
                                            <button type="button" class="remove-btn" onclick="removeEntry(this)">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                            <div class="row g-4">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold text-muted uppercase">Degree / Qualification</label>
                                                    <input type="text" name="education[<?= $i ?>][degree]" class="form-control" value="<?= esc($edu['degree'] ?? '') ?>" placeholder="e.g. B.Tech Computer Science">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold text-muted uppercase">Institution / University</label>
                                                    <input type="text" name="education[<?= $i ?>][institution]" class="form-control" value="<?= esc($edu['institution'] ?? '') ?>" placeholder="e.g. VTU, Belagavi">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold text-muted uppercase">End Year</label>
                                                    <input type="number" name="education[<?= $i ?>][end_year]" class="form-control" value="<?= esc($edu['end_year'] ?? '') ?>" placeholder="2024">
                                                </div>
                                                <div class="col-md-8">
                                                    <label class="form-label small fw-bold text-muted uppercase">Percentage / CGPA</label>
                                                    <input type="text" name="education[<?= $i ?>][grade]" class="form-control" value="<?= esc($edu['grade'] ?? '') ?>" placeholder="e.g. 8.5 CGPA or 85%">
                                                </div>
                                            </div>
                                        </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="add-btn" onclick="addEntry('education')">
                            <i class="bi bi-plus-circle"></i> Add Another Education
                        </button>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-outline-secondary btn-step" onclick="prevStep(1)">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn btn-primary btn-step" onclick="nextStep(3)">
                        Continue to Experience <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 3: Experience -->
            <div class="form-step" id="step3">
                <div class="section-card mb-4">
                    <div class="section-header">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-briefcase-fill fs-4 text-primary"></i>
                            <h5 class="mb-0">Work Experience</h5>
                        </div>
                        <span class="badge badge-soft-primary">Step 3 of 5</span>
                    </div>
                    <div class="section-body">
                        <div id="experience-container">
                            <?php
                            $expList = json_decode($user['experience_json'] ?? '[]', true);
                            if (empty($expList))
                                $expList = [[]];
                            foreach ($expList as $i => $exp):
                                ?>
                                        <div class="entry-block">
                                            <button type="button" class="remove-btn" onclick="removeEntry(this)">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                            <div class="row g-4">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold text-muted uppercase">Job Title</label>
                                                    <input type="text" name="experience[<?= $i ?>][title]" class="form-control" value="<?= esc($exp['title'] ?? '') ?>" placeholder="e.g. Software Developer">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold text-muted uppercase">Company Name</label>
                                                    <input type="text" name="experience[<?= $i ?>][company]" class="form-control" value="<?= esc($exp['company'] ?? '') ?>" placeholder="e.g. TCS / Infosys">
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label small fw-bold text-muted uppercase">Key Responsibilities</label>
                                                    <textarea name="experience[<?= $i ?>][responsibilities]" class="form-control" rows="3" placeholder="Describe your roles and achievements..."><?= esc($exp['responsibilities'] ?? '') ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="add-btn" onclick="addEntry('experience')">
                            <i class="bi bi-plus-circle"></i> Add Work Experience
                        </button>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-outline-secondary btn-step" onclick="prevStep(2)">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn btn-primary btn-step" onclick="nextStep(4)">
                        Continue to Projects <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 4: Projects & Achievements -->
            <div class="form-step" id="step4">
                <div class="section-card mb-4">
                    <div class="section-header">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-rocket-takeoff-fill fs-4 text-primary"></i>
                            <h5 class="mb-0">Key Projects & Portfolios</h5>
                        </div>
                        <span class="badge badge-soft-primary">Step 4 of 6</span>
                    </div>
                    <div class="section-body">
                        <div id="projects-container">
                            <?php
                            $projectsList = json_decode($user['projects_json'] ?? '[]', true);
                            if (empty($projectsList)) $projectsList = [[]];
                            foreach ($projectsList as $i => $project):
                            ?>
                                <div class="entry-block">
                                    <button type="button" class="remove-btn" onclick="removeEntry(this)"><i class="bi bi-trash-fill"></i></button>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold uppercase">Project Title</label>
                                            <input type="text" name="projects[<?= $i ?>][name]" class="form-control" value="<?= esc($project['name'] ?? '') ?>" placeholder="e.g. E-Commerce Website">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold uppercase">Project URL (if any)</label>
                                            <input type="url" name="projects[<?= $i ?>][link]" class="form-control" value="<?= esc($project['link'] ?? '') ?>" placeholder="https://github.com/...">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label small fw-bold uppercase">Description</label>
                                            <textarea name="projects[<?= $i ?>][description]" class="form-control" rows="2" placeholder="Briefly describe what you built..."><?= esc($project['description'] ?? '') ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="add-btn" onclick="addEntry('projects')">
                            <i class="bi bi-plus-circle"></i> Add Another Project
                        </button>
                    </div>
                </div>

                <div class="section-card mb-4">
                    <div class="section-header">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-award-fill fs-4 text-primary"></i>
                            <h5 class="mb-0">Certifications & Awards</h5>
                        </div>
                    </div>
                    <div class="section-body">
                        <div id="certifications-container">
                            <?php
                            $certsList = json_decode($user['certifications_json'] ?? '[]', true);
                            if (empty($certsList)) $certsList = [[]];
                            foreach ($certsList as $i => $cert):
                            ?>
                                <div class="entry-block">
                                    <button type="button" class="remove-btn" onclick="removeEntry(this)"><i class="bi bi-trash-fill"></i></button>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold uppercase">Certification Name</label>
                                            <input type="text" name="certifications[<?= $i ?>][name]" class="form-control" value="<?= esc($cert['name'] ?? '') ?>" placeholder="e.g. AWS Certified Developer">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold uppercase">Issuing Institute</label>
                                            <input type="text" name="certifications[<?= $i ?>][issuer]" class="form-control" value="<?= esc($cert['issuer'] ?? '') ?>" placeholder="e.g. Amazon / Google">
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="add-btn" onclick="addEntry('certifications')">
                            <i class="bi bi-plus-circle"></i> Add Certification
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-outline-secondary btn-step" onclick="prevStep(3)">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn btn-primary btn-step" onclick="nextStep(5)">
                        Continue to Skills <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 5: Skills (Renamed) -->
            <div class="form-step" id="step5">
                <div class="section-card mb-4">
                    <div class="section-header">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-lightning-charge-fill fs-4 text-primary"></i>
                            <h5 class="mb-0">Skills & Expertise</h5>
                        </div>
                        <span class="badge badge-soft-primary">Step 5 of 6</span>
                    </div>
                    <div class="section-body">
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Technical Skills (Pick from list or type new)</label>
                                <select name="technical_skills[]" id="tech_skills_picker" class="form-control select2-tags" multiple="multiple">
                                    <?php 
                                        $userSkills = explode(',', $user['skills'] ?? '');
                                        foreach($allSkills as $sk):
                                            $selected = in_array($sk, $userSkills) ? 'selected' : '';
                                            echo "<option value='$sk' $selected>$sk</option>";
                                        endforeach;
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Soft Skills</label>
                                <input type="text" name="soft_skills" class="form-control" value="<?= esc($user['soft_skills'] ?? '') ?>" placeholder="Teamwork, Communication...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tools / Software</label>
                                <input type="text" name="tools" class="form-control" value="<?= esc($user['tools'] ?? '') ?>" placeholder="VS Code, Excel, Canva...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Languages Known</label>
                                <select name="languages_text[]" id="languages_picker" class="form-control select2-tags" multiple="multiple">
                                    <?php 
                                        $userLangs = explode(',', $user['languages'] ?? '');
                                        foreach($allLangs as $ln):
                                            $selected = in_array($ln, $userLangs) ? 'selected' : '';
                                            echo "<option value='$ln' $selected>$ln</option>";
                                        endforeach;
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Hobbies & Interests</label>
                                <input type="text" name="hobbies" class="form-control" value="<?= esc($user['hobbies'] ?? '') ?>" placeholder="Reading, Coding, Travel...">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-outline-secondary btn-step" onclick="prevStep(4)">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn btn-primary btn-step" onclick="nextStep(6)">
                        Final Review <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 6: Review & Save (Renamed) -->
            <div class="form-step" id="step6">
                <div class="section-card mb-4">
                    <div class="section-header">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-star-fill fs-4 text-warning"></i>
                            <h5 class="mb-0">Success! Ready to Publish</h5>
                        </div>
                        <span class="badge badge-soft-primary">Step 6 of 6</span>
                    </div>
                    <div class="section-body text-center py-5">
                        <div class="mb-4">
                            <div class="bg-primary-light d-inline-flex p-4 rounded-circle mb-3">
                                <i class="bi bi-trophy text-primary fs-1"></i>
                            </div>
                            <h4 class="fw-bold">Your professional resume is ready!</h4>
                            <p class="text-muted">You can preview your resume or download it as a PDF before finalizing.</p>
                        </div>
                        
                        <div class="row g-3 justify-content-center">
                            <div class="col-md-5">
                                <div class="card hover-card p-3" onclick="buildPreview(); new bootstrap.Modal(document.getElementById('previewModal')).show();">
                                    <i class="bi bi-eye fs-2 text-primary mb-2"></i>
                                    <h6 class="fw-bold">Preview Resume</h6>
                                    <p class="small text-muted mb-0">See how it looks</p>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="card hover-card p-3" onclick="printResume()">
                                    <i class="bi bi-file-earmark-pdf fs-2 text-danger mb-2"></i>
                                    <h6 class="fw-bold">Download PDF</h6>
                                    <p class="small text-muted mb-0">Saved to your device</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-outline-secondary btn-step" onclick="prevStep(5)">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <button type="submit" class="btn btn-success btn-step btn-lg px-5 shadow">
                        <i class="bi bi-check-circle-fill"></i> Save & Finish profile
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
    </div>
</div>

<!-- ===== Resume Preview Modal ===== -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-white px-4 pt-4">
                <h5 class="modal-title fw-800" id="previewModalLabel">
                    <i class="bi bi-file-earmark-person-fill me-2 text-primary"></i>Your Professional Resume
                </h5>
                <div class="ms-auto d-flex gap-2">
                    <button type="button" class="btn btn-primary btn-sm px-3 shadow-none" onclick="printResume()">
                        <i class="bi bi-download me-1"></i> PDF
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-4 bg-light">
                <div id="resume-preview-container" class="bg-white shadow-sm mx-auto overflow-auto" 
                     style="max-width: 850px; min-height: 1100px; padding: 60px; border-radius: 4px;">
                    <div id="resume-preview">
                        <!-- Populated by JS -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->section('extra_scripts') ?>
<script>
    // ===================== Wizard Navigation =====================
    let currentStep = 1;

    function updateProgressBar() {
        const progress = (currentStep - 1) / (6 - 1) * 100;
        document.getElementById('stepProgressBar').style.width = progress + '%';
    }

    function goToStep(s) {
        if (s < 1 || s > 6) return;

        // Visual updates
        document.querySelectorAll('.form-step').forEach(el => el.classList.remove('active'));
        document.getElementById('step' + s).classList.add('active');

        document.querySelectorAll('.step-item').forEach((el, idx) => {
            if (idx + 1 === s) el.classList.add('active');
            else el.classList.remove('active');

            if (idx + 1 < s) el.classList.add('completed');
            else el.classList.remove('completed');
        });

        currentStep = s;
        updateProgressBar();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function nextStep(s) { goToStep(s); }
    function prevStep(s) { goToStep(s); }

    // ===================== Dynamic Entry Templates =====================
    const templates = {
        education: (i) => `
        <div class="entry-block">
            <button type="button" class="remove-btn" onclick="removeEntry(this)"><i class="bi bi-trash-fill"></i></button>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted uppercase">Degree / Qualification</label>
                    <input type="text" name="education[${i}][degree]" class="form-control" placeholder="e.g. Bachelor of Arts">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted uppercase">Institution / University</label>
                    <input type="text" name="education[${i}][institution]" class="form-control" placeholder="e.g. Bangalore University">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted uppercase">End Year</label>
                    <input type="number" name="education[${i}][end_year]" class="form-control" placeholder="2024">
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-bold text-muted uppercase">Percentage / CGPA</label>
                    <input type="text" name="education[${i}][grade]" class="form-control" placeholder="e.g. 75%">
                </div>
            </div>
        </div>`,
     projects: (i) => `
        <div class="entry-block">
            <button type="button" class="remove-btn" onclick="removeEntry(this)"><i class="bi bi-trash-fill"></i></button>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label small fw-bold uppercase">Project Title</label>
                    <input type="text" name="projects[${i}][name]" class="form-control" placeholder="e.g. Portfolio App">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold uppercase">Project URL</label>
                    <input type="url" name="projects[${i}][link]" class="form-control" placeholder="https://github.com/...">
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-bold uppercase">Description</label>
                    <textarea name="projects[${i}][description]" class="form-control" rows="2" placeholder="Briefly describe what you built..."></textarea>
                </div>
            </div>
        </div>`,
        certifications: (i) => `
        <div class="entry-block">
            <button type="button" class="remove-btn" onclick="removeEntry(this)"><i class="bi bi-trash-fill"></i></button>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label small fw-bold uppercase">Certification Name</label>
                    <input type="text" name="certifications[${i}][name]" class="form-control" placeholder="e.g. AWS Certified">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold uppercase">Issuing Institute</label>
                    <input type="text" name="certifications[${i}][issuer]" class="form-control" placeholder="e.g. Amazon / Google">
                </div>
            </div>
        </div>`,
    };

    let counters = { education: 10, experience: 10, projects: 10, certifications: 10 };

    function addEntry(type) {
        const container = document.getElementById(type + '-container');
        const i = counters[type]++;
        const div = document.createElement('div');
        div.innerHTML = templates[type](i);
        container.appendChild(div.firstElementChild);
    }

    function removeEntry(btn) {
        const block = btn.closest('.entry-block');
        const container = block.parentElement;
        if (container.querySelectorAll('.entry-block').length > 1) {
            block.style.opacity = '0';
            block.style.transform = 'scale(0.95)';
            setTimeout(() => block.remove(), 200);
        }
    }

    // ===================== Resume Preview Builder =====================
    function val(name) {
        const el = document.querySelector(`[name="${name}"]`);
        return el ? el.value.trim() : '';
    }

    function buildPreview() {
        const data = {
            name: val('name') || 'NAME SURNAME',
            phone: val('phone') || '+91 XXXXX XXXXX',
            email: val('email') || 'email@example.com',
            address: val('address') || 'Kolar, Karnataka',
            linkedin: val('linkedin'),
            portfolio: val('portfolio'),
            bio: val('bio') || 'Your professional bio will appear here...',
            skills: $('#tech_skills_picker').val() ? $('#tech_skills_picker').val().join(', ') : '',
            soft_skills: val('soft_skills'),
            tools: val('tools'),
            languages: $('#languages_picker').val() ? $('#languages_picker').val().join(', ') : ''
        };

        function collect(prefix) {
            const items = {};
            document.querySelectorAll(`[name^="${prefix}["]`).forEach(el => {
                const match = el.name.match(/\[(\d+)\]\[(\w+)\]/);
                if (match) {
                    const idx = match[1], key = match[2];
                    if (!items[idx]) items[idx] = {};
                    items[idx][key] = el.value.trim();
                }
            });
            return Object.values(items).filter(o => Object.values(o).some(v => v));
        }

        const education = collect('education');
        const experience = collect('experience');
        const projects = collect('projects');
        const certifications = collect('certifications');

        let html = `
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b;">
                <header style="text-align: center; border-bottom: 2px solid #d32f2f; padding-bottom: 30px; margin-bottom: 40px;">
                    <h1 style="font-size: 32px; font-weight: 800; color: #1e293b; margin: 0; text-transform: uppercase; letter-spacing: 2px;">${data.name}</h1>
                    <div style="margin-top: 15px; color: #64748b; font-size: 13px; display: flex; justify-content: center; flex-wrap: wrap; gap: 15px;">
                        <span><i class="bi bi-geo-alt-fill" style="color:#d32f2f;"></i> ${data.address}</span>
                        <span><i class="bi bi-telephone-fill" style="color:#d32f2f;"></i> ${data.phone}</span>
                        <span><i class="bi bi-envelope-fill" style="color:#d32f2f;"></i> ${data.email}</span>
                        ${data.linkedin ? `<span><i class="bi bi-linkedin" style="color:#d32f2f;"></i> LinkedIn</span>` : ''}
                        ${data.portfolio ? `<span><i class="bi bi-globe" style="color:#d32f2f;"></i> Portfolio</span>` : ''}
                    </div>
                </header>

                <section style="margin-bottom: 35px;">
                    <h5 style="color: #d32f2f; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-bottom: 15px;">Professional Summary</h5>
                    <p style="font-size: 14px; line-height: 1.6; color: #334155;">${data.bio}</p>
                </section>

                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
                    <div>
                        <section style="margin-bottom: 35px;">
                            <h5 style="color: #d32f2f; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-bottom: 15px;">Experience</h5>
                            ${experience.map(exp => `
                                <div style="margin-bottom: 20px;">
                                    <h6 style="font-weight: 700; margin: 0; color: #0f172a; font-size: 15px;">${exp.title}</h6>
                                    <div style="color: #d32f2f; font-weight: 600; font-size: 13px; margin: 2px 0;">${exp.company}</div>
                                    <p style="font-size: 13px; color: #475569; line-height: 1.5; margin-top: 5px;">${exp.responsibilities || ''}</p>
                                </div>
                            `).join('') || '<p style="color: #94a3b8; font-size: 13px;">No experience listed</p>'}
                        </section>

                        <section style="margin-bottom: 35px;">
                            <h5 style="color: #d32f2f; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-bottom: 15px;">Projects</h5>
                            ${projects.map(p => `
                                <div style="margin-bottom: 15px;">
                                    <h6 style="font-weight: 700; margin: 0; color: #0f172a; font-size: 14px;">${p.name} ${p.link ? `<small style="font-weight:normal; color:#64748b;">(Link)</small>` : ''}</h6>
                                    <p style="font-size: 13px; color: #475569; margin-top: 4px;">${p.description || ''}</p>
                                </div>
                            `).join('') || '<p style="color: #94a3b8; font-size: 13px;">No projects listed</p>'}
                        </section>

                        <section>
                            <h5 style="color: #d32f2f; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-bottom: 15px;">Education</h5>
                            ${education.map(edu => `
                                <div style="margin-bottom: 15px;">
                                    <div style="display: flex; justify-content: space-between;">
                                        <h6 style="font-weight: 700; margin: 0; color: #0f172a; font-size: 14px;">${edu.degree}</h6>
                                        <span style="font-size: 12px; color: #64748b;">${edu.end_year}</span>
                                    </div>
                                    <div style="font-size: 13px; color: #475569;">${edu.institution}</div>
                                </div>
                            `).join('') || '<p style="color: #94a3b8; font-size: 13px;">No education listed</p>'}
                        </section>
                    </div>

                    <div>
                        <section style="margin-bottom: 30px;">
                            <h5 style="color: #d32f2f; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-bottom: 15px;">Technical Skills</h5>
                            <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                ${data.skills ? data.skills.split(',').map(s => `
                                    <span style="background: #f1f5f9; color: #1e293b; padding: 3px 10px; border-radius: 4px; font-size: 11px; font-weight: 600;">${s.trim()}</span>
                                `).join('') : '<small style="color: #94a3b8;">No skills listed</small>'}
                            </div>
                        </section>

                        <section style="margin-bottom: 30px;">
                            <h5 style="color: #d32f2f; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-bottom: 15px;">Certifications</h5>
                            ${certifications.map(c => `
                                <div style="margin-bottom: 10px;">
                                    <div style="font-weight: 700; font-size: 12px; color: #0f172a;">${c.name}</div>
                                    <div style="font-size: 11px; color: #64748b;">${c.issuer}</div>
                                </div>
                            `).join('') || '<small style="color: #94a3b8;">No certifications</small>'}
                        </section>

                        <section style="margin-bottom: 30px;">
                            <h5 style="color: #d32f2f; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-bottom: 15px;">Tools & Software</h5>
                            <p style="font-size: 12px; color: #334155;">${data.tools || 'None listed'}</p>
                        </section>

                        <section style="margin-bottom: 30px;">
                            <h5 style="color: #d32f2f; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-bottom: 15px;">Languages</h5>
                            <p style="font-size: 12px; color: #334155;">${data.languages || 'None listed'}</p>
                        </section>
                    </div>
                </div>
            </div>
        `;
        document.getElementById('resume-preview').innerHTML = html;
    }

    function printResume() {
        buildPreview();
        setTimeout(() => window.print(), 500);
    }

    // Initialize progress bar
    updateProgressBar();

    // ===================== Select2 Pickers =====================
    $(document).ready(function() {
        $('.select2-tags').select2({
            tags: true,
            tokenSeparators: [','],
            placeholder: "Select or type...",
            width: '100%'
        });
    });
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>