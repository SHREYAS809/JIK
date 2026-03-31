<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card border-0 shadow-sm p-5">
            <h2 class="fw-bold mb-4 border-start border-primary border-4 ps-3">About Jobs in Kolar</h2>
            <p class="lead text-muted lh-base mb-5">"Jobs in Kolar" is a premier regional job portal dedicated to
                connecting talent with opportunity within the Kolar district and surrounding areas.</p>

            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <h5 class="fw-bold text-primary">Our Mission</h5>
                    <p class="text-muted small lh-lg">To empower the local workforce by providing a transparent,
                        accessible, and official platform for employment opportunities in both private and industrial
                        manufacturing sectors.</p>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold text-primary">Local Empowerment</h5>
                    <p class="text-muted small lh-lg">We focus on regional industries, healthcare facilities, and
                        administrative offices to ensure that Kolar's talent remains a vital part of Kolar's growth.</p>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Why Choose Us?</h5>
            <div class="list-group list-group-flush mb-4">
                <div class="list-group-item bg-transparent border-0 ps-0">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> Verified employer network for safe
                    recruitment.
                </div>
                <div class="list-group-item bg-transparent border-0 ps-0">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> Dedicated focus on women-friendly
                    workplaces.
                </div>
                <div class="list-group-item bg-transparent border-0 ps-0">
                    <i class="bi bi-check-circle-fill text-success me-2"></i> Free for job seekers and local small
                    businesses.
                </div>
            </div>

            <p class="text-muted small">Designed to be official, trustworthy, and structured like a professional service
                portal, we adhere to the highest standards of data privacy and employment ethics.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>