<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <h4 class="fw-bold mb-4">Interview Scheduler</h4>
        
        <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 20px;">
            <div class="mb-4">
                <i class="bi bi-calendar-check text-primary" style="font-size: 4rem;"></i>
            </div>
            <h5 class="fw-bold">Professional scheduling is around the corner!</h5>
            <p class="text-muted">You will soon be able to sync your Google Calendar and send automated interview invites to candidates via SMS and Email.</p>
            <div class="mt-4">
                <button class="btn btn-primary px-4 fw-bold shadow-sm">Notify Me When Ready</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
