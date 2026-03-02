<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4 no-print">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?= base_url('seeker/resume-builder') ?>" class="text-decoration-none fw-bold">
            <i class="bi bi-arrow-left me-1"></i> Back to Builder
        </a>
        <button onclick="window.print()" class="btn btn-success fw-bold px-4 shadow-sm">
            <i class="bi bi-printer me-2"></i> Print or Save as PDF
        </button>
    </div>
</div>

<!-- Resume Preview Area -->
<div class="resume-preview mx-auto shadow-lg bg-white p-5 mb-5" id="resumeContent">
    <div class="row">
        <!-- Header -->
        <div class="col-12 text-center border-bottom pb-4 mb-4">
            <h1 class="fw-bold text-uppercase mb-1" style="letter-spacing: 2px;"><?= esc($user['name']) ?></h1>
            <div class="text-muted small">
                <i class="bi bi-geo-alt me-1"></i> Kolar, Karnataka • 
                <i class="bi bi-envelope me-1"></i> <?= esc($user['email']) ?> • 
                <i class="bi bi-telephone me-1"></i> <?= esc($user['phone'] ?? 'N/A') ?>
            </div>
        </div>

        <!-- Summary -->
        <?php if (!empty($user['bio'])): ?>
        <div class="col-12 mb-4">
            <h5 class="fw-bold border-bottom border-2 border-primary pb-1 d-inline-block text-primary">PROFESSIONAL SUMMARY</h5>
            <p class="mt-2" style="font-size: 0.95rem; line-height: 1.6; text-align: justify;"><?= nl2br(esc($user['bio'])) ?></p>
        </div>
        <?php endif; ?>

        <!-- Experience -->
        <?php if (!empty($user['experience'])): ?>
        <div class="col-12 mb-4">
            <h5 class="fw-bold border-bottom border-2 border-primary pb-1 d-inline-block text-primary">WORK EXPERIENCE</h5>
            <div class="mt-2" style="font-size: 0.95rem; line-height: 1.6;"><?= nl2br(esc($user['experience'])) ?></div>
        </div>
        <?php endif; ?>

        <!-- Education -->
        <?php if (!empty($user['education'])): ?>
        <div class="col-12 mb-4">
            <h5 class="fw-bold border-bottom border-2 border-primary pb-1 d-inline-block text-primary">EDUCATION</h5>
            <div class="mt-2" style="font-size: 0.95rem; line-height: 1.6;"><?= nl2br(esc($user['education'])) ?></div>
        </div>
        <?php endif; ?>

        <!-- Skills -->
        <?php if (!empty($user['skills'])): ?>
        <div class="col-12">
            <h5 class="fw-bold border-bottom border-2 border-primary pb-1 d-inline-block text-primary">KEY SKILLS</h5>
            <div class="mt-2">
                <?php 
                    $skills = explode(',', $user['skills']);
                    foreach ($skills as $skill): 
                ?>
                    <span class="badge border border-primary border-opacity-25 text-primary me-2 mb-2 p-2 px-3 fw-medium bg-light"><?= trim(esc($skill)) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .resume-preview {
        max-width: 800px;
        min-height: 1000px;
        font-family: 'Inter', sans-serif;
        color: #1a202c;
    }

    @media print {
        body { background-color: #fff !important; }
        .no-print, nav, footer { display: none !important; }
        .container { min-height: auto !important; margin: 0 !important; max-width: 100% !important; padding: 0 !important; }
        .resume-preview { 
            box-shadow: none !important; 
            margin: 0 !important; 
            padding: 0 !important; 
            max-width: 100% !important; 
        }
        .resume-preview .badge {
            background-color: #fff !important;
            color: #000 !important;
            border: 1px solid #ddd !important;
        }
    }
</style>
<?= $this->endSection() ?>
