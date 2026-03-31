<?php

namespace App\Controllers;

use App\Models\JobModel;
use CodeIgniter\Controller;

class Jobs extends BaseController
{
    public function index()
    {
        $jobModel = new JobModel();
        $db = \Config\Database::connect();

        $selected_cats = $this->request->getGet('cat');
        $selected_types = $this->request->getGet('type');
        $salary_range = $this->request->getGet('salary');
        $selected_taluk = $this->request->getGet('taluk');
        $search = $this->request->getGet('search');
        $is_women_friendly = $this->request->getGet('is_women_friendly');

        try {
            $query = $jobModel->select('jobs.*, employers.company_name as company, categories.name as category_name')
                ->join('employers', 'employers.id = jobs.employer_id')
                ->join('categories', 'categories.id = jobs.category_id', 'left')
                ->where('jobs.status', 'active');

            if (!empty($selected_cats)) {
                $query->whereIn('jobs.category_id', $selected_cats);
            }

            if (!empty($selected_types)) {
                $query->whereIn('jobs.type', $selected_types);
            }

            if ($is_women_friendly == '1') {
                $query->where('jobs.is_women_friendly', 1);
            }

            if (!empty($selected_taluk)) {
                $query->where('jobs.taluk_id', $selected_taluk);
            }

            if (!empty($salary_range)) {
                // Approximate filter (this should be refined based on actual schema)
                if ($salary_range == '0-10000')
                    $query->where('jobs.salary_min <=', 10000);
                elseif ($salary_range == '10000-20000')
                    $query->where('jobs.salary_max >=', 10000)->where('jobs.salary_min <=', 20000);
                elseif ($salary_range == '20000-35000')
                    $query->where('jobs.salary_max >=', 20000)->where('jobs.salary_min <=', 35000);
                elseif ($salary_range == '35000+')
                    $query->where('jobs.salary_min >=', 35000);
            }

            if (!empty($search)) {
                $query->groupStart()
                    ->like('jobs.title', $search)
                    ->orLike('categories.name', $search)
                    ->orLike('employers.company_name', $search)
                    ->groupEnd();
            }

            $jobs = $query->orderBy('jobs.created_at', 'DESC')->findAll();
        } catch (\Exception $e) {
            $jobs = [];
        }

        $savedJobs = [];
        if (session()->get('user_id') && session()->get('user_role') === 'seeker') {
            try {
                $saved = $db->table('saved_jobs')->where('user_id', session()->get('user_id'))->get()->getResultArray();
                $savedJobs = array_column($saved, 'job_id');
            } catch (\Exception $e) {
            }
        }

        $data = [
            'title' => 'Job Listings',
            'jobs' => $jobs,
            'savedJobs' => $savedJobs,
            'selected_cats' => $selected_cats,
            'selected_types' => $selected_types,
            'salary_range' => $salary_range,
            'selected_taluk' => $selected_taluk,
            'search' => $search,
            'is_women_friendly' => $is_women_friendly
        ];

        return view('jobs/index', $data);
    }

    public function details($id)
    {
        $jobModel = new JobModel();

        try {
            $job = $jobModel->select('jobs.*, employers.company_name as company, employers.address as company_address')
                ->join('employers', 'employers.id = jobs.employer_id')
                ->find($id);
        } catch (\Exception $e) {
            $job = null; // Fallback
        }

        // Fallback for Reference
        if (!$job) {
            $sampleJobs = [
                1 => [
                    'id' => 1,
                    'title' => 'Senior Web Developer',
                    'company' => 'Tech Vision Kolar',
                    'company_address' => 'MG Road, Kolar',
                    'location' => 'Kolar Center',
                    'category' => 'it',
                    'type' => 'full-time',
                    'salary' => '₹40,000 - ₹60,000',
                    'description' => 'Looking for an experienced web developer proficient in PHP and CodeIgniter.',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
                ],
                2 => [
                    'id' => 2,
                    'title' => 'Staff Nurse',
                    'company' => 'City General Hospital',
                    'company_address' => 'Robertsonpet, KGF',
                    'location' => 'East Kolar',
                    'category' => 'healthcare',
                    'type' => 'full-time',
                    'salary' => '₹25,000 - ₹35,000',
                    'description' => 'Urgent requirement for staff nurses with 2+ years of experience.',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
                ],
                3 => [
                    'id' => 3,
                    'title' => 'Primary School Teacher',
                    'company' => 'Kolar Public School',
                    'company_address' => 'Bangarapet',
                    'location' => 'Bangarapet',
                    'category' => 'education',
                    'type' => 'part-time',
                    'salary' => '₹15,000 - ₹20,000',
                    'description' => 'Teacher required for English and Mathematics for primary section.',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
                ],
                4 => [
                    'id' => 4,
                    'title' => 'Accounts Executive',
                    'company' => 'Global Finance Corp',
                    'company_address' => 'Malur Industrial Area',
                    'location' => 'Malur',
                    'category' => 'finance',
                    'type' => 'full-time',
                    'salary' => '₹18,000 - ₹25,000',
                    'description' => 'Handle daily accounting tasks, GST filings, and payroll.',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-4 days'))
                ],
                5 => [
                    'id' => 5,
                    'title' => 'Production Supervisor',
                    'company' => 'Kolar Industrial Unit',
                    'company_address' => 'Vemgal Industrial Area, Kolar',
                    'location' => 'Vemgal',
                    'category' => 'manufacturing',
                    'type' => 'full-time',
                    'salary' => '₹25,000 - ₹35,000',
                    'description' => 'Supervising production lines and ensuring quality standards in a manufacturing environment.',
                    'created_at' => date('Y-m-d H:i:s', strtotime('-5 days'))
                ]
            ];
            $job = $sampleJobs[$id] ?? $sampleJobs[1]; // Use ID or default to 1st
        }

        // Add some dummy requirements as they aren't in the schema yet for simplicity
        if (!isset($job['requirements'])) {
            $job['requirements'] = "1. Relevant educational qualification.\n2. Good communication skills.\n3. Ability to work in Kolar region.";
        }

        $hasApplied = false;
        $hasSaved = false;
        try {
            if (session()->get('user_id') && session()->get('user_role') === 'seeker') {
                $applicationModel = new \App\Models\ApplicationModel();
                $hasApplied = $applicationModel->where(['job_id' => $id, 'user_id' => session()->get('user_id')])->first() !== null;

                $db = \Config\Database::connect();
                $hasSaved = $db->table('saved_jobs')->where(['job_id' => $id, 'user_id' => session()->get('user_id')])->get()->getRow() !== null;
            }
        } catch (\Exception $e) {
            // If DB fails, just leave hasApplied and hasSaved as false
        }

        $data = [
            'title' => 'Job Details',
            'job' => $job,
            'hasApplied' => $hasApplied,
            'hasSaved' => $hasSaved
        ];

        return view('jobs/details', $data);
    }

    public function categories()
    {
        $data = [
            'title' => 'Job Categories',
        ];

        return view('jobs/categories', $data);
    }

    public function seed()
    {
        $db = \Config\Database::connect();
        $userModel = new \App\Models\UserModel();
        $employerModel = new \App\Models\EmployerModel();
        $jobModel = new \App\Models\JobModel();

        // Check if we already have jobs
        try {
            if ($jobModel->countAllResults() > 0) {
                return "Database already seeded with " . $jobModel->countAllResults() . " jobs.";
            }
        } catch (\Exception $e) {
            return "Database connection failed. Please ensure MySQL is running.";
        }

        // 1. Create a sample employer user if needed
        $employerUser = $userModel->where('email', 'employer@sample.com')->first();
        if (!$employerUser) {
            $userModel->insert([
                'name' => 'Sample Employer',
                'email' => 'employer@sample.com',
                'password' => 'password123',
                'phone' => '9876543210',
                'role' => 'employer'
            ]);
            $employerUserId = $userModel->getInsertID();
        } else {
            $employerUserId = $employerUser['id'];
        }

        // 2. Create sample employers
        $companies = [
            ['name' => 'Tech Vision Kolar', 'address' => 'MG Road, Kolar'],
            ['name' => 'City General Hospital', 'address' => 'Robertsonpet, KGF'],
            ['name' => 'Kolar Public School', 'address' => 'Bangarapet'],
            ['name' => 'Global Finance Corp', 'address' => 'Malur Industrial Area']
        ];

        $employerIds = [];
        foreach ($companies as $comp) {
            $emp = $employerModel->where('company_name', $comp['name'])->first();
            if (!$emp) {
                $employerModel->insert([
                    'user_id' => $employerUserId,
                    'company_name' => $comp['name'],
                    'address' => $comp['address'],
                    'verified_status' => 'verified'
                ]);
                $employerIds[] = $employerModel->getInsertID();
            } else {
                $employerIds[] = $emp['id'];
            }
        }

        // 3. Create sample jobs
        $sampleJobs = [
            [
                'title' => 'Senior Web Developer',
                'category' => 'it',
                'type' => 'full-time',
                'salary' => '₹40,000 - ₹60,000',
                'location' => 'Kolar Center',
                'description' => 'Looking for an experienced web developer proficient in PHP and CodeIgniter.'
            ],
            [
                'title' => 'Staff Nurse',
                'category' => 'healthcare',
                'type' => 'full-time',
                'salary' => '₹25,000 - ₹35,000',
                'location' => 'East Kolar',
                'description' => 'Urgent requirement for staff nurses with 2+ years of experience.'
            ],
            [
                'title' => 'Primary School Teacher',
                'category' => 'education',
                'type' => 'part-time',
                'salary' => '₹15,000 - ₹20,000',
                'location' => 'Bangarapet',
                'description' => 'Teacher required for English and Mathematics for primary section.'
            ],
            [
                'title' => 'Accounts Executive',
                'category' => 'finance',
                'type' => 'full-time',
                'salary' => '₹18,000 - ₹25,000',
                'location' => 'Malur',
                'description' => 'Handle daily accounting tasks, GST filings, and payroll.'
            ],
            [
                'title' => 'Production Supervisor',
                'category_id' => 1,
                'type' => 'full-time',
                'salary' => '₹25,000 - ₹35,000',
                'location' => 'Vemgal',
                'description' => 'Supervising production lines and ensuring quality standards in a manufacturing environment.'
            ],
            [
                'title' => 'Retail Sales Associate',
                'category' => 'retail',
                'type' => 'part-time',
                'salary' => '₹10,000 - ₹12,000',
                'location' => 'Kolar Market',
                'description' => 'Customer service and sales handling in a busy retail environment.'
            ],
            [
                'title' => 'Hotel Front Desk Manager',
                'category' => 'hospitality',
                'type' => 'full-time',
                'salary' => '₹22,000 - ₹28,000',
                'location' => 'Kolar Bypass',
                'description' => 'Managing guest check-ins and hotel operations.'
            ]
        ];

        $count = 0;
        foreach ($sampleJobs as $job) {
            $job['employer_id'] = $employerIds[array_rand($employerIds)];
            $job['status'] = 'active';
            if ($jobModel->insert($job)) {
                $count++;
            }
        }

        return "Successfully seeded $count sample jobs.";
    }
}
