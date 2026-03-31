<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5 mt-4">
    <div class="text-center mb-5">
        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mb-3 fw-medium">Pricing
            Plans</span>
        <h1 class="fw-bold display-5 mb-3 text-dark">Upgrade your recruiting potential</h1>
        <p class="text-muted fs-5">Choose a transparent pricing plan that fits your hiring goals.</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm border-0 rounded-3 mb-4 text-center">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="row g-4 justify-content-center">
        <?php foreach ($plans as $plan): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                    <?php if ($plan['name'] == 'Pro Plan'): ?>
                        <div class="position-absolute top-0 start-50 translate-middle-x bg-primary text-white px-4 py-1 rounded-bottom-3 small fw-bold shadow-sm"
                            style="z-index: 10;">MOST POPULAR</div>
                    <?php endif; ?>

                    <div class="card-body p-5">
                        <h4 class="card-title fw-bold text-dark mb-3">
                            <?= esc($plan['name']) ?>
                        </h4>
                        <div class="mb-4">
                            <span class="fs-1 fw-bold text-dark">₹
                                <?= number_format($plan['price'], 0) ?>
                            </span>
                            <span class="text-muted">/month</span>
                        </div>

                        <p class="text-muted mb-4 pb-3 border-bottom border-light">Perfect for growing companies looking to
                            rapidly expand their talent pool in the Kolar region.</p>

                        <ul class="list-unstyled mb-5">
                            <li class="mb-3 d-flex align-items-center text-secondary">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                <?= $plan['job_limit'] == -1 ? 'Unlimited' : $plan['job_limit'] ?> Job Postings
                            </li>
                            <?php
                            $features = json_decode($plan['features'], true) ?? [];
                            foreach ($features as $feature):
                                ?>
                                <li class="mb-3 d-flex align-items-center text-secondary">
                                    <i class="bi bi-check-circle-fill text-success me-3 fs-5"></i>
                                    <?= esc($feature) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <a href="<?= base_url('employer/checkout/' . $plan['id']) ?>"
                            class="btn <?= $plan['name'] == 'Pro Plan' ? 'btn-primary' : 'btn-outline-primary' ?> w-100 py-3 rounded-pill fw-bold fs-6">
                            Select
                            <?= esc($plan['name']) ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>