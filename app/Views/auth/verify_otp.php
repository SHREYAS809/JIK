<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 text-center">
                <div class="bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mx-auto mb-4"
                    style="width:70px;height:70px;">
                    <i class="bi bi-shield-lock text-danger" style="font-size:2rem;"></i>
                </div>

                <h3 class="fw-bold mb-2">Verify Your Email</h3>
                <p class="text-muted small mb-4">
                    Enter the 6-digit code we sent to <br>
                    <strong class="text-dark">
                        <?= esc(service('request')->getGet('email')) ?>
                    </strong>
                </p>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger border-0 small py-2 mb-4">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success border-0 small py-2 mb-4">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('verify-email') ?>" method="post" id="otpForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="email" value="<?= esc(service('request')->getGet('email')) ?>">

                    <div class="d-flex justify-content-between mb-4 otp-container">
                        <input type="text" maxlength="1" class="form-control otp-input" required>
                        <input type="text" maxlength="1" class="form-control otp-input" required>
                        <input type="text" maxlength="1" class="form-control otp-input" required>
                        <input type="text" maxlength="1" class="form-control otp-input" required>
                        <input type="text" maxlength="1" class="form-control otp-input" required>
                        <input type="text" maxlength="1" class="form-control otp-input" required>
                    </div>

                    <input type="hidden" name="otp" id="fullOtp">

                    <button type="submit" class="btn btn-danger w-100 py-3 fw-bold rounded-pill mb-4 shadow-sm">
                        Verify Account
                    </button>

                    <p class="text-muted small mb-0">
                        Didn't receive the code?
                        <a href="<?= base_url('resend-verification?email=' . urlencode(service('request')->getGet('email') ?? '')) ?>"
                            class="text-danger fw-bold text-decoration-none">Resend Code</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .otp-input {
        width: 50px;
        height: 60px;
        text-align: center;
        font-size: 1.5rem;
        font-weight: bold;
        border-radius: 12px;
        border: 2px solid #e9ecef;
        background-color: #f8f9fa;
        transition: all 0.2s;
    }

    .otp-input:focus {
        border-color: #dc3545;
        background-color: #fff;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.1);
        outline: none;
    }

    @media (max-width: 576px) {
        .otp-input {
            width: 40px;
            height: 50px;
            font-size: 1.2rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.otp-input');
        const fullOtpInput = document.getElementById('fullOtp');
        const form = document.getElementById('otpForm');

        inputs.forEach((input, index) => {
            // Handle input
            input.addEventListener('input', (e) => {
                if (e.inputType === "deleteContentBackward") return;

                if (input.value) {
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                }
                updateFullOtp();
            });

            // Handle backspace
            input.addEventListener('keydown', (e) => {
                if (e.key === "Backspace" && !input.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            // Handle paste
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasteData = e.clipboardData.getData('text').slice(0, inputs.length);
                if (!/^\d+$/.test(pasteData)) return;

                pasteData.split('').forEach((char, i) => {
                    if (inputs[index + i]) {
                        inputs[index + i].value = char;
                    }
                });
                updateFullOtp();
                if (index + pasteData.length < inputs.length) {
                    inputs[index + pasteData.length].focus();
                } else {
                    inputs[inputs.length - 1].focus();
                }
            });
        });

        function updateFullOtp() {
            let otp = "";
            inputs.forEach(input => otp += input.value);
            fullOtpInput.value = otp;
        }

        form.addEventListener('submit', function (e) {
            updateFullOtp();
            if (fullOtpInput.value.length !== 6) {
                e.preventDefault();
                alert('Please enter all 6 digits of the code.');
            }
        });
    });
</script>
<?= $this->endSection() ?>