<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white p-4 pt-5 text-center border-0">
                    <i class="bi bi-key fs-1 float-end opacity-25" style="margin-top: -20px;"></i>
                    <h3 class="fw-bold mb-1">Forgot Password</h3>
                    <p class="text-white text-opacity-75 mb-0">We will send a reset link to your email</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-danger rounded-3"
                            role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success bg-success bg-opacity-10 border-success text-success rounded-3"
                            role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('forgot-password') ?>" method="POST">
                        <div class="form-floating mb-4">
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="name@example.com" required>
                            <label for="email" class="text-muted"><i class="bi bi-envelope me-2"></i>Email
                                address</label>
                        </div>

                        <button type="submit"
                            class="btn btn-primary w-100 py-3 rounded-pill fw-bold fs-6 shadow-sm mb-4">
                            Send Reset Link <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="text-muted mb-0">Remembered your password? <a href="<?= base_url('login') ?>"
                                class="text-primary fw-bold text-decoration-none">Log in here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>