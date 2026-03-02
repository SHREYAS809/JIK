<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card border-0 shadow-sm overflow-hidden text-center p-0">
            <div class="row g-0">
                <div class="col-md-5 bg-navy text-white p-5 d-flex flex-column justify-content-center" style="background-color: #003366;">
                    <h3 class="fw-bold mb-4">Contact Us</h3>
                    <p class="small opacity-75 mb-4">Have questions about job listings or employer verification? Our regional support team is here to help.</p>
                    <div class="text-start small">
                        <p class="mb-2"><i class="bi bi-geo-alt me-2"></i> District Admin Road, Kolar-563101</p>
                        <p class="mb-2"><i class="bi bi-envelope me-2"></i> support@jobsinkolar.com</p>
                        <p><i class="bi bi-telephone me-2"></i> +91 8152 2XXXXX</p>
                    </div>
                </div>
                <div class="col-md-7 p-5">
                    <form action="#" method="post">
                        <?= csrf_field() ?>
                        <div class="table-responsive border-0">
                            <div class="mb-3 text-start">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control" required placeholder="Enter your name">
                            </div>
                            <div class="mb-3 text-start">
                                <label class="form-label small fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" required placeholder="your.email@example.com">
                            </div>
                            <div class="mb-3 text-start">
                                <label class="form-label small fw-bold">Subject</label>
                                <input type="text" name="subject" class="form-control" placeholder="What is this regarding?">
                            </div>
                            <div class="mb-4 text-start">
                                <label class="form-label small fw-bold">Message</label>
                                <textarea name="message" class="form-control" rows="4" required placeholder="Write your message here..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
