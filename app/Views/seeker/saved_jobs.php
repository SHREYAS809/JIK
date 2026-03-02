<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('seeker/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Saved Jobs</h4>
        <div class="card border-0 shadow-sm p-5 text-center">
            <div class="mb-4">
                <i class="bi bi-bookmark-heart text-muted" style="font-size: 3rem;"></i>
            </div>
            <h5 class="fw-bold">No saved jobs yet</h5>
            <p class="text-muted small">Save jobs that interest you to apply for them later. Your bookmarked listings will appear here.</p>
            <div class="mt-3">
                <a href="<?= base_url('jobs') ?>" class="btn btn-primary px-4 fw-bold">Explore Jobs</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
