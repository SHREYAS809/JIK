<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-lg border-0" style="border-top: 5px solid #d32f2f !important;">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="bg-danger bg-opacity-10 p-3 d-inline-block rounded-circle mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#d32f2f"
                            class="bi bi-shield-lock" viewBox="0 0 16 16">
                            <path
                                d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.88.544l.05.027.008.004.001.001a1 1 0 0 0 .95 0l.001-.001.007-.004.05-.027c.228-.124.534-.3.88-.544a10.725 10.725 0 0 0 2.287-2.233c1.527-1.998 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39 61.44 61.44 0 0 0-2.837-.856C9.988 1.4 8.627 1.252 8 1.252c-.627 0-1.988.15-3.338.338zM8.5 6.5a.5.5 0 0 1 1 0v3a.5.5 0 0 1-1 0v-3zM7 6.5a.5.5 0 0 1 1 0v3a.5.5 0 0 1-1 0v-3z" />
                            <path
                                d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.777 11.777 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7.158 7.158 0 0 0 1.048-.625 11.777 11.777 0 0 0 2.517-2.453c1.678-2.195 2.461-5.513 2.465-9.99a1.541 1.541 0 0 0-1.044-1.263 62.467 62.467 0 0 0-2.887-.87C9.843.266 8.627 0 8 0z" />
                        </svg>
                    </div>
                    <h3 class="fw-bold m-0 mt-2">Admin Portal</h3>
                    <p class="text-muted small">Authorized Access Only</p>
                </div>

                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Admin Credentials</label>
                        <input type="email" name="identity" class="form-control" required
                            placeholder="admin@jobsinkolar.com">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Secure Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="adminPassword" class="form-control border-end-0"
                                required placeholder="••••••••">
                            <button class="btn btn-light border-start-0" type="button" onclick="toggleAdminPass()"
                                id="eyeBtn">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 py-2 fw-bold shadow-sm">Authenticate</button>
                </form>

                <script>
                    function toggleAdminPass() {
                        const input = document.getElementById('adminPassword');
                        const icon = document.getElementById('eyeIcon');
                        if (input.type === 'password') {
                            input.type = 'text';
                            icon.className = 'bi bi-eye-slash';
                        } else {
                            input.type = 'password';
                            icon.className = 'bi bi-eye';
                        }
                    }
                </script>

                <div class="mt-4 text-center">
                    <a href="<?= base_url() ?>" class="text-decoration-none small text-muted"><i
                            class="bi bi-arrow-left"></i> Back to Public Website</a>
                </div>
            </div>
        </div>
        <p class="text-center mt-4 text-muted small">This is a restricted administration system. All activity is logged
            and monitored.</p>
    </div>
</div>
<?= $this->endSection() ?>