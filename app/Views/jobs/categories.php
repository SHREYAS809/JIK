<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .category-card {
        transition: all 0.3s ease;
        overflow: hidden;
        border-radius: 16px;
        display: block;
        height: 100%;
        background: #fff;
    }

    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
    }

    .category-image-wrapper {
        height: 200px;
        overflow: hidden;
        position: relative;
    }

    .category-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .category-card:hover .category-image-wrapper img {
        transform: scale(1.1);
    }

    .category-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        backdrop-filter: blur(5px);
        z-index: 2;
        color: #fff;
    }
</style>

<div class="py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-2">Explore Job Categories</h2>
        <p class="text-muted fs-5 mb-0">Find the right path for your next career move in Kolar</p>
    </div>

    <div class="row g-4">
        <!-- Manufacturing -->
        <div class="col-md-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=1') ?>"
                class="card category-card text-decoration-none border-0 shadow-sm">
                <div class="category-image-wrapper">
                    <img src="<?= base_url('assets/images/categories/manufacturing.png?v=' . time()) ?>"
                        alt="Manufacturing Industries" onerror="this.src='https://placehold.co/600x400?text=Manufacturing'">
                    <span class="category-badge bg-primary bg-opacity-75">Industrial</span>
                </div>
                <div class="p-4 text-center">
                    <h5 class="fw-bold mb-1">Manufacturing</h5>
                    <p class="text-muted small mb-0">Industrial and production roles</p>
                </div>
            </a>
        </div>

        <!-- Technology -->
        <div class="col-md-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=it') ?>"
                class="card category-card text-decoration-none border-0 shadow-sm">
                <div class="category-image-wrapper">
                    <img src="<?= base_url('assets/images/categories/it.png?v=' . time()) ?>" alt="IT Jobs"
                        onerror="this.src='https://placehold.co/600x400?text=Technology'">
                    <span class="category-badge bg-success bg-opacity-75">Tech & IT</span>
                </div>
                <div class="p-4 text-center">
                    <h5 class="fw-bold mb-1">Technology</h5>
                    <p class="text-muted small mb-0">Software, IT, and tech services</p>
                </div>
            </a>
        </div>

        <!-- Healthcare -->
        <div class="col-md-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=healthcare') ?>"
                class="card category-card text-decoration-none border-0 shadow-sm">
                <div class="category-image-wrapper">
                    <img src="<?= base_url('assets/images/categories/healthcare.png?v=' . time()) ?>" alt="Healthcare Jobs"
                        onerror="this.src='https://placehold.co/600x400?text=Healthcare'">
                    <span class="category-badge bg-danger bg-opacity-75">Medical</span>
                </div>
                <div class="p-4 text-center">
                    <h5 class="fw-bold mb-1">Healthcare</h5>
                    <p class="text-muted small mb-0">Medical, nursing, and pharmacy roles</p>
                </div>
            </a>
        </div>

        <!-- Education -->
        <div class="col-md-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=education') ?>"
                class="card category-card text-decoration-none border-0 shadow-sm">
                <div class="category-image-wrapper">
                    <img src="<?= base_url('assets/images/categories/education.png?v=' . time()) ?>" alt="Education Jobs"
                        onerror="this.src='https://placehold.co/600x400?text=Education'">
                    <span class="category-badge bg-warning text-dark bg-opacity-75">Academic</span>
                </div>
                <div class="p-4 text-center">
                    <h5 class="fw-bold mb-1">Education</h5>
                    <p class="text-muted small mb-0">Teaching and academic positions</p>
                </div>
            </a>
        </div>

        <!-- Women Friendly -->
        <div class="col-md-6 col-lg-3">
            <a href="<?= base_url('jobs?filter=women') ?>"
                class="card category-card text-decoration-none border-0 shadow-sm">
                <div class="category-image-wrapper">
                    <img src="<?= base_url('assets/images/categories/women.png?v=' . time()) ?>" alt="Women Friendly Jobs"
                        onerror="this.src='https://placehold.co/600x400?text=Women+Friendly'">
                    <span class="category-badge bg-opacity-75" style="background-color: #be185d;">Inclusive</span>
                </div>
                <div class="p-4 text-center">
                    <h5 class="fw-bold mb-1">Women Friendly</h5>
                    <p class="text-muted small mb-0">Inclusive workplace opportunities</p>
                </div>
            </a>
        </div>

        <!-- Retail -->
        <div class="col-md-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=retail') ?>"
                class="card category-card text-decoration-none border-0 shadow-sm">
                <div class="category-image-wrapper">
                    <img src="<?= base_url('assets/images/categories/retail.png?v=' . time()) ?>" alt="Retail Jobs"
                        onerror="this.src='https://placehold.co/600x400?text=Retail'">
                    <span class="category-badge bg-secondary bg-opacity-75">Sales</span>
                </div>
                <div class="p-4 text-center">
                    <h5 class="fw-bold mb-1">Retail</h5>
                    <p class="text-muted small mb-0">Sales and customer service roles</p>
                </div>
            </a>
        </div>

        <!-- Finance -->
        <div class="col-md-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=finance') ?>"
                class="card category-card text-decoration-none border-0 shadow-sm">
                <div class="category-image-wrapper">
                    <img src="<?= base_url('assets/images/categories/finance.png?v=' . time()) ?>" alt="Finance Jobs"
                        onerror="this.src='https://placehold.co/600x400?text=Finance'">
                    <span class="category-badge bg-info bg-opacity-75">Banking</span>
                </div>
                <div class="p-4 text-center">
                    <h5 class="fw-bold mb-1">Finance</h5>
                    <p class="text-muted small mb-0">Accounting and banking roles</p>
                </div>
            </a>
        </div>

        <!-- Hospitality -->
        <div class="col-md-6 col-lg-3">
            <a href="<?= base_url('jobs?cat[]=hospitality') ?>"
                class="card category-card text-decoration-none border-0 shadow-sm">
                <div class="category-image-wrapper">
                    <img src="<?= base_url('assets/images/categories/hospitality.png?v=' . time()) ?>" alt="Hospitality Jobs"
                        onerror="this.src='https://placehold.co/600x400?text=Hospitality'">
                    <span class="category-badge bg-dark bg-opacity-75">Hotels</span>
                </div>
                <div class="p-4 text-center">
                    <h5 class="fw-bold mb-1">Hospitality</h5>
                    <p class="text-muted small mb-0">Hotel and restaurant opportunities</p>
                </div>
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>