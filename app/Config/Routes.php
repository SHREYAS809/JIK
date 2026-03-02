<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Routes
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('contact', 'Home::contact');

// Job Routes
$routes->get('jobs', 'Jobs::index');
$routes->get('job-details/(:num)', 'Jobs::details/$1');

// Authentication Routes
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');

// Job Seeker Dashboard (Requires 'seeker' role)
$routes->group('seeker', ['filter' => 'auth:seeker'], function($routes) {
    $routes->get('dashboard', 'Seeker::dashboard');
    $routes->get('profile', 'Seeker::profile');
    $routes->post('update-profile', 'Seeker::updateProfile');
    $routes->post('apply/(:num)', 'Seeker::apply/$1');
    
    // New Sidebar Features
    $routes->get('applied-jobs', 'Seeker::appliedJobs');
    $routes->get('saved-jobs', 'Seeker::savedJobs');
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
$routes->group('employer', ['filter' => 'auth:employer'], function($routes) {
    $routes->get('dashboard', 'Employer::dashboard');
    $routes->get('post-job', 'Employer::createJob');
    $routes->post('save-job', 'Employer::saveJob');
    $routes->get('profile', 'Employer::profile');
    $routes->post('profile/save', 'Employer::saveProfile');
    $routes->get('manage-jobs', 'Employer::manageJobs');
    $routes->get('applicants', 'Employer::applicants');
    $routes->get('applicants/(:num)', 'Employer::jobApplicants/$1');
    $routes->get('interviews', 'Employer::interviews');
    $routes->get('analytics', 'Employer::analytics');
    $routes->get('billing', 'Employer::billing');
});

// Admin Dashboard (Requires 'admin' role - Hidden)
$routes->get('admin/login', 'Admin::login');
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('seekers', 'Admin::manageSeekers');
    $routes->get('employers', 'Admin::manageEmployers');
    $routes->get('employers/verify/(:num)', 'Admin::verifyEmployer/$1');
    $routes->get('employers/delete/(:num)', 'Admin::deleteEmployer/$1');
    $routes->get('jobs', 'Admin::manageJobs');
    $routes->get('jobs/status/(:num)/(:any)', 'Admin::updateJobStatus/$1/$2');
    $routes->get('verifications', 'Admin::pendingVerifications');
    $routes->get('analytics', 'Admin::analytics');
    $routes->get('settings', 'Admin::settings');
});

// Access Denied
$routes->get('access-denied', 'Home::accessDenied');
