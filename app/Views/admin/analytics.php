<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">System Analytics</h4>
        
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 20px; background: linear-gradient(135deg, #1e1e2d, #2c2c44); color: white;">
                    <h6 class="small fw-bold opacity-75 mb-3">User Growth</h6>
                    <h2 class="fw-bold mb-1">+24%</h2>
                    <p class="small mb-0 text-success fw-bold"><i class="bi bi-arrow-up"></i> Trending Up</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 20px; background: linear-gradient(135deg, #2c2c44, #1e1e2d); color: white;">
                    <h6 class="small fw-bold opacity-75 mb-3">Job Liquidity</h6>
                    <h2 class="fw-bold mb-1">82%</h2>
                    <p class="small mb-0 text-info fw-bold">Active filled rate</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 20px; background: linear-gradient(135deg, #1e1e2d, #2c2c44); color: white;">
                    <h6 class="small fw-bold opacity-75 mb-3">Platform Health</h6>
                    <h2 class="fw-bold mb-1">99.9%</h2>
                    <p class="small mb-0 text-primary fw-bold">Uptime verified</p>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 20px;">
            <div class="mb-4">
                <i class="bi bi-pie-chart text-danger" style="font-size: 4rem;"></i>
            </div>
            <h5 class="fw-bold">Global Data Engine is warming up!</h5>
            <p class="text-muted">Detailed cross-modular reports on recruitment speed and regional demand in Kolar will appear here soon.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
