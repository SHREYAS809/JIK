<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Billing & Plans</h4>
            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                <i class="bi bi-shield-check me-1"></i> Secure Payments
            </span>
        </div>
        
        <!-- Current Plan Status -->
        <div class="card border-0 shadow-sm p-4 mb-5" style="border-radius: 16px; background-color: #f8f9fa;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="fw-bold text-muted small text-uppercase mb-1">Active Membership</h6>
                    <h3 class="fw-bold mb-0">Starter Free Tier</h3>
                    <p class="text-muted mb-0 mt-2">Your plan will reset on <span class="fw-bold text-dark">01 April 2026</span>. Upgrade to unlock more candidates.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="bg-white p-3 rounded-3 shadow-sm d-inline-block text-center border">
                        <small class="text-muted d-block">Credits Remaining</small>
                        <h4 class="fw-bold mb-0 text-primary">7 / 10</h4>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-4">Choose the Right Plan for Your Business</h5>
        
        <!-- Pricing Plans Grid -->
        <div class="row g-4 mb-5">
            <!-- Basic Plan -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 20px;">
                    <div class="mb-4">
                        <h6 class="fw-bold text-muted text-uppercase small">Starter</h6>
                        <h2 class="fw-bold">₹0 <small class="text-muted fs-6 fw-normal">/mo</small></h2>
                    </div>
                    <ul class="list-unstyled mb-5">
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> 5 Job Listings</li>
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> 10 Candidate Unlocks</li>
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> Basic Search</li>
                        <li class="mb-3 small text-muted opacity-50"><i class="bi bi-x-circle me-2"></i> Priority Support</li>
                    </ul>
                    <button class="btn btn-outline-secondary w-100 fw-bold py-2 mt-auto disabled" style="border-radius: 12px;">Current Plan</button>
                </div>
            </div>

            <!-- Professional Plan -->
            <div class="col-md-4">
                <div class="card border-primary shadow-lg h-100 p-4" style="border-radius: 20px; border-width: 2px; position: relative; transform: scale(1.05); z-index: 1;">
                    <span class="badge bg-primary position-absolute top-0 start-50 translate-middle px-3 py-2 rounded-pill fw-bold">MOST POPULAR</span>
                    <div class="mb-4 mt-2">
                        <h6 class="fw-bold text-primary text-uppercase small">Professional</h6>
                        <h2 class="fw-bold">₹4,999 <small class="text-muted fs-6 fw-normal">/mo</small></h2>
                    </div>
                    <ul class="list-unstyled mb-5">
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> Unlimited Job Listings</li>
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> 100 Candidate Unlocks</li>
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> Verified Badge</li>
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> Priority Support</li>
                    </ul>
                    <button class="btn btn-primary w-100 fw-bold py-3 mt-auto shadow-sm" style="border-radius: 12px;">Upgrade Now</button>
                </div>
            </div>

            <!-- Enterprise Plan -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4" style="border-radius: 20px;">
                    <div class="mb-4">
                        <h6 class="fw-bold text-muted text-uppercase small">Enterprise</h6>
                        <h2 class="fw-bold">₹14,999 <small class="text-muted fs-6 fw-normal">/mo</small></h2>
                    </div>
                    <ul class="list-unstyled mb-5">
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> Unlimited Everything</li>
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> Dedicated Manager</li>
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> Custom Branding</li>
                        <li class="mb-3 small"><i class="bi bi-check-circle-fill text-success me-2"></i> API Access</li>
                    </ul>
                    <button class="btn btn-dark w-100 fw-bold py-2 mt-auto" style="border-radius: 12px;">Contact Sales</button>
                </div>
            </div>
        </div>

        <!-- Invoices -->
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
            <div class="card-header bg-white py-3 border-bottom fw-bold d-flex align-items-center">
                <i class="bi bi-clock-history me-2"></i> Recent Transactions
            </div>
            <div class="card-body py-5 text-center text-muted">
                <i class="bi bi-receipt fs-1 d-block mb-3 opacity-25"></i>
                <p class="mb-0">No invoices generated yet. Start with a premium plan to see history.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
