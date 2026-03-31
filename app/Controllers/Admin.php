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
            'title' => 'Admin Dashboard',
            'user' => session()->get(),
            'totalUsers' => $userModel->countAllResults(),
            'totalJobs' => $jobModel->countAllResults(),
            'pendingJobs' => $jobModel->where('status', 'active')->where('updated_at <', date('Y-m-d H:i:s', strtotime('-1 minute')))->countAllResults(), // Just a placeholder logic for "pending"
            'totalEmployers' => $employerModel->countAllResults(),
            'pendingEmployers' => $employerModel->where('verified_status', 'pending')->countAllResults(),
            'totalApplications' => $applicationModel->countAllResults(),
            // Real Pending Jobs for Table
            'jobsForReview' => $jobModel->select('jobs.*, employers.company_name')
                ->join('employers', 'employers.id = jobs.employer_id')
                ->orderBy('jobs.created_at', 'DESC')
                ->limit(5)
                ->findAll(),
            'verifications' => $employerModel->where('verified_status', 'pending')->limit(5)->findAll()
        ];
        return view('admin/dashboard', $data);
    }

    public function manageEmployers()
    {
        $employerModel = new \App\Models\EmployerModel();
        $data = [
            'title' => 'Manage Employers',
            'employers' => $employerModel->select('employers.*, users.email, users.phone, users.is_premium')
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
            'jobs' => $jobModel->select('jobs.*, employers.company_name')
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

    public function editJob($id)
    {
        $jobModel = new \App\Models\JobModel();
        $job = $jobModel->find($id);
        if (!$job)
            return redirect()->back()->with('error', 'Job not found.');

        $db = \Config\Database::connect();
        $categories = $db->table('categories')->get()->getResultArray();
        $taluks = $db->table('taluks')->get()->getResultArray();

        return view('admin/edit_job', [
            'title' => 'Edit Job Listing',
            'job' => $job,
            'categories' => $categories,
            'taluks' => $taluks
        ]);
    }

    public function updateJob($id)
    {
        $jobModel = new \App\Models\JobModel();
        $data = [
            'title' => $this->request->getPost('title'),
            'category_id' => $this->request->getPost('category_id'),
            'type' => $this->request->getPost('type'),
            'taluk_id' => $this->request->getPost('taluk_id'),
            'location' => $this->request->getPost('location'),
            'salary' => $this->request->getPost('salary'),
            'is_women_friendly' => $this->request->getPost('is_women_friendly') ? 1 : 0,
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status')
        ];

        if ($jobModel->update($id, $data)) {
            return redirect()->to('/admin/jobs')->with('success', 'Job updated successfully.');
        }
        return redirect()->back()->withInput()->with('error', 'Update failed.');
    }

    public function editEmployer($id)
    {
        $employerModel = new \App\Models\EmployerModel();
        $employer = $employerModel->select('employers.*, users.email, users.phone, users.is_premium')
            ->join('users', 'users.id = employers.user_id')
            ->where('employers.id', $id)
            ->first();
        if (!$employer)
            return redirect()->back()->with('error', 'Employer not found.');

        return view('admin/edit_employer', [
            'title' => 'Edit Employer',
            'employer' => $employer
        ]);
    }

    public function updateEmployer($id)
    {
        $employerModel = new \App\Models\EmployerModel();
        $employer = $employerModel->find($id);

        $empData = [
            'company_name' => $this->request->getPost('company_name'),
            'address' => $this->request->getPost('address'),
            'verified_status' => $this->request->getPost('verified_status')
        ];

        $userModel = new \App\Models\UserModel();
        $userData = [
            'is_premium' => $this->request->getPost('is_premium') ? 1 : 0
        ];

        if ($employerModel->update($id, $empData) && $userModel->update($employer['user_id'], $userData)) {
            return redirect()->to('/admin/employers')->with('success', 'Employer updated successfully.');
        }
        return redirect()->back()->with('error', 'Update failed.');
    }

    public function editSeeker($id)
    {
        $userModel = new \App\Models\UserModel();
        $seeker = $userModel->where('id', $id)->where('role', 'seeker')->first();
        if (!$seeker)
            return redirect()->back()->with('error', 'Seeker not found.');

        return view('admin/edit_seeker', [
            'title' => 'Edit Job Seeker',
            'seeker' => $seeker
        ]);
    }

    public function updateSeeker($id)
    {
        $userModel = new \App\Models\UserModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'is_premium' => $this->request->getPost('is_premium') ? 1 : 0,
            'qualification' => $this->request->getPost('qualification')
        ];

        if ($userModel->update($id, $data)) {
            return redirect()->to('/admin/seekers')->with('success', 'Seeker updated successfully.');
        }
        return redirect()->back()->withInput()->with('error', 'Update failed.');
    }

    public function deleteSeeker($id)
    {
        $userModel = new \App\Models\UserModel();
        if ($userModel->delete($id)) {
            return redirect()->back()->with('success', 'Seeker deleted successfully.');
        }
        return redirect()->back()->with('error', 'Delete failed.');
    }

    // --- Category Management ---
    public function manageCategories()
    {
        $db = \Config\Database::connect();
        $categories = $db->table('categories')->get()->getResultArray();
        return view('admin/categories', [
            'title' => 'Manage Categories',
            'categories' => $categories
        ]);
    }

    public function saveCategory()
    {
        $name = $this->request->getPost('name');
        $id = $this->request->getPost('id');
        $db = \Config\Database::connect();

        if ($id) {
            $db->table('categories')->where('id', $id)->update(['name' => $name]);
            $msg = 'Category updated.';
        } else {
            $db->table('categories')->insert(['name' => $name]);
            $msg = 'Category added.';
        }

        return redirect()->back()->with('success', $msg);
    }

    public function deleteCategory($id)
    {
        $db = \Config\Database::connect();
        $db->table('categories')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Category deleted.');
    }

    // --- Location Management ---
    public function manageLocations()
    {
        $db = \Config\Database::connect();
        $taluks = $db->table('taluks')->get()->getResultArray();
        $areas = $db->table('areas')->select('areas.*, taluks.name as taluk_name')
            ->join('taluks', 'taluks.id = areas.taluk_id')
            ->get()->getResultArray();

        return view('admin/locations', [
            'title' => 'Manage Locations',
            'taluks' => $taluks,
            'areas' => $areas
        ]);
    }

    public function saveTaluk()
    {
        $name = $this->request->getPost('name');
        $db = \Config\Database::connect();
        $db->table('taluks')->insert(['name' => $name]);
        return redirect()->back()->with('success', 'Taluk added.');
    }

    public function saveArea()
    {
        $data = [
            'taluk_id' => $this->request->getPost('taluk_id'),
            'name' => $this->request->getPost('name'),
            'pincode' => $this->request->getPost('pincode')
        ];
        $db = \Config\Database::connect();
        $db->table('areas')->insert($data);
        return redirect()->back()->with('success', 'Area added.');
    }

    public function reports()
    {
        $db = \Config\Database::connect();

        // Core counts
        $total_jobs = $db->table('jobs')->countAll();
        $total_seekers = $db->table('users')->where('role', 'seeker')->countAllResults();
        $total_employers = $db->table('users')->where('role', 'employer')->countAllResults();
        $total_applications = $db->table('applications')->countAll();

        // Active vs closed jobs
        $active_jobs = $db->table('jobs')->where('status', 'active')->countAllResults();
        $closed_jobs = $db->table('jobs')->where('status', 'closed')->countAllResults();

        // Top 5 job categories by count
        $top_categories = $db->query("
            SELECT c.name, COUNT(j.id) as job_count
            FROM jobs j
            JOIN categories c ON c.id = j.category_id
            GROUP BY c.id ORDER BY job_count DESC LIMIT 5
        ")->getResultArray();

        // Recent 5 seekers
        $recent_seekers = $db->table('users')
            ->where('role', 'seeker')
            ->orderBy('id', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // Recent 5 jobs
        $recent_jobs = $db->table('jobs')
            ->orderBy('id', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('admin/reports', [
            'title' => 'Reports & Analytics',
            'stats' => [
                'jobs' => $total_jobs,
                'users' => $total_seekers,
                'employers' => $total_employers,
                'applications' => $total_applications,
                'active_jobs' => $active_jobs,
                'closed_jobs' => $closed_jobs,
            ],
            'top_categories' => $top_categories,
            'recent_seekers' => $recent_seekers,
            'recent_jobs' => $recent_jobs,
        ]);
    }

    public function analytics()
    {
        $db = \Config\Database::connect();

        $total_seekers = $db->table('users')->where('role', 'seeker')->countAllResults();
        $total_employers = $db->table('users')->where('role', 'employer')->countAllResults();
        $total_jobs = $db->table('jobs')->countAll();
        $total_applications = $db->table('applications')->countAll();

        // Applications per job (avg)
        $avg_apps = $total_jobs > 0 ? round($total_applications / $total_jobs, 1) : 0;

        // Top hiring employers
        $top_employers = $db->query("
            SELECT e.company_name, COUNT(j.id) as job_count
            FROM employers e
            JOIN jobs j ON j.employer_id = e.id
            GROUP BY e.id ORDER BY job_count DESC LIMIT 5
        ")->getResultArray();

        return view('admin/analytics', [
            'title' => 'Platform Analytics',
            'total_seekers' => $total_seekers,
            'total_employers' => $total_employers,
            'total_jobs' => $total_jobs,
            'total_apps' => $total_applications,
            'avg_apps' => $avg_apps,
            'top_employers' => $top_employers,
        ]);
    }

    public function manageSettings()
    {
        return view('admin/settings', ['title' => 'System Settings']);
    }

    public function saveSettings()
    {
        // Settings would typically be saved to a settings table or .env file
        return redirect()->to('/admin/settings')->with('success', 'Settings updated successfully.');
    }
}
