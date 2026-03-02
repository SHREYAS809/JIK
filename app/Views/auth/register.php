<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <h3 class="text-center fw-bold mb-4">Create Your Account</h3>
                <form action="<?= base_url('register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control" required value="<?= old('name') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control" required value="<?= old('email') ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required placeholder="Min 8 characters">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" name="phone" id="phone" class="form-control" value="<?= old('phone') ?>">
                        </div>
                    </div>
                    <div class="mb-3" id="company_field" style="display: none;">
                        <label for="company_name" class="form-label">Company Name</label>
                        <input type="text" name="company_name" id="company_name" class="form-control" value="<?= old('company_name') ?>" placeholder="e.g. Kolar Industries Pvt Ltd">
                    </div>

                    <div class="mb-4">
                        <label for="role" class="form-label">Are you a?</label>
                        <select name="role" id="role" class="form-select" required onchange="toggleCompanyField()">
                            <option value="seeker" <?= old('role') == 'seeker' ? 'selected' : '' ?>>Job Seeker</option>
                            <option value="employer" <?= old('role') == 'employer' ? 'selected' : '' ?>>Employer</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Register</button>
                </form>

                <script>
                    function toggleCompanyField() {
                        const role = document.getElementById('role').value;
                        const companyField = document.getElementById('company_field');
                        const companyInput = document.getElementById('company_name');
                        
                        if (role === 'employer') {
                            companyField.style.display = 'block';
                            companyInput.setAttribute('required', 'required');
                        } else {
                            companyField.style.display = 'none';
                            companyInput.removeAttribute('required');
                        }
                    }
                    
                    // Run on load in case of 'old' input
                    document.addEventListener('DOMContentLoaded', toggleCompanyField);
                </script>
                <div class="mt-4 text-center">
                    <p class="text-muted small">Already have an account? <a href="<?= base_url('login') ?>" class="text-decoration-none">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
