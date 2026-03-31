<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Jobs in Kolar' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            /* Brand Colors: Professional Red & White */
            --primary-color: #d32f2f;
            /* Professional Red */
            --primary-hover: #b71c1c;
            /* Darker Red */
            --primary-light: #ffebee;
            /* Very light red */
            --secondary-color: #757575;
            /* Gray */
            --accent-pink: #ef5350;
            --accent-red: #f44336;

            /* Surface Colors */
            --bg-color: #ffffff;
            /* White bg */
            --surface-color: #fafafa;
            /* Light gray for sections */

            /* Text Colors */
            --text-main: #212121;
            --text-muted: #757575;

            /* Borders & Layout */
            --border-color: #eeeeee;
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 20px;
            --radius-pill: 9999px;

            /* Shadows for Depth */
            --shadow-xs: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-sm: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 12px -3px rgb(0 0 0 / 0.1);
            --shadow-hover: 0 8px 24px -5px rgb(0 0 0 / 0.12);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Glassmorphism Navbar - Updated for Red Theme */
        .navbar.glass-nav {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-color) !important;
            letter-spacing: -0.5px;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand .logo-icon {
            background: var(--primary-color);
            color: white;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            box-shadow: 0 4px 8px rgba(211, 47, 47, 0.2);
        }

        .nav-link {
            color: var(--text-main) !important;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            padding: 0.5rem 1rem !important;
            border-radius: var(--radius-sm);
            margin: 0 2px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-color) !important;
            background-color: var(--primary-light);
        }

        /* Buttons */
        .btn {
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: var(--radius-pill);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: 0.2px;
        }

        .btn-sm {
            padding: 0.4rem 1.2rem;
            font-size: 0.875rem;
        }

        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            box-shadow: 0 4px 12px rgba(211, 47, 47, 0.25);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(211, 47, 47, 0.35);
        }

        .btn-outline-primary {
            color: var(--text-main);
            border-color: var(--border-color);
            background: var(--surface-color);
        }

        .btn-outline-primary:hover {
            background-color: var(--bg-color);
            color: var(--primary-color);
            border-color: var(--border-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        /* Forms & Inputs */
        .form-control,
        .form-select {
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
            padding: 0.75rem 1rem;
            font-size: 1rem;
            color: var(--text-main);
            transition: all 0.2s ease;
            background-color: var(--surface-color);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px var(--primary-light);
            outline: none;
        }

        /* Generic Card Hover */
        .hover-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            background: var(--surface-color);
        }

        .hover-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary-light);
        }

        /* Global Badges / Tags */
        .badge-soft {
            padding: 0.4rem 0.8rem;
            border-radius: var(--radius-pill);
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-soft-primary {
            background-color: var(--primary-light);
            color: var(--primary-hover);
        }

        .badge-soft-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-soft-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-soft-info {
            background-color: #fff1f0;
            color: #cf1322;
        }

        /* Footer */
        .footer {
            background-color: var(--surface-color);
            padding: 5rem 0 3rem;
            border-top: 1px solid var(--border-color);
            margin-top: auto;
        }

        .footer-link {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s ease;
            font-weight: 500;
            display: block;
            margin-bottom: 0.75rem;
        }

        .footer-link:hover {
            color: var(--primary-color);
        }

        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-color);
            color: var(--text-main);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-btn:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-3px);
        }

        /* Select2 Premium Styling */
        .select2-container {
            width: 100% !important;
            display: block;
        }
        .select2-container--default .select2-selection--multiple {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 5px;
            background-color: var(--surface-color);
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: var(--primary-color);
            border: none;
            color: white;
            border-radius: 4px;
            padding: 2px 10px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: white;
            border: none;
            background: transparent;
            margin-right: 8px !important;
            padding-right: 8px !important;
            border-right: none !important;
            font-weight: bold;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__display {
            padding-left: 8px !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            background: transparent;
            color: #fff;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg glass-nav mb-4 sticky-top py-3">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <div class="logo-icon"><i class="bi bi-briefcase-fill"></i></div>
                Jobs in Kolar
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-4 me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= current_url() == base_url() ? 'active' : '' ?>"
                            href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>">About</a></li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'jobs') !== false ? 'active' : '' ?>"
                            href="<?= base_url('jobs') ?>">Jobs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'categories') !== false ? 'active' : '' ?>"
                            href="<?= base_url('categories') ?>">Job Categories</a>
                    </li>
                </ul>
                <ul class="navbar-nav align-items-center gap-2">
                    <?php if (session()->get('logged_in')): ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-primary px-4 py-2"
                                href="<?= base_url(session()->get('user_role') . '/dashboard') ?>">
                                <i class="bi bi-grid-fill me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-light text-danger bg-danger bg-opacity-10 py-2 border-0 fw-bold"
                                href="<?= base_url('logout') ?>">
                                <i class="bi bi-box-arrow-right"></i>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link fw-bold" href="<?= base_url('login') ?>">Sign in</a></li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-primary" href="<?= base_url('register') ?>">Create Account</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-content" style="flex: 1 0 auto; padding-bottom: 5rem;">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-octagon-fill fs-4 me-3 text-danger"></i>
                    <div><?= session()->getFlashdata('error') ?></div>
                </div>
                <button type="button" class="btn-close mt-1" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
                    <div><?= session()->getFlashdata('success') ?></div>
                </div>
                <button type="button" class="btn-close mt-1" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
                <div class="d-flex align-items-start">
                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-danger"></i>
                    <ul class="mb-0 ps-3 mt-1">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <button type="button" class="btn-close mt-1" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>

    <!-- Redesigned Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-5 mb-5">
                <div class="col-lg-4 col-md-6 pe-lg-5">
                    <a class="navbar-brand text-dark fs-4 mb-3 d-inline-flex" href="<?= base_url() ?>">
                        <div class="logo-icon me-2"><i class="bi bi-briefcase-fill"></i></div>
                        Jobs in Kolar
                    </a>
                    <p class="text-muted mb-4 pe-lg-4">Connecting top talent with the best opportunities across the
                        Kolar region. Find your dream job or hire the perfect candidate today.</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="social-btn"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <h5 class="fw-bold mb-4">Candidates</h5>
                    <a href="<?= session()->get('logged_in') && session()->get('role') === 'seeker' ? base_url('jobs') : base_url('login') ?>"
                        class="footer-link">Browse Jobs</a>
                    <a href="#" class="footer-link">Resume Builder</a>
                    <a href="#" class="footer-link">Career Advice</a>
                    <a href="#" class="footer-link">Job Alerts</a>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <h5 class="fw-bold mb-4">Employers</h5>
                    <a href="<?= base_url('register?type=employer') ?>" class="footer-link">Post a Job</a>
                    <a href="#" class="footer-link">Browse Resumes</a>
                    <a href="#" class="footer-link">Pricing Plans</a>
                    <a href="#" class="footer-link">Platform FAQ</a>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="fw-bold mb-4">Subscribe to Newsletter</h5>
                    <p class="text-muted mb-3">Get the latest local job updates directly to your inbox.</p>
                    <div class="d-flex gap-2">
                        <input type="email" class="form-control hover-card shadow-none"
                            placeholder="Your email address">
                        <button class="btn btn-primary px-4 shadow-none">Subscribe</button>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-4 border-top">
                <p class="text-muted small mb-3 mb-md-0">&copy; <?= date('Y') ?> Jobs in Kolar. All rights reserved.</p>
                <div class="d-flex gap-4">
                    <a href="#" class="text-muted small text-decoration-none hover-text-primary">Privacy Policy</a>
                    <a href="#" class="text-muted small text-decoration-none hover-text-primary">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery (Needed for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <?= $this->renderSection('extra_scripts') ?>
</body>

</html>