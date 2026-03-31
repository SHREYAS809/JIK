<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
            <ul class="mb-0">
                <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger rounded-4 border-0 mb-4"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- Role Selection Banner -->
    <div class="text-center mb-4" id="roleChooser">
        <h2 class="fw-bold mb-2">Create Your Account</h2>
        <p class="text-muted">Join Jobs in Kolar — the local hiring platform for Kolar district</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
            <div class="card border-2 p-4 text-center role-card"
                style="cursor:pointer;border-radius:20px;min-width:200px;" onclick="setRole('seeker')">
                <i class="bi bi-person-circle text-danger" style="font-size:2.5rem;"></i>
                <h5 class="fw-bold mt-2 mb-1">Job Seeker</h5>
                <small class="text-muted">I'm looking for work</small>
            </div>
            <div class="card border-2 p-4 text-center role-card"
                style="cursor:pointer;border-radius:20px;min-width:200px;" onclick="setRole('employer')">
                <i class="bi bi-building text-danger" style="font-size:2.5rem;"></i>
                <h5 class="fw-bold mt-2 mb-1">Employer</h5>
                <small class="text-muted">I want to hire talent</small>
            </div>
        </div>
    </div>

    <!-- SEEKER FORM -->
    <div id="seekerForm" style="display:none;">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-5" style="border-radius:20px;">
                    <h4 class="fw-bold mb-4 text-center">Job Seeker Registration</h4>
                    <form action="<?= base_url('register') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="role" value="seeker">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control border-0 bg-light py-2" required
                                value="<?= old('name') ?>" placeholder="Your full name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control border-0 bg-light py-2" required
                                value="<?= old('email') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control border-0 bg-light py-2"
                                value="<?= old('phone') ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="seekerPass" class="form-control border-0 bg-light py-2 border-end-0" required
                                    placeholder="Min 6 characters">
                                <button class="btn btn-light border-start-0" type="button"
                                    onclick="toggleSeekerPass()"><i class="bi bi-eye"
                                        id="seekerPassIcon"></i></button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold rounded-pill shadow-sm">Register
                            as Job Seeker</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- EMPLOYER MULTI-STEP FORM -->
    <div id="employerForm" style="display:none;">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <!-- Progress Indicator -->
                <div class="d-flex align-items-center justify-content-center gap-2 mb-4">
                    <div class="step-indicator active" id="step1ind">1</div>
                    <div class="step-line"></div>
                    <div class="step-indicator" id="step2ind">2</div>
                    <div class="step-line"></div>
                    <div class="step-indicator" id="step3ind">3</div>
                </div>
                <div class="text-center mb-4">
                    <p class="text-muted small" id="stepLabel">Step 1 of 3 — Account Credentials</p>
                </div>

                <form action="<?= base_url('register') ?>" method="post" id="employerRegForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="role" value="employer">

                    <!-- STEP 1: Account Credentials -->
                    <div id="empStep1">
                        <div class="card border-0 shadow-sm p-5" style="border-radius:20px;">
                            <h5 class="fw-bold mb-4 text-center"><i
                                    class="bi bi-person-lock text-danger me-2"></i>Account Credentials</h5>
                            <div class="row g-3">
                                <!-- Q1 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Your Full Name (HR/Owner) <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control border-0 bg-light py-2" required
                                        placeholder="Contact person name" value="<?= old('name') ?>">
                                </div>
                                <!-- Q2 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Business Email <span
                                            class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control border-0 bg-light py-2"
                                        required placeholder="hr@company.com" value="<?= old('email') ?>">
                                </div>
                                <!-- Q3 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Mobile Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control border-0 bg-light py-2" required
                                        placeholder="+91 00000 00000" value="<?= old('phone') ?>">
                                </div>
                                <!-- Q4 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Create Password <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="regPass"
                                            class="form-control border-0 bg-light py-2 border-end-0" required
                                            placeholder="Min 6 characters">
                                        <button class="btn btn-light border-start-0" type="button"
                                            onclick="toggleRegPass()"><i class="bi bi-eye"
                                                id="regPassIcon"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 text-end">
                                <button type="button" class="btn btn-danger fw-bold px-5 rounded-pill"
                                    onclick="goToStep(2)">Next <i class="bi bi-arrow-right ms-1"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2: Company Info -->
                    <div id="empStep2" style="display:none;">
                        <div class="card border-0 shadow-sm p-5" style="border-radius:20px;">
                            <h5 class="fw-bold mb-4 text-center"><i class="bi bi-building text-danger me-2"></i>Company
                                Information</h5>
                            <div class="row g-3">
                                <!-- Q5 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Company Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="company_name" class="form-control border-0 bg-light py-2"
                                        required placeholder="e.g. Kolar Textiles Pvt Ltd"
                                        value="<?= old('company_name') ?>">
                                </div>
                                <!-- Q6 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Industry / Sector <span
                                            class="text-danger">*</span></label>
                                    <select name="industry" class="form-select border-0 bg-light py-2" required>
                                        <option value="">Select industry...</option>
                                        <option value="Manufacturing Industries">Manufacturing Industries</option>
                                        <option value="Information Technology">Information Technology</option>
                                        <option value="Agriculture">Agriculture</option>
                                        <option value="Logistics">Logistics & Transport</option>
                                        <option value="Retail">Retail & Wholesale</option>
                                        <option value="Healthcare">Healthcare & Medical</option>
                                        <option value="Construction">Construction & Real Estate</option>
                                        <option value="Hospitality">Hospitality & Tourism</option>
                                        <option value="Education">Education & Training</option>
                                        <option value="Finance">Finance & Banking</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <!-- Q7 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Company Size</label>
                                    <select name="company_size" class="form-select border-0 bg-light py-2">
                                        <option value="1-10">1–10 Employees</option>
                                        <option value="11-50">11–50 Employees</option>
                                        <option value="51-200">51–200 Employees</option>
                                        <option value="201-500">201–500 Employees</option>
                                        <option value="500+">500+ Employees</option>
                                    </select>
                                </div>
                                <!-- Q8 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Year Founded</label>
                                    <input type="number" name="founded_year" class="form-control border-0 bg-light py-2"
                                        placeholder="e.g. 2010" min="1900" max="2025">
                                </div>
                                <!-- Q9 -->
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold">Company Address (Headquarters) <span
                                            class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control border-0 bg-light py-2" rows="2"
                                        required placeholder="Street, Area, City, District..."></textarea>
                                </div>
                                <!-- Q10 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Company Website</label>
                                    <input type="url" name="website" class="form-control border-0 bg-light py-2"
                                        placeholder="https://yourcompany.com">
                                </div>
                                <!-- Q11 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Official Business Phone</label>
                                    <input type="tel" name="company_phone" class="form-control border-0 bg-light py-2"
                                        placeholder="Office landline or mobile">
                                </div>
                            </div>
                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary fw-bold px-4 rounded-pill"
                                    onclick="goToStep(1)"><i class="bi bi-arrow-left me-1"></i> Back</button>
                                <button type="button" class="btn btn-danger fw-bold px-5 rounded-pill"
                                    onclick="goToStep(3)">Next <i class="bi bi-arrow-right ms-1"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: Hiring Preferences -->
                    <div id="empStep3" style="display:none;">
                        <div class="card border-0 shadow-sm p-5" style="border-radius:20px;">
                            <h5 class="fw-bold mb-4 text-center"><i class="bi bi-people text-danger me-2"></i>Hiring
                                Preferences</h5>
                            <div class="row g-3">
                                <!-- Q12 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">How many hires do you plan this
                                        year?</label>
                                    <select name="planned_hires" class="form-select border-0 bg-light py-2">
                                        <option value="1-5">1–5 positions</option>
                                        <option value="6-20">6–20 positions</option>
                                        <option value="21-50">21–50 positions</option>
                                        <option value="50+">50+ positions</option>
                                    </select>
                                </div>
                                <!-- Q13 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Preferred Job Types to Post</label>
                                    <select name="preferred_type" class="form-select border-0 bg-light py-2">
                                        <option value="Full-time">Full-time</option>
                                        <option value="Part-time">Part-time</option>
                                        <option value="Contract">Contract / Freelance</option>
                                        <option value="Internship">Internship</option>
                                        <option value="Remote">Remote / WFH</option>
                                        <option value="Mixed">Mixed</option>
                                    </select>
                                </div>
                                <!-- Q14 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Is your workplace women-friendly?</label>
                                    <select name="women_friendly" class="form-select border-0 bg-light py-2">
                                        <option value="yes">Yes — We actively promote diversity</option>
                                        <option value="no">Not specifically</option>
                                    </select>
                                </div>
                                <!-- Q15 -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Primary Hiring Region</label>
                                    <select name="hiring_region" class="form-select border-0 bg-light py-2">
                                        <option value="Kolar">Kolar</option>
                                        <option value="Bangarapet">Bangarapet</option>
                                        <option value="Malur">Malur</option>
                                        <option value="Mulbagal">Mulbagal</option>
                                        <option value="KGF">KGF (Kolar Gold Fields)</option>
                                        <option value="All">All Kolar District</option>
                                    </select>
                                </div>
                                <!-- Q16: Company Bio -->
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold">Brief Company Description <span
                                            class="text-muted">(shown to candidates)</span></label>
                                    <textarea name="bio" class="form-control border-0 bg-light py-2" rows="3"
                                        placeholder="Tell candidates about your company culture, what you do, and why they should work for you..."></textarea>
                                    <small class="text-muted">Max 500 characters</small>
                                </div>

                                <!-- Terms -->
                                <div class="col-md-12">
                                    <div class="form-check mt-2">
                                        <input type="checkbox" class="form-check-input" id="terms" required>
                                        <label class="form-check-label small" for="terms">
                                        I agree to the <a href="<?= base_url('terms') ?>" target="_blank" class="text-danger fw-bold">Terms of Service</a> and confirm that the information provided is accurate.
                                    </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary fw-bold px-4 rounded-pill"
                                    onclick="goToStep(2)"><i class="bi bi-arrow-left me-1"></i> Back</button>
                                <button type="submit" class="btn btn-danger fw-bold px-5 rounded-pill shadow-sm">
                                    <i class="bi bi-check-circle me-1"></i> Create Employer Account
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <p class="text-muted small">Already have an account? <a href="<?= base_url('login') ?>"
                class="text-danger fw-bold text-decoration-none">Login here</a></p>
    </div>
</div>

<style>
    .role-card {
        transition: all 0.2s ease;
        border-color: #dee2e6 !important;
    }

    .role-card:hover,
    .role-card.selected {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.15);
        transform: translateY(-3px);
    }

    .step-indicator {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #e9ecef;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        transition: all 0.3s;
    }

    .step-indicator.active {
        background: #dc3545;
        color: #fff;
        box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.2);
    }

    .step-indicator.done {
        background: #198754;
        color: #fff;
    }

    .step-line {
        flex: 1;
        height: 3px;
        background: #dee2e6;
        max-width: 80px;
        border-radius: 2px;
    }
</style>

<script>
    function setRole(role) {
        document.getElementById('roleChooser').style.display = 'none';
        if (role === 'seeker') {
            document.getElementById('seekerForm').style.display = 'block';
        } else {
            document.getElementById('employerForm').style.display = 'block';
        }
    }

    function goToStep(step) {
    const form = document.getElementById('employerRegForm');
    // Step validation for Step 1
    if (step === 2) {
        const name = form.querySelector('[name="name"]').value.trim();
        const email = form.querySelector('[name="email"]').value.trim();
        const phone = form.querySelector('[name="phone"]').value.trim();
        const pass = document.getElementById('regPass').value.trim();
        if (!name || !email || !phone || !pass) {
            alert('Please fill in all required fields in Step 1.');
            return;
        }
    }
    // Step validation for Step 2
    if (step === 3) {
        const company = form.querySelector('[name="company_name"]').value.trim();
        const industry = form.querySelector('[name="industry"]').value;
        const addr = form.querySelector('[name="address"]').value.trim();
        if (!company || !industry || !addr) {
            alert('Please fill in required company details (Company Name, Industry, Address).');
            return;
        }
    }

        [1, 2, 3].forEach(s => {
            document.getElementById('empStep' + s).style.display = 'none';
            const ind = document.getElementById('step' + s + 'ind');
            if (s < step) { ind.className = 'step-indicator done'; ind.innerHTML = '<i class="bi bi-check"></i>'; }
            else if (s === step) { ind.className = 'step-indicator active'; ind.textContent = s; }
            else { ind.className = 'step-indicator'; ind.textContent = s; }
        });
        document.getElementById('empStep' + step).style.display = 'block';
        const labels = ['', 'Step 1 of 3 — Account Credentials', 'Step 2 of 3 — Company Information', 'Step 3 of 3 — Hiring Preferences'];
        document.getElementById('stepLabel').textContent = labels[step];
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function toggleRegPass() {
        const input = document.getElementById('regPass');
        const icon = document.getElementById('regPassIcon');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    }

    function toggleSeekerPass() {
        const input = document.getElementById('seekerPass');
        const icon = document.getElementById('seekerPassIcon');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    }

    // Show employer form directly if old input had employer role
    document.addEventListener('DOMContentLoaded', function () {
        <?php if (old('role') === 'employer'): ?>
            setRole('employer');
        <?php elseif (old('role') === 'seeker'): ?>
            setRole('seeker');
        <?php endif; ?>
    });
</script>

<?= $this->endSection() ?>