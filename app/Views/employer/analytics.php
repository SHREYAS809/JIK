<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Hiring Analytics</h4>
        
        <div class="row mb-5 g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 16px; background: linear-gradient(135deg, #0d6efd, #0b5ed7); color: white;">
                    <h6 class="small fw-bold border-bottom border-white border-opacity-25 pb-2 mb-3">Total Job Views</h6>
                    <h2 class="fw-bold mb-1">1,284</h2>
                    <p class="small mb-0 opacity-75">+12.5% from last month</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 16px; background: linear-gradient(135deg, #198754, #157347); color: white;">
                    <h6 class="small fw-bold border-bottom border-white border-opacity-25 pb-2 mb-3">Conversion Rate</h6>
                    <h2 class="fw-bold mb-1">4.2%</h2>
                    <p class="small mb-0 opacity-75">Views to Applications</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 16px; background: linear-gradient(135deg, #6f42c1, #59359a); color: white;">
                    <h6 class="small fw-bold border-bottom border-white border-opacity-25 pb-2 mb-3">Time-to-Hire</h6>
                    <h2 class="fw-bold mb-1">12 Days</h2>
                    <p class="small mb-0 opacity-75">Regional Average: 18 Days</p>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 20px;">
            <div class="mb-4">
                <i class="bi bi-graph-up text-primary" style="font-size: 4rem;"></i>
            </div>
            <h5 class="fw-bold">Detailed performance charts coming soon!</h5>
            <p class="text-muted">We are integrating a real-time data visualization engine to help you track candidate trends in Kolar.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
