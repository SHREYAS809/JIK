<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="text-center py-5">
            <div class="bg-warning bg-opacity-10 p-5 rounded-4 border border-warning border-opacity-25 shadow-sm mx-auto"
                style="max-width: 600px;">
                <i class="bi bi-stars display-1 text-warning mb-4"></i>
                <h2 class="fw-bold text-dark">Premium Feature</h2>
                <p class="text-muted fs-5 mb-4">Upgrade to **Premium** to access advanced candidate filtering and search
                    through our talent database.</p>

                <div class="row g-3 text-start mb-4">
                    <div class="col-6"><i class="bi bi-check-circle-fill text-success me-2"></i> Skill-based Search
                    </div>
                    <div class="col-6"><i class="bi bi-check-circle-fill text-success me-2"></i> Experience Filtering
                    </div>
                    <div class="col-6"><i class="bi bi-check-circle-fill text-success me-2"></i> Education Match</div>
                    <div class="col-6"><i class="bi bi-check-circle-fill text-success me-2"></i> Location Targeting
                    </div>
                </div>

                <a href="<?= base_url('employer/pricing') ?>"
                    class="btn btn-warning btn-lg w-100 fw-bold py-3 shadow-sm rounded-3">
                    <i class="bi bi-lightning-fill me-2"></i> Upgrade to Premium
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>