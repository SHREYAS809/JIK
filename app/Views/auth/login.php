<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .login-wrapper {
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        padding: 40px 20px;
    }

    .login-card {
        width: 100%;
        max-width: 900px;
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        display: flex;
        box-shadow: 0 15px 35px rgba(220, 53, 69, 0.1);
    }

    .login-visual {
        flex: 1;
        position: relative;
        overflow: hidden;
        min-height: 400px;
    }

    .login-visual-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .login-visual-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(211, 47, 47, 0.75) 0%, rgba(0, 0, 0, 0.55) 100%);
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: flex-end;
        padding: 40px;
        color: white;
    }

    @media (max-width: 768px) {
        .login-visual {
            display: none;
        }

        .login-card {
            max-width: 450px;
        }
    }

    .login-form-side {
        flex: 1;
        padding: 60px 40px;
    }

    .login-illustration {
        width: 100%;
        max-width: 300px;
        margin-bottom: 30px;
    }

    .login-title {
        font-weight: 850;
        font-size: 1.8rem;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .btn-red {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
        padding: 14px;
        font-weight: 700;
        border-radius: 12px;
        transition: all 0.3s;
    }

    .btn-red:hover {
        background-color: #c82333;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }

    .form-control-custom {
        padding: 14px 20px;
        border-radius: 12px;
        background-color: #f8f9fa;
        border: 2px solid transparent;
        transition: all 0.3s;
    }

    .form-control-custom:focus {
        background-color: #ffffff;
        border-color: #dc3545;
        box-shadow: none;
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-visual">
            <img src="<?= base_url('assets/images/login_illustration.png') ?>" alt="Workplace" class="login-visual-img">
            <div class="login-visual-overlay">
                <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2 mb-3 small fw-bold">
                    <i class="bi bi-star-fill me-1 text-warning"></i> Kolar's #1 Job Platform
                </span>
                <h3 class="fw-bold mb-2" style="line-height:1.3;">Find Your <br>Dream Career</h3>
                <p class="mb-0 small opacity-75">Connect with 100s of employers across Kolar district</p>
            </div>
        </div>
        <div class="login-form-side">
            <div class="mb-4">
                <h2 class="login-title">Login</h2>
                <p class="text-muted">Access your account to continue</p>
            </div>

            <form action="<?= base_url('login') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Mobile Number or Email</label>
                    <input type="text" name="identity" class="form-control form-control-custom"
                        placeholder="e.g. 9876543210" required autofocus>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-bold text-muted text-uppercase m-0">Password</label>
                        <a href="<?= base_url('forgot-password') ?>"
                            class="small text-danger text-decoration-none fw-bold">Forgot?</a>
                    </div>
                    <div class="position-relative">
                        <input type="password" name="password" id="loginPass" class="form-control form-control-custom pe-5"
                            placeholder="Enter password" required>
                        <button class="btn border-0 position-absolute end-0 top-50 translate-middle-y text-muted px-3" type="button" onclick="toggleLoginPass()" style="z-index: 5;">
                            <i class="bi bi-eye fs-5" id="loginPassIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-red w-100 mb-4">
                    Login Now
                </button>

                <div class="text-center">
                    <p class="text-muted small mb-0">Don't have an account?
                        <a href="<?= base_url('register') ?>"
                            class="text-danger fw-bold text-decoration-none ms-1">Register Now</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleLoginPass() {
        const input = document.getElementById('loginPass');
        const icon = document.getElementById('loginPassIcon');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye fs-5' : 'bi bi-eye-slash fs-5';
    }
</script>

<?= $this->endSection() ?>