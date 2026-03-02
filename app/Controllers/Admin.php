<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in') && session()->get('user_role') === 'admin') {
            return redirect()->to('/admin/dashboard');
        }
        return view('admin/login', ['title' => 'Admin Login Portal']);
    }

    public function dashboard()
    {
        $db = \Config\Database::connect();
        $userModel = new \App\Models\UserModel();
        $jobModel = new \App\Models\JobModel();
        $employerModel = new \App\Models\EmployerModel();
        $applicationModel = new \App\Models\ApplicationModel();

        $data = [
            'title'             => 'Admin Dashboard',
            'user'              => session()->get(),
            'totalUsers'        => $userModel->countAllResults(),
            'totalJobs'         => $jobModel->countAllResults(),
            'pendingJobs'       => $jobModel->where('status', 'active')->where('updated_at <', date('Y-m-d H:i:s', strtotime('-1 minute')))->countAllResults(), // Just a placeholder logic for "pending"
            'totalEmployers'    => $employerModel->countAllResults(),
            'pendingEmployers'  => $employerModel->where('verified_status', 'pending')->countAllResults(),
            'totalApplications' => $applicationModel->countAllResults(),
            // Real Pending Jobs for Table
            'jobsForReview'     => $jobModel->select('jobs.*, employers.company_name')
                                          ->join('employers', 'employers.id = jobs.employer_id')
                                          ->orderBy('jobs.created_at', 'DESC')
                                          ->limit(5)
                                          ->findAll(),
            'verifications'     => $employerModel->where('verified_status', 'pending')->limit(5)->findAll()
        ];
        return view('admin/dashboard', $data);
    }

    public function manageEmployers()
    {
        $employerModel = new \App\Models\EmployerModel();
        $data = [
            'title'     => 'Manage Employers',
            'employers' => $employerModel->select('employers.*, users.email, users.phone')
                                       ->join('users', 'users.id = employers.user_id')
                                       ->findAll()
        ];
        return view('admin/employers', $data);
    }

    public function verifyEmployer($id)
    {
        $employerModel = new \App\Models\EmployerModel();
        if ($employerModel->update($id, ['verified_status' => 'verified'])) {
            return redirect()->back()->with('success', 'Employer verified successfully.');
        }
        return redirect()->back()->with('error', 'Failed to verify employer.');
    }

    public function deleteEmployer($id)
    {
        $employerModel = new \App\Models\EmployerModel();
        $employer = $employerModel->find($id);
        if ($employer) {
            $userModel = new \App\Models\UserModel();
            $userModel->delete($employer['user_id']); // This will cascade delete employer and jobs if DB set up correctly, or handle manually
            return redirect()->back()->with('success', 'Employer and associated data deleted.');
        }
        return redirect()->back()->with('error', 'Employer not found.');
    }

    public function manageJobs()
    {
        $jobModel = new \App\Models\JobModel();
        $data = [
            'title' => 'Manage Jobs',
            'jobs'  => $jobModel->select('jobs.*, employers.company_name')
                               ->join('employers', 'employers.id = jobs.employer_id')
                               ->findAll()
        ];
        return view('admin/jobs', $data);
    }

    public function updateJobStatus($id, $status)
    {
        $jobModel = new \App\Models\JobModel();
        if ($jobModel->update($id, ['status' => $status])) {
            return redirect()->back()->with('success', 'Job status updated to ' . $status);
        }
        return redirect()->back()->with('error', 'Failed to update job status.');
    }

    public function manageSeekers()
    {
        $userModel = new \App\Models\UserModel();
        $seekers = $userModel->where('role', 'seeker')->findAll();
        
        return view('admin/seekers', [
            'title' => 'Manage Job Seekers',
            'seekers' => $seekers
        ]);
    }

    public function pendingVerifications()
    {
        $employerModel = new \App\Models\EmployerModel();
        $verifications = $employerModel->where('verified_status', 'pending')
                                     ->select('employers.*, users.email')
                                     ->join('users', 'users.id = employers.user_id')
                                     ->findAll();
        
        return view('admin/verifications', [
            'title' => 'Pending Verifications',
            'verifications' => $verifications
        ]);
    }

    public function analytics()
    {
        return view('admin/analytics', ['title' => 'System Analytics']);
    }

    public function settings()
    {
        return view('admin/settings', ['title' => 'Site Settings']);
    }
}
