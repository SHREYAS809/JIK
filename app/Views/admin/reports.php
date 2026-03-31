<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0"><i class="bi bi-bar-chart-line text-danger me-2"></i> Reports & Analytics</h4>
            <span class="text-muted small">Live data from database</span>
        </div>

        <!-- Core Stats Row -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100 position-relative overflow-hidden">
                    <div class="bg-danger bg-opacity-10 rounded-circle p-2 d-inline-flex mb-2"><i
                            class="bi bi-briefcase text-danger fs-5"></i></div>
                    <h6 class="text-muted small text-uppercase mb-1">Total Jobs</h6>
                    <h3 class="fw-bold mb-0"><?= $stats['jobs'] ?></h3>
                    <small class="text-success"><i class="bi bi-circle-fill" style="font-size:6px"></i>
                        <?= $stats['active_jobs'] ?> Active</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100 position-relative overflow-hidden">
                    <div class="bg-dark bg-opacity-10 rounded-circle p-2 d-inline-flex mb-2"><i
                            class="bi bi-people fs-5"></i></div>
                    <h6 class="text-muted small text-uppercase mb-1">Job Seekers</h6>
                    <h3 class="fw-bold mb-0"><?= $stats['users'] ?></h3>
                    <small class="text-muted">Registered</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100 position-relative overflow-hidden">
                    <div class="bg-warning bg-opacity-10 rounded-circle p-2 d-inline-flex mb-2"><i
                            class="bi bi-building text-warning fs-5"></i></div>
                    <h6 class="text-muted small text-uppercase mb-1">Employers</h6>
                    <h3 class="fw-bold mb-0"><?= $stats['employers'] ?></h3>
                    <small class="text-muted">Registered</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100 position-relative overflow-hidden">
                    <div class="bg-success bg-opacity-10 rounded-circle p-2 d-inline-flex mb-2"><i
                            class="bi bi-send text-success fs-5"></i></div>
                    <h6 class="text-muted small text-uppercase mb-1">Applications</h6>
                    <h3 class="fw-bold mb-0"><?= $stats['applications'] ?></h3>
                    <small class="text-muted">Total Submitted</small>
                </div>
            </div>
        </div>

        <!-- Job Status Chart + Top Categories -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                    <h6 class="fw-bold mb-4">Job Status Breakdown</h6>
                    <canvas id="jobStatusChart" height="200"></canvas>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                    <h6 class="fw-bold mb-4">Top Job Categories</h6>
                    <?php if (!empty($top_categories)): ?>
                        <?php foreach ($top_categories as $cat): ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="fw-bold"><?= esc($cat['name']) ?></small>
                                    <small class="text-muted"><?= $cat['job_count'] ?> jobs</small>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 10px;">
                                    <?php $pct = $stats['jobs'] ? round($cat['job_count'] / $stats['jobs'] * 100) : 0; ?>
                                    <div class="progress-bar bg-danger" style="width: <?= $pct ?>%; border-radius: 10px;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted small text-center mt-4">No category data yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Activity Tables -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                        <h6 class="fw-bold mb-0">Recent Registered Seekers</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-2 small">Name</th>
                                    <th class="px-4 py-2 small">Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_seekers as $s): ?>
                                    <tr>
                                        <td class="px-4 py-2 small fw-bold"><?= esc($s['name']) ?></td>
                                        <td class="px-4 py-2 small text-muted"><?= esc($s['email']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                        <h6 class="fw-bold mb-0">Recent Job Postings</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-2 small">Title</th>
                                    <th class="px-4 py-2 small">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_jobs as $j): ?>
                                    <tr>
                                        <td class="px-4 py-2 small fw-bold"><?= esc($j['title']) ?></td>
                                        <td class="px-4 py-2">
                                            <span
                                                class="badge bg-<?= $j['status'] === 'active' ? 'success' : 'secondary' ?> bg-opacity-10 text-<?= $j['status'] === 'active' ? 'success' : 'secondary' ?>"><?= ucfirst($j['status']) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('jobStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Closed'],
            datasets: [{
                data: [<?= $stats['active_jobs'] ?>, <?= $stats['closed_jobs'] ?>],
                backgroundColor: ['#dc3545', '#e0e0e0'],
                borderWidth: 0
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom' } },
            cutout: '70%'
        }
    });
</script>
<?= $this->endSection() ?>