<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-6 text-center">
        <div class="card border-0 shadow-sm p-5">
            <div class="text-danger mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor" class="bi bi-shield-lock-fill" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.777 11.777 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7.158 7.158 0 0 0 1.048-.625 11.777 11.777 0 0 0 2.517-2.453c1.678-2.195 2.461-5.513 2.465-9.99a1.541 1.541 0 0 0-1.044-1.263 62.467 62.467 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m0 5a1.5 1.5 0 0 1 .5 2.915V10a.5.5 0 0 1-1 0V7.915A1.5 1.5 0 0 1 8 5"/>
                </svg>
            </div>
            <h2 class="fw-bold mb-3">Access Denied</h2>
            <p class="text-muted mb-4">You do not have permission to access this section. This page is restricted to authorized personnel or specific user roles.</p>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <a href="<?= base_url() ?>" class="btn btn-primary px-4 fw-bold">Return Home</a>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-secondary px-4 fw-bold">Switch Account</a>
            </div>
            <p class="mt-4 small text-muted">If you believe this is an error, please contact the <a href="<?= base_url('contact') ?>">Administrator</a>.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
