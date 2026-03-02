<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<div class="p-5 mb-4 bg-light rounded-3 shadow-sm border border-primary border-opacity-10" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container-fluid py-5 text-center">
        <h1 class="display-5 fw-bold text-navy">Connecting Talent with Opportunity in Kolar</h1>
        <p class="col-md-8 mx-auto fs-4 text-muted">A dedicated platform for local employment, institutional services, and official job listings in the Kolar region.</p>
        
        <!-- Search Bar -->
        <div class="row justify-content-center mt-5">
            <div class="col-md-10">
                <form action="<?= base_url('jobs') ?>" method="get" class="row g-2 bg-white p-3 rounded shadow-sm border">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control form-control-lg border-0 shadow-none" placeholder="Job title, skills, or company">
                    </div>
                    <div class="col-md-4 border-start">
                        <select name="category" class="form-select form-select-lg border-0 shadow-none">
                            <option value="">All Categories</option>
                            <option value="government">Government / Institutional</option>
                            <option value="it">Information Technology</option>
                            <option value="healthcare">Healthcare</option>
                            <option value="manufacturing">Manufacturing</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Search Jobs</button>
                    </div>
                </form>
                <div class="mt-3 text-muted small">
                    Popular: <span class="badge bg-secondary opacity-75">Full-time</span> <span class="badge bg-secondary opacity-75">Work from Kolar</span> <span class="badge bg-secondary opacity-75">Government</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Category Highlights -->
<div class="row g-4 mt-5">
    <div class="col-md-12">
        <h4 class="fw-bold mb-4 border-start border-primary border-4 ps-3">Job Categories</h4>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center p-4">
            <div class="card-body">
                <h5 class="fw-bold">Private Sector</h5>
                <p class="text-muted small">Local businesses & industries</p>
                <a href="<?= base_url('jobs?type=private') ?>" class="btn btn-outline-primary btn-sm mt-2">View Jobs</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center p-4">
            <div class="card-body">
                <h5 class="fw-bold">Women-Friendly</h5>
                <p class="text-muted small">Safe and inclusive workplaces</p>
                <a href="<?= base_url('jobs?filter=women') ?>" class="btn btn-outline-success btn-sm mt-2">Explore</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center p-4">
            <div class="card-body">
                <h5 class="fw-bold">Apprenticeship</h5>
                <p class="text-muted small">Skill development programs</p>
                <a href="<?= base_url('jobs?type=internship') ?>" class="btn btn-outline-primary btn-sm mt-2">View Openings</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center p-4">
            <div class="card-body">
                <h5 class="fw-bold">Daily Wage</h5>
                <p class="text-muted small">Short-term local opportunities</p>
                <a href="<?= base_url('jobs?type=contract') ?>" class="btn btn-outline-primary btn-sm mt-2">View List</a>
            </div>
        </div>
    </div>
</div>

<!-- Latest Jobs Preview -->
<div class="mt-5 pt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0 border-start border-primary border-4 ps-3">Latest Openings</h4>
        <a href="<?= base_url('jobs') ?>" class="text-primary text-decoration-none fw-bold">View All Jobs →</a>
    </div>
    <div class="row g-3">
        <!-- Static Placeholder Cards for UI preview -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-light rounded p-3 me-3">🏢</div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold mb-1">Office Assistant</h6>
                            <span class="badge bg-success bg-opacity-10 text-success">Full-time</span>
                        </div>
                        <p class="text-muted small mb-0">Regional Admin Office, Kolar</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-primary fw-bold small">₹15,000 - 20,000</span>
                            <a href="#" class="btn btn-sm btn-outline-primary px-3">Quick Apply</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-light rounded p-3 me-3">🏥</div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold mb-1">Nursing Staff</h6>
                            <span class="badge bg-success bg-opacity-10 text-success">Contract</span>
                        </div>
                        <p class="text-muted small mb-0">Kolar City Hospital</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-primary fw-bold small">₹25,000 - 30,000</span>
                            <a href="#" class="btn btn-sm btn-outline-primary px-3">Quick Apply</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA for Employers -->
<div class="card bg-navy text-white text-center p-5 mt-5 shadow border-0" style="background-color: #003366;">
    <div class="card-body">
        <h2 class="fw-bold mb-3">Hiring in Kolar?</h2>
        <p class="fs-5 opacity-75">Connect with the best local talent from within the district. Post your vacancies for free.</p>
        <div class="mt-4">
            <a href="<?= base_url('register?type=employer') ?>" class="btn btn-light btn-lg px-5 fw-bold text-primary">Post a Job for Free</a>
        </div>
    </div>
</div>

<style>
    .text-navy { color: #003366; }
    .bg-navy { background-color: #003366; }
</style>
<?= $this->endSection() ?>
