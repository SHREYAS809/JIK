<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white p-4 pt-5 border-0 text-center">
                    <h3 class="fw-bold mb-1">Secure Checkout</h3>
                    <p class="text-white text-opacity-75 mb-0">Complete your purchase to activate the plan</p>
                </div>
                <div class="card-body p-4 p-md-5">

                    <div class="d-flex justify-content-between align-items-center mb-4 pb-4 border-bottom border-light">
                        <div>
                            <h5 class="fw-bold text-dark mb-1">
                                <?= esc($plan['name']) ?>
                            </h5>
                            <small class="text-muted">Monthly Subscription</small>
                        </div>
                        <h4 class="fw-bold text-primary mb-0">₹
                            <?= number_format($plan['price'], 2) ?>
                        </h4>
                    </div>

                    <div class="mb-5">
                        <h6 class="fw-bold text-dark mb-3">Plan Features Included:</h6>
                        <ul class="list-unstyled mb-0 row">
                            <li class="col-6 mb-2 text-secondary"><i class="bi bi-check2 text-success me-2"></i>
                                <?= $plan['job_limit'] == -1 ? 'Unlimited' : $plan['job_limit'] ?> Job Postings
                            </li>
                            <?php
                            $features = json_decode($plan['features'], true) ?? [];
                            foreach ($features as $feature):
                                ?>
                                <li class="col-6 mb-2 text-secondary"><i class="bi bi-check2 text-success me-2"></i>
                                    <?= esc($feature) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Razorpay Checkout Form -->
                    <form action="<?= base_url('employer/billing/verify') ?>" method="POST" id="razorpay-form">
                        <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">

                        <button type="button" id="rzp-button1"
                            class="btn btn-primary w-100 py-3 rounded-pill fw-bold fs-5 shadow-sm d-flex align-items-center justify-content-center gap-3">
                            <i class="bi bi-shield-lock"></i> Pay ₹
                            <?= number_format($plan['price'], 0) ?> Securely
                        </button>
                    </form>

                </div>
            </div>

            <div class="text-center mt-4">
                <img src="https://customercarecontacts.com/wp-content/uploads/2021/08/Razorpay-logo.png"
                    alt="Secured by Razorpay" style="height: 30px; opacity: 0.6; mix-blend-mode: multiply;">
            </div>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
<?php if ($razorpayId === 'rzp_test_dummykey12345'): ?>
    // ==========================================
    // MOCK PAYMENT FLOW (NO API KEYS CONFIGURED)
    // ==========================================
    document.getElementById('rzp-button1').innerHTML = '<i class="bi bi-shield-lock"></i> Simulate Payment Success';
    document.getElementById('rzp-button1').classList.replace('btn-primary', 'btn-success');
    
    document.getElementById('rzp-button1').onclick = function(e){
        e.preventDefault();
        // Generate fake Razorpay IDs to bypass verification
        document.getElementById('razorpay_payment_id').value = 'pay_dummy_' + Math.floor(Math.random() * 1000000);
        document.getElementById('razorpay_order_id').value = '<?= $order->id ?>';
        document.getElementById('razorpay_signature').value = 'dummy_signature_hash_12345';
        
        // Submit the form immediately to verify controller
        document.getElementById('razorpay-form').submit();
    }
<?php else: ?>
    // ==========================================
    // ACTUAL RAZORPAY PRODUCTION/TEST FLOW
    // ==========================================
    var options = {
        "key": "<?= $razorpayId ?>",
        "amount": "<?= $order->amount ?>",
        "currency": "INR",
        "name": "Jobs in Kolar",
        "description": "<?= esc($plan['name']) ?> Subscription",
        "image": "<?= base_url('assets/images/logo-icon.png') ?>", // Needs valid absolute URL
        "order_id": "<?= $order->id ?>",
        "handler": function (response) {
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            document.getElementById('razorpay-form').submit();
        },
        "prefill": {
            "name": "<?= session()->get('user_name') ?>",
            "email": "employer@example.com",
        },
        "theme": {
            "color": "#4F46E5"
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.on('payment.failed', function (response) {
        alert("Payment Failed. Reason: " + response.error.description);
    });
    document.getElementById('rzp-button1').onclick = function (e) {
        rzp1.open();
        e.preventDefault();
    }
<?php endif; ?>
</script>
<?= $this->endSection() ?>