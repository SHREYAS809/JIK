<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    /* Home Page Specific Styles */
    .hero-section {
        background: linear-gradient(135deg, #fff5f5 0%, #fff 100%);
        border-radius: var(--radius-xl);
        padding: 5rem 2rem;
        position: relative;
        overflow: hidden;
        margin-top: 2rem;
        border: 1px solid #fee2e2;
    }

    .hero-bg-shape {
        position: absolute;
        top: -20%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(211, 47, 47, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        z-index: 0;
    }

    .hero-title {
        font-weight: 800;
        font-size: 4rem;
        letter-spacing: -1.5px;
        color: var(--text-main);
        line-height: 1.1;
        position: relative;
        z-index: 1;
        margin-bottom: 1.5rem;
    }

    .hero-title span {
        background: linear-gradient(135deg, var(--primary-color), #ff5252);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Advanced Search Box */
    .search-container {
        background: var(--bg-color);
        border-radius: var(--radius-pill);
        padding: 8px;
        box-shadow: var(--shadow-md);
        position: relative;
        z-index: 1;
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
        margin-top: 2rem;
    }

    .search-container:focus-within {
        box-shadow: 0 0 0 4px var(--primary-light), var(--shadow-lg);
        border-color: var(--primary-color);
    }

    .search-input,
    .search-select {
        border: none !important;
        background: transparent !important;
        font-size: 1.05rem;
        padding: 0.8rem 1.5rem;
        color: var(--text-main);
    }

    .search-input:focus,
    .search-select:focus {
        box-shadow: none !important;
    }

    .search-btn {
        border-radius: var(--radius-pill);
        padding: 0.8rem 2rem;
        font-weight: 700;
    }

    /* Categories Box */
    .category-box {
        border-radius: var(--radius-lg);
        padding: 2rem;
        text-align: center;
        background: var(--bg-color);
        border: 1px solid var(--border-color);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: block;
        text-decoration: none;
        color: var(--text-main);
    }

    .category-box:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }

    .category-icon-wrapper {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1.5rem;
        transition: all 0.3s ease;
    }

    .category-box:hover .category-icon-wrapper {
        transform: scale(1.1) rotate(5deg);
    }

    }

    .cat-health {
        background: #fee2e2;
        color: #b91c1c;
    }

    .cat-edu {
        background: #fff7ed;
        color: #c2410c;
    }

    .cat-women {
        background: #fff1f2;
        color: #e11d48;
    }

    .cat-manufacturing {
        background: #fef2f2;
        color: #b91c1c;
    }

    .cat-tech {
        background: #f8fafc;
        color: #334155;
    }

    /* Modern Job Card */
    .job-card {
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        background: var(--surface-color);
        padding: 1.75rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .job-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-hover);
        border-color: var(--primary-light);
    }

    .company-logo-box {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        border: 1px solid var(--border-color);
        background: #f8fafc;
    }

    .job-card .apply-btn {
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
        visibility: hidden;
    }

    .job-card:hover .apply-btn {
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
    }

    .job-meta-pill {
        background: var(--bg-color);
        border-radius: var(--radius-pill);
        padding: 0.4rem 1rem;
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* CTA Section */
    .cta-employer {
        background: linear-gradient(135deg, var(--text-main) 0%, #333333 100%);
        border-radius: var(--radius-xl);
        color: white;
        position: relative;
        overflow: hidden;
        padding: 5rem 3rem;
    }

    .cta-employer::after {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(211, 47, 47, 0.2) 0%, rgba(255, 255, 255, 0) 70%);
        top: -100px;
        right: -100px;
        pointer-events: none;
        border-radius: 50%;
    }
</style>

<!-- Hero Section -->
<div class="hero-section mb-5">
    <div class="hero-bg-shape"></div>
    <div class="row align-items-center position-relative z-1">
        <div class="col-lg-7 mb-5 mb-lg-0 pe-lg-5 text-center text-lg-start">
            <span
                class="badge bg-white text-primary rounded-pill px-4 py-2 mb-4 shadow-sm border border-danger-subtle fs-6 fw-bold">
                🚀 Kolar's Premium Talent Network
            </span>
            <h1 class="hero-title">Your next career<br><span>starts here in Kolar</span></h1>
            <p class="fs-5 text-muted mb-5 pe-lg-5">Connecting local talent with the best employers in Kolar. Explore
                jobs in Manufacturing, Technology, Healthcare, and many more.</p>

            <!-- Search Bar -->
            <form action="<?= base_url('jobs') ?>" method="get" class="search-container">
                <?= csrf_field() ?>
                <div class="row g-0 align-items-center">
                    <div class="col-md-5 border-end">
                        <div class="d-flex align-items-center px-2">
                            <i class="bi bi-search text-muted ms-3 fs-5"></i>
                            <input type="text" name="search" class="form-control shadow-none search-input w-100"
                                placeholder="Job title or keyword...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center px-2">
                            <i class="bi bi-geo-alt text-muted ms-3 fs-5"></i>
                            <?php $db = \Config\Database::connect();
                            $categories = $db->table('categories')->get()->getResultArray(); ?>
                            <select name="category" class="form-select shadow-none search-select w-100">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 p-1">
                        <button type="submit"
                            class="btn btn-primary search-btn w-100 h-100 d-flex align-items-center justify-content-center gap-2">
                            Search <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>

            <div class="mt-4 d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 align-items-center">
                <span class="fw-bold text-main fs-6">Trending:</span>
                <span class="badge-soft badge-soft-primary px-3 py-2">Remote Work</span>
                <span class="badge-soft badge-soft-success px-3 py-2">Data Entry</span>
                <span class="badge-soft badge-soft-info px-3 py-2">Nursing</span>
            </div>
        </div>
        <div class="col-lg-5 text-center position-relative">
            <!-- Hero Illustration / Image -->
            <img src="<?= base_url('assets/images/indian_hero_photo_1772773655012.png') ?>" alt="Professionals"
                class="img-fluid rounded-4 shadow-lg border border-white border-5"
                style="object-fit: cover; max-height: 550px; width: 100%; border-radius: var(--radius-xl) !important;">

            <!-- Floating Elements -->
            <div class="position-absolute bg-white rounded-pill px-4 py-3 shadow-lg d-flex align-items-center gap-3"
                style="bottom: 15%; left: -10%;">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center"
                    style="width:40px;height:40px;"><i class="bi bi-check-lg fs-4"></i></div>
                <div class="text-start">
                    <div class="fw-bold text-dark lh-1">10k+</div>
                    <div class="small text-muted">Jobs Filled</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- How It Works Section -->
<div class="py-5 mb-5 bg-white shadow-sm border border-light p-4 p-md-5"
    style="border-radius: var(--radius-xl) !important;">
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-2">How It Works</h2>
        <p class="text-muted fs-5 mb-0">Get hired in 3 simple steps</p>
    </div>
    <div class="row g-4 text-center px-lg-4">
        <div class="col-md-4">
            <img src="<?= base_url('assets/images/indian_workers_step1_1772773221294.png') ?>" alt="Create Profile"
                class="img-fluid rounded-4 shadow-sm mb-4" style="object-fit: cover; height: 220px; width: 100%;">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 fs-5 fw-bold shadow-sm"
                style="width: 48px; height: 48px;">1</div>
            <h4 class="fw-bold">Create Profile</h4>
            <p class="text-muted px-3">Sign up and build your professional profile to showcase your skills.</p>
        </div>
        <div class="col-md-4">
            <img src="<?= base_url('assets/images/indian_workers_step2_fixed_1772773503177.png') ?>" alt="Search Jobs"
                class="img-fluid rounded-4 shadow-sm mb-4" style="object-fit: cover; height: 220px; width: 100%;">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 fs-5 fw-bold shadow-sm"
                style="width: 48px; height: 48px;">2</div>
            <h4 class="fw-bold">Search Jobs</h4>
            <p class="text-muted px-3">Browse through thousands of verified opportunities in your field.</p>
        </div>
        <div class="col-md-4">
            <img src="<?= base_url('assets/images/indian_workers_step3_1772773254197.png') ?>" alt="Get Hired"
                class="img-fluid rounded-4 shadow-sm mb-4" style="object-fit: cover; height: 220px; width: 100%;">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 fs-5 fw-bold shadow-sm"
                style="width: 48px; height: 48px;">3</div>
            <h4 class="fw-bold">Get Hired</h4>
            <p class="text-muted px-3">Apply, interview, and land your next great career opportunity.</p>
        </div>
    </div>
</div>

<!-- Browse By Category -->
<div class="py-5 mb-5">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-2">Explore Categories</h2>
            <p class="text-muted fs-5 mb-0">Find a role that fits your passion</p>
        </div>
        <a href="<?= base_url('jobs') ?>"
            class="btn btn-outline-primary d-none d-md-inline-flex align-items-center gap-2">View All Fields <i
                class="bi bi-arrow-right"></i></a>
    </div>

    <div class="row g-4">
        <div class="col-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=1') ?>" class="category-box">
                <div class="category-icon-wrapper cat-manufacturing"><i class="bi bi-factory"></i></div>
                <h5 class="fw-bold mb-1">Manufacturing</h5>
                <p class="text-muted small mb-0">Industrial & production</p>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=2') ?>" class="category-box">
                <div class="category-icon-wrapper cat-tech"><i class="bi bi-laptop"></i></div>
                <h5 class="fw-bold mb-1">Technology</h5>
                <p class="text-muted small mb-0">IT & software roles</p>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=3') ?>" class="category-box">
                <div class="category-icon-wrapper cat-health"><i class="bi bi-heart-pulse"></i></div>
                <h5 class="fw-bold mb-1">Healthcare</h5>
                <p class="text-muted small mb-0">Medical & nursing</p>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="<?= base_url('jobs?filter=women') ?>" class="category-box">
                <div class="category-icon-wrapper cat-women"><i class="bi bi-gender-female"></i></div>
                <h5 class="fw-bold mb-1">Women Friendly</h5>
                <p class="text-muted small mb-0">Secure opportunities</p>
            </a>
        </div>
    </div>
    <div class="text-center mt-4 d-md-none">
        <a href="<?= base_url('jobs') ?>" class="btn btn-outline-primary w-100">View All Fields</a>
    </div>
</div>

<!-- Featured Jobs -->
<div class="mb-5 bg-white shadow-sm border border-light p-4 p-md-5" style="border-radius: var(--radius-xl) !important;">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-bold mb-2">Recommended Jobs</h2>
            <p class="text-muted fs-5 mb-0">Based on your location and profile</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Job Card 1 -->
        <div class="col-md-6 col-xl-4">
            <div class="job-card">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex gap-3 align-items-center">
                        <div class="company-logo-box text-primary">🏢</div>
                        <div>
                            <h6 class="text-muted mb-0 fw-bold">Tech Vision</h6>
                            <div class="small text-muted"><i class="bi bi-geo-alt"></i> Kolar Center</div>
                        </div>
                    </div>
                    <span class="badge-soft badge-soft-success">Full-time</span>
                </div>

                <h4 class="fw-bold mb-3">Digital Marketing Executive</h4>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="job-meta-pill"><i class="bi bi-currency-rupee text-primary"></i> 15k - 25k</span>
                    <span class="job-meta-pill"><i class="bi bi-briefcase text-primary"></i> 1-3 Yrs</span>
                    <span class="job-meta-pill"><i class="bi bi-mortarboard text-primary"></i> Graduate</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                    <span class="text-muted small fw-medium text-primary"><i class="bi bi-clock"></i> 2 days ago</span>
                    <a href="#" class="btn btn-primary apply-btn">Apply Now</a>
                </div>
            </div>
        </div>

        <!-- Job Card 2 -->
        <div class="col-md-6 col-xl-4">
            <div class="job-card">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex gap-3 align-items-center">
                        <div class="company-logo-box text-danger">🏥</div>
                        <div>
                            <h6 class="text-muted mb-0 fw-bold">City Hospital</h6>
                            <div class="small text-muted"><i class="bi bi-geo-alt"></i> East Kolar</div>
                        </div>
                    </div>
                    <span class="badge-soft badge-soft-warning">Contract</span>
                </div>

                <h4 class="fw-bold mb-3">Senior Nursing Staff</h4>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="job-meta-pill"><i class="bi bi-currency-rupee text-primary"></i> 25k - 35k</span>
                    <span class="job-meta-pill"><i class="bi bi-briefcase text-primary"></i> 3+ Yrs</span>
                    <span class="job-meta-pill"><i class="bi bi-hospital text-primary"></i> B.Sc Nursing</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                    <span class="text-muted small fw-medium text-danger"><i class="bi bi-fire"></i> Hot Job</span>
                    <a href="#" class="btn btn-primary apply-btn">Apply Now</a>
                </div>
            </div>
        </div>

        <!-- Job Card 3 -->
        <div class="col-md-6 col-xl-4">
            <div class="job-card">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex gap-3 align-items-center">
                        <div class="company-logo-box text-success">🎓</div>
                        <div>
                            <h6 class="text-muted mb-0 fw-bold">Little Angels</h6>
                            <div class="small text-muted"><i class="bi bi-geo-alt"></i> Kolar</div>
                        </div>
                    </div>
                    <span class="badge-soft badge-soft-primary">Part-time</span>
                </div>

                <h4 class="fw-bold mb-3">Pre-School Teacher</h4>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="job-meta-pill"><i class="bi bi-currency-rupee text-primary"></i> 10k - 15k</span>
                    <span class="job-meta-pill"><i class="bi bi-briefcase text-primary"></i> Fresher</span>
                    <span class="job-meta-pill"><i class="bi bi-person-hearts text-primary"></i> Women pref.</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                    <span class="text-muted small fw-medium"><i class="bi bi-clock"></i> 5 hours ago</span>
                    <a href="#" class="btn btn-primary apply-btn">Apply Now</a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="<?= base_url('jobs') ?>" class="btn btn-outline-primary btn-lg">Explore More Jobs <i
                class="bi bi-chevron-down ms-2"></i></a>
    </div>
</div>

<!-- Employer CTA -->
<div class="cta-employer shadow-lg mb-5 mt-5">
    <div class="row align-items-center position-relative z-1">
        <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0">
            <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-4 py-2 mb-3 fs-6">For Employers</span>
            <h2 class="fw-bold mb-3 display-5">Looking to hire the best talent?</h2>
            <p class="fs-5 mb-4 text-white text-opacity-75 pe-lg-5">Create an employer account, post jobs securely, and
                reach thousands of verified local professionals in the Kolar region.</p>
            <a href="<?= base_url('register?type=employer') ?>"
                class="btn btn-primary btn-lg bg-white text-primary border-0 px-5 py-3 rounded-pill fw-bold shadow-lg d-inline-flex align-items-center justify-content-center gap-2"
                style="background-color: white !important;">
                Post a Job Free <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="col-lg-6">
            <img src="<?= base_url('assets/images/indian_workers_employer_1772773268943.png') ?>" alt="Employers"
                class="img-fluid rounded-4 shadow-lg border border-white border-2"
                style="object-fit: cover; height: 350px; width: 100%;">
        </div>
    </div>
</div>

<?= $this->endSection() ?>