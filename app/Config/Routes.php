<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Routes
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('terms', function () {
    return view('terms', ['title' => 'Terms of Service — Jobs in Kolar']);
});
$routes->get('jobs', 'Jobs::index');
$routes->get('categories', 'Jobs::categories');
$routes->get('job-details/(:num)', 'Jobs::details/$1');

// Generic Profile Redirect
$routes->get('profile', function () {
    $role = session()->get('user_role');
    if ($role === 'seeker') {
        return redirect()->to('/seeker/profile');
    } elseif ($role === 'employer') {
        return redirect()->to('/employer/profile');
    }
    return redirect()->to('/login');
});

// Authentication Routes
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('forgot-password', 'Auth::sendResetLink');
$routes->get('reset-password', 'Auth::resetPassword');
$routes->post('reset-password', 'Auth::updatePassword');

// Job Seeker Dashboard (Requires 'seeker' role)
$routes->group('seeker', ['filter' => 'auth:seeker'], function ($routes) {
    $routes->get('dashboard', 'Seeker::dashboard');
    $routes->get('profile', 'Seeker::profile');
    $routes->post('update-profile', 'Seeker::updateProfile');
    $routes->post('apply/(:num)', 'Seeker::apply/$1');

    // New Sidebar Features
    $routes->get('applied-jobs', 'Seeker::appliedJobs');
    $routes->get('saved-jobs', 'Seeker::savedJobs');
    $routes->get('save-job/(:num)', 'Seeker::saveJob/$1');
    $routes->get('unsave-job/(:num)', 'Seeker::unsaveJob/$1');
    $routes->get('skill-assessment', 'Seeker::skillAssessment');
    $routes->get('skill-test/(:any)', 'Seeker::skillTest/$1');
    $routes->post('skill-test/submit', 'Seeker::submitSkillTest');
    $routes->get('resume-builder', 'Seeker::resumeBuilder');
    $routes->post('resume-builder/save', 'Seeker::saveResume');
    $routes->post('resume-builder/import-profile', 'Seeker::importFromProfile');
    $routes->post('resume-builder/import-file', 'Seeker::importFromFile');
    $routes->get('resume-builder/preview', 'Seeker::previewResume');
    $routes->get('job-alerts', 'Seeker::jobAlerts');
    $routes->get('career-resources', 'Seeker::careerResources');
});

// Employer Dashboard (Requires 'employer' role - Hidden)
$routes->group('employer', ['filter' => 'auth:employer'], function ($routes) {
    $routes->get('dashboard', 'Employer::dashboard');
    $routes->get('post-job', 'Employer::createJob');
    $routes->post('save-job', 'Employer::saveJob');
    $routes->get('candidate-search', 'Employer::candidateSearch');
    $routes->get('candidate-view/(:num)', 'Employer::candidateView/$1');
    $routes->get('profile', 'Employer::profile');
    $routes->post('profile/save', 'Employer::saveProfile');
    $routes->get('manage-jobs', 'Employer::manageJobs');
    $routes->get('applicants', 'Employer::applicants');
    $routes->get('applicants/(:num)', 'Employer::jobApplicants/$1');
    $routes->get('interviews', 'Employer::interviews');
    $routes->get('analytics', 'Employer::analytics');

    // Billing Routes
    $routes->get('billing', 'Billing::pricing');
    $routes->get('checkout/(:num)', 'Billing::checkout/$1');
    $routes->post('billing/verify', 'Billing::verify');
});

// Admin Dashboard (Requires 'admin' role - Hidden)
$routes->get('admin/login', 'Admin::login');
$routes->get('admin', function () {
    return redirect()->to('/admin/login');
});
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('seekers', 'Admin::manageSeekers');
    $routes->get('seekers/edit/(:num)', 'Admin::editSeeker/$1');
    $routes->post('seekers/update/(:num)', 'Admin::updateSeeker/$1');
    $routes->get('seekers/delete/(:num)', 'Admin::deleteSeeker/$1');

    $routes->get('employers', 'Admin::manageEmployers');
    $routes->get('employers/verify/(:num)', 'Admin::verifyEmployer/$1');
    $routes->get('employers/delete/(:num)', 'Admin::deleteEmployer/$1');

    $routes->get('categories', 'Admin::manageCategories');
    $routes->post('categories/save', 'Admin::saveCategory');
    $routes->get('categories/delete/(:num)', 'Admin::deleteCategory/$1');

    $routes->get('locations', 'Admin::manageLocations');
    $routes->post('locations/taluk/save', 'Admin::saveTaluk');
    $routes->post('locations/area/save', 'Admin::saveArea');

    $routes->get('jobs', 'Admin::manageJobs');
    $routes->get('jobs/status/(:num)/(:any)', 'Admin::updateJobStatus/$1/$2');
    $routes->get('jobs/edit/(:num)', 'Admin::editJob/$1');
    $routes->post('jobs/update/(:num)', 'Admin::updateJob/$1');
    $routes->get('verifications', 'Admin::pendingVerifications');
    $routes->get('analytics', 'Admin::analytics');
    $routes->get('reports', 'Admin::reports');
    $routes->get('settings', 'Admin::manageSettings');
    $routes->post('settings/save', 'Admin::saveSettings');
});

// --- Location API ---
$routes->get('api/areas/(:num)', 'Locations::getAreasByTaluk/$1');
$routes->get('api/pincode/(:num)', 'Locations::getPincodeByArea/$1');

// Access Denied
$routes->get('access-denied', 'Home::accessDenied');
