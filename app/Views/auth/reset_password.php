<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white p-4 pt-5 text-center border-0">
                    <i class="bi bi-shield-lock fs-1 float-end opacity-25" style="margin-top: -20px;"></i>
                    <h3 class="fw-bold mb-1">Set New Password</h3>
                    <p class="text-white text-opacity-75 mb-0">Enter a new secure password</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-danger rounded-3"
                            role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('reset-password') ?>" method="POST">
                        <input type="hidden" name="token" value="<?= esc($token) ?>">

                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="New Password" required minlength="6">
                            <label for="password" class="text-muted"><i class="bi bi-lock me-2"></i>New Password</label>
                            <div class="form-text mt-2"><small>Must be at least 6 characters long.</small></div>
                        </div>

                        <div class="form-floating mb-5">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                placeholder="Confirm Password" required minlength="6">
                            <label for="confirm_password" class="text-muted"><i class="bi bi-lock-fill me-2"></i>Confirm
                                Password</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold fs-6 shadow-sm">
                            Reset Password <i class="bi bi-check2-circle ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>