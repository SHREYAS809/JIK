<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-sm p-5 rounded-4">
                <?php if ($success ?? false): ?>
                    <div class="bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-4"
                        style="width:80px;height:80px;">
                        <i class="bi bi-patch-check text-success" style="font-size:2.5rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Email Verified!</h3>
                    <p class="text-muted mb-4">Your account has been successfully verified. You can now log in.</p>
                    <a href="<?= base_url('login') ?>" class="btn btn-danger rounded-pill px-5 fw-bold shadow-sm">Login
                        Now</a>
                <?php else: ?>
                    <div class="bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-4"
                        style="width:80px;height:80px;">
                        <i class="bi bi-x-circle text-danger" style="font-size:2.5rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Invalid or Expired Link</h3>
                    <p class="text-muted mb-4">This verification link is invalid or has already been used.</p>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-danger rounded-pill px-5 fw-bold">Back to
                        Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>