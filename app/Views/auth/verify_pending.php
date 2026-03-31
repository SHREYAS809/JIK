<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-sm p-5 rounded-4">
                <div class="bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-4"
                    style="width:80px;height:80px;">
                    <i class="bi bi-envelope-open text-warning" style="font-size:2.5rem;"></i>
                </div>
                <h3 class="fw-bold mb-3">Verify Your Email</h3>
                <p class="text-muted mb-4">
                    We've sent a verification link to <strong>
                        <?= esc($email ?? 'your email address') ?>
                    </strong>.
                    <br>Please check your inbox and click the link to activate your account.
                </p>
                <div class="alert alert-light border rounded-3 text-start small">
                    <i class="bi bi-info-circle text-danger me-1"></i>
                    <strong>Didn't receive it?</strong> Check your spam folder, or
                    <a href="<?= base_url('resend-verification?email=' . urlencode($email ?? '')) ?>"
                        class="text-danger fw-bold text-decoration-none">resend the email</a>.
                </div>
                <?php if (ENVIRONMENT === 'development' && isset($dev_link)): ?>
                    <div class="alert alert-info border-0 rounded-3 text-start small mt-3">
                        <i class="bi bi-code-square me-1"></i>
                        <strong>Dev Mode:</strong> <a href="<?= $dev_link ?>"
                            class="text-decoration-none text-info fw-bold">Click here to verify instantly</a>
                    </div>
                <?php endif; ?>
                <a href="<?= base_url('login') ?>" class="btn btn-outline-danger rounded-pill mt-2 px-4 fw-bold">Back to
                    Login</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>