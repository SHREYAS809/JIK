<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .avatar-upload-wrapper {
        position: relative;
        width: 120px;
        height: 120px;
    }

    .avatar-upload-wrapper img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #e2e8f0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .avatar-change-btn {
        position: absolute;
        bottom: 4px;
        right: 4px;
        background: #3b82f6;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.4);
        transition: background 0.2s;
    }

    .avatar-change-btn:hover {
        background: #2563eb;
    }
</style>

<div class="row">
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>
    <div class="col-md-9">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm p-5">
            <h4 class="fw-bold mb-4">Manage Your Professional Profile</h4>
            <form action="<?= base_url('seeker/update-profile') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <!-- Profile Picture -->
                <h6 class="fw-bold text-primary mb-3">Profile Picture</h6>
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="avatar-upload-wrapper">
                        <?php
                        $pic = !empty($user['profile_pic'] ?? null)
                            ? base_url($user['profile_pic'])
                            : base_url('assets/images/default-avatar.png');
                        ?>
                        <img id="avatarPreview" src="<?= $pic ?>" alt="Profile Picture">
                        <button type="button" class="avatar-change-btn"
                            onclick="document.getElementById('profile_pic_input').click()" title="Change Photo">
                            <i class="bi bi-camera"></i>
                        </button>
                        <input type="file" id="profile_pic_input" name="profile_pic" accept="image/*" class="d-none"
                            onchange="previewAvatar(this)">
                    </div>
                    <div>
                        <p class="fw-semibold mb-1"><?= esc($user['name'] ?? 'Your Name') ?></p>
                        <p class="text-muted small mb-1"><?= esc($user['email'] ?? '') ?></p>
                        <p class="text-muted small mb-0">Click the <i class="bi bi-camera text-primary"></i> icon to
                            upload a new photo.<br>Accepted: JPG, PNG, GIF — Max 2MB.</p>
                    </div>
                </div>

                <hr class="my-4 opacity-50">

                <!-- Basic Info -->
                <h6 class="fw-bold text-primary mb-3 mt-2">Basic Information</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?= esc($user['name'] ?? '') ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= esc($user['phone'] ?? '') ?>"
                            placeholder="+91 XXXX XXXXXX">
                    </div>
                </div>

                <!-- Social Links -->
                <h6 class="fw-bold text-primary mb-3 mt-2">Professional Links</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">LinkedIn URL</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i
                                    class="bi bi-linkedin text-muted"></i></span>
                            <input type="url" name="linkedin" class="form-control border-start-0"
                                value="<?= esc($user['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/username">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Portfolio / Website</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i
                                    class="bi bi-globe text-muted"></i></span>
                            <input type="url" name="portfolio" class="form-control border-start-0"
                                value="<?= esc($user['portfolio'] ?? '') ?>" placeholder="https://mywebsite.com">
                        </div>
                    </div>
                </div>

                <hr class="my-4 opacity-50">

                <!-- Resume -->
                <h6 class="fw-bold text-primary mb-3">Resume / CV</h6>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Upload Resume (PDF, DOC, DOCX)</label>
                    <input type="file" name="resume" class="form-control">
                    <div class="form-text small">Max size: 2MB.</div>
                    <?php if (!empty($user['resume_path'] ?? null)): ?>
                        <div class="mt-2 p-2 bg-light rounded d-flex align-items-center">
                            <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                            <span class="small me-3">Current Resume:</span>
                            <a href="<?= base_url($user['resume_path']) ?>" target="_blank"
                                class="small text-decoration-none fw-bold">View Resume</a>
                        </div>
                    <?php endif; ?>
                </div>

                <hr class="my-4 opacity-50">

                <!-- Education & Skills -->
                <h6 class="fw-bold text-primary mb-3">Education & Experience</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Highest Qualification</label>
                        <select name="qualification" class="form-select">
                            <option value="">Select Qualification</option>
                            <option value="graduate" <?= ($user['qualification'] ?? '') === 'graduate' ? 'selected' : '' ?>>Graduate</option>
                            <option value="postgraduate" <?= ($user['qualification'] ?? '') === 'postgraduate' ? 'selected' : '' ?>>Postgraduate</option>
                            <option value="diploma" <?= ($user['qualification'] ?? '') === 'diploma' ? 'selected' : '' ?>>
                                Diploma</option>
                            <option value="12th" <?= ($user['qualification'] ?? '') === '12th' ? 'selected' : '' ?>>12th
                                Standard</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Key Skills</label>
                        <select name="skills[]" id="skills_picker" class="form-control select2-tags" multiple="multiple">
                            <?php 
                                $userSkills = explode(',', $user['skills'] ?? '');
                                foreach($allSkills as $sk):
                                    $selected = in_array($sk, $userSkills) ? 'selected' : '';
                                    echo "<option value='$sk' $selected>$sk</option>";
                                endforeach;
                            ?>
                        </select>
                        <div class="form-text small">Select from the list or type to add new ones.</div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="submit" class="btn btn-primary px-5 fw-bold">
                        <i class="bi bi-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->section('extra_scripts') ?>
<script>
    $(document).ready(function() {
        $('.select2-tags').select2({
            tags: true,
            tokenSeparators: [','],
            placeholder: "Select or type...",
            width: '100%'
        });
    });

    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('avatarPreview').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>