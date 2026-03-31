<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="bi bi-graph-up text-danger me-2"></i> Platform Analytics</h4>
            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Live</span>
        </div>

        <!-- KPI Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 text-center">
                    <i class="bi bi-people-fill text-danger fs-1 mb-2"></i>
                    <h2 class="fw-bold mb-0"><?= $total_seekers ?></h2>
                    <p class="text-muted small mb-0">Total Job Seekers</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 text-center">
                    <i class="bi bi-building text-warning fs-1 mb-2"></i>
                    <h2 class="fw-bold mb-0"><?= $total_employers ?></h2>
                    <p class="text-muted small mb-0">Total Employers</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 rounded-4 text-center">
                    <i class="bi bi-briefcase-fill text-success fs-1 mb-2"></i>
                    <h2 class="fw-bold mb-0"><?= $total_jobs ?></h2>
                    <p class="text-muted small mb-0">Total Jobs Posted</p>
                </div>
            </div>
        </div>

        <!-- Platform Metrics -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                    <h6 class="fw-bold mb-4">Platform Metrics</h6>
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <span class="text-muted">Total Applications</span>
                        <span class="fw-bold fs-5 text-danger"><?= $total_apps ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <span class="text-muted">Avg. Applications per Job</span>
                        <span class="fw-bold fs-5"><?= $avg_apps ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <span class="text-muted">Seeker to Employer Ratio</span>
                        <span
                            class="fw-bold fs-5"><?= $total_employers > 0 ? round($total_seekers / $total_employers, 1) : 'N/A' ?>:1</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted">Platform Uptime</span>
                        <span class="fw-bold text-success">99.9%</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                    <h6 class="fw-bold mb-4">Top Hiring Employers</h6>
                    <?php if (!empty($top_employers)): ?>
                        <?php foreach ($top_employers as $i => $emp): ?>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle"
                                        style="width:28px;height:28px;display:flex;align-items:center;justify-content:center;"><?= $i + 1 ?></span>
                                    <span class="fw-bold small"><?= esc($emp['company_name']) ?></span>
                                </div>
                                <span class="badge bg-light text-dark"><?= $emp['job_count'] ?> jobs</span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center small mt-4">No employer data yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- User vs Jobs chart -->
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <h6 class="fw-bold mb-4">Platform Overview Chart</h6>
            <canvas id="platformChart" height="100"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('platformChart'), {
        type: 'bar',
        data: {
            labels: ['Seekers', 'Employers', 'Jobs Posted', 'Applications'],
            datasets: [{
                label: 'Platform Activity',
                data: [<?= $total_seekers ?>, <?= $total_employers ?>, <?= $total_jobs ?>, <?= $total_apps ?>],
                backgroundColor: ['rgba(220,53,69,0.8)', 'rgba(255,193,7,0.8)', 'rgba(25,135,84,0.8)', 'rgba(13,202,240,0.8)'],
                borderRadius: 8
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } } }
        }
    });
</script>
<?= $this->endSection() ?>