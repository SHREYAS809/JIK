<?php

namespace App\Controllers;

class Employer extends BaseController
{
    public function dashboard()
    {
        $userId = session()->get('user_id');
        $db = \Config\Database::connect();
        $employerModel = new \App\Models\EmployerModel();
        $jobModel = new \App\Models\JobModel();
        $applicationModel = new \App\Models\ApplicationModel();

        // Get Employer ID and Premium status
        $employer = $employerModel->select('employers.*, users.is_premium')
            ->join('users', 'users.id = employers.user_id')
            ->where('employers.user_id', $userId)
            ->first();
        if (!$employer) {
            return redirect()->to('/')->with('error', 'Employer profile not found.');
        }
        $employerId = $employer['id'];

        // Stats
        $activeListings = $jobModel->where('employer_id', $employerId)->where('status', 'active')->countAllResults();

        // Total Applicants across all jobs for this employer
        $totalApplicants = $db->table('applications')
            ->join('jobs', 'jobs.id = applications.job_id')
            ->where('jobs.employer_id', $employerId)
            ->countAllResults();

        // Active Listings with Applicant Counts
        $listings = $jobModel->select('jobs.*, (SELECT COUNT(id) FROM applications WHERE job_id = jobs.id) as applicant_count')
            ->where('employer_id', $employerId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Employer Dashboard',
            'user' => session()->get(),
            'activeListings' => $activeListings,
            'totalApplicants' => $totalApplicants,
            'listings' => $listings
        ];
        return view('employer/dashboard', $data);
    }

    public function createJob()
    {
        $db = \Config\Database::connect();
        $categories = $db->table('categories')->get()->getResultArray();
        $taluks = $db->table('taluks')->get()->getResultArray();

        return view('employer/post_job', [
            'title' => 'Post a New Job',
            'categories' => $categories,
            'taluks' => $taluks
        ]);
    }

    public function applicants()
    {
        return view('employer/applicants');
    }

    public function saveJob()
    {
        $userId = session()->get('user_id');
        $employerModel = new \App\Models\EmployerModel();
        $employer = $employerModel->where('user_id', $userId)->first();

        if (!$employer) {
            return redirect()->back()->with('error', 'Employer profile not found.');
        }

        $db = \Config\Database::connect();
        $jobModel = new \App\Models\JobModel();

        // Check subscription and limits
        $activeSub = $db->table('employer_subscriptions')
            ->join('plans', 'plans.id = employer_subscriptions.plan_id')
            ->where('employer_subscriptions.employer_id', $employer['id'])
            ->where('employer_subscriptions.status', 'active')
            ->where('employer_subscriptions.expires_at >=', date('Y-m-d H:i:s'))
            ->orderBy('employer_subscriptions.id', 'DESC')
            ->get()->getRowArray();

        if (!$activeSub) {
            return redirect()->to('/employer/billing')->with('error', 'You need an active subscription plan to post a job. Please upgrade your plan.');
        }

        // Limit Check
        if ($activeSub['job_limit'] != -1) {
            // Count jobs posted by this employer
            $jobsPostedCount = $jobModel->where('employer_id', $employer['id'])->countAllResults();
            if ($jobsPostedCount >= $activeSub['job_limit']) {
                return redirect()->to('/employer/billing')->with('error', 'You have reached your limit of ' . $activeSub['job_limit'] . ' job postings. Please upgrade to the Pro plan.');
            }
        }

        $salary_str = $this->request->getPost('salary');
        $salary_min = 0;
        $salary_max = 0;

        // Simple parser for "10000 - 20000" or "10000"
        if (preg_match_all('/\d+/', $salary_str, $matches)) {
            $nums = $matches[0];
            $salary_min = (int) ($nums[0] ?? 0);
            $salary_max = (int) ($nums[1] ?? $salary_min);
        }

        $data = [
            'employer_id' => $employer['id'],
            'category_id' => $this->request->getPost('category_id'),
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'location' => $this->request->getPost('location'),
            'taluk_id' => $this->request->getPost('taluk_id'),
            'area_id' => $this->request->getPost('area_id'),
            'pincode' => $this->request->getPost('pincode'),
            'type' => $this->request->getPost('type'),
            'is_women_friendly' => $this->request->getPost('is_women_friendly') ? 1 : 0,
            'salary' => $salary_str,
            'salary_min' => $salary_min,
            'salary_max' => $salary_max,
            'status' => 'active',
        ];

        if ($jobModel->insert($data)) {
            // Update jobs_posted count in subscription
            $db->table('employer_subscriptions')
                ->where('id', $activeSub['id'])
                ->set('jobs_posted', 'jobs_posted+1', false)
                ->update();

            return redirect()->to('/employer/dashboard')->with('success', 'Job posted successfully!');
        }

        return redirect()->back()->withInput()->with('errors', $jobModel->errors());
    }

    public function profile()
    {
        $userId = session()->get('user_id');
        $employerModel = new \App\Models\EmployerModel();
        $categoryModel = new \App\Models\CategoryModel();

        $employer = $employerModel->where('user_id', $userId)->first();
        $categories = $categoryModel->orderBy('name', 'ASC')->findAll();

        return view('employer/profile', [
            'title' => 'Company Profile',
            'employer' => $employer,
            'categories' => $categories
        ]);
    }

    public function saveProfile()
    {
        $userId = session()->get('user_id');
        $employerModel = new \App\Models\EmployerModel();
        $categoryModel = new \App\Models\CategoryModel();

        $employer = $employerModel->where('user_id', $userId)->first();
        $industryName = trim($this->request->getPost('industry'));

        // Dynamic Industry Insertion
        if ($industryName) {
            $existing = $categoryModel->where('name', $industryName)->first();
            if (!$existing) {
                $categoryModel->insert([
                    'name' => $industryName,
                    'icon' => 'bi-building' // Default icon for new entries
                ]);
            }
        }

        $data = [
            'company_name' => $this->request->getPost('company_name'),
            'industry' => $industryName,
            'company_size' => $this->request->getPost('company_size'),
            'website' => $this->request->getPost('website'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'bio' => $this->request->getPost('bio'),
            'founded_date' => $this->request->getPost('founded_date'),
            'facebook' => $this->request->getPost('facebook'),
            'linkedin' => $this->request->getPost('linkedin'),
            'twitter' => $this->request->getPost('twitter'),
        ];

        if ($employerModel->update($employer['id'], $data)) {
            return redirect()->to('/employer/profile')->with('success', 'Profile updated!');
        }

        return redirect()->back()->with('error', 'Update failed.');
    }

    public function manageJobs()
    {
        $userId = session()->get('user_id');
        $employerModel = new \App\Models\EmployerModel();
        $jobModel = new \App\Models\JobModel();

        $employer = $employerModel->where('user_id', $userId)->first();
        $jobs = $jobModel->where('employer_id', $employer['id'])->orderBy('created_at', 'DESC')->findAll();

        return view('employer/manage_jobs', [
            'title' => 'Manage Jobs',
            'jobs' => $jobs
        ]);
    }

    public function jobApplicants($jobId = null)
    {
        return view('employer/applicants', ['title' => 'Job Applicants', 'jobId' => $jobId]);
    }

    public function interviews()
    {
        return view('employer/interviews', ['title' => 'Interview Scheduler']);
    }

    public function analytics()
    {
        return view('employer/analytics', ['title' => 'Hiring Analytics']);
    }

    public function candidateSearch()
    {
        $userModel = new \App\Models\UserModel();
        $q = $this->request->getGet('q');
        $exp = $this->request->getGet('exp');
        $gender = $this->request->getGet('gender');
        $education = $this->request->getGet('education');
        $location = $this->request->getGet('location');
        $min_salary = $this->request->getGet('min_salary');
        $notice = $this->request->getGet('notice');
        $job_type = $this->request->getGet('job_type');

        $builder = $userModel->where('role', 'seeker');

        if ($q) {
            $builder->groupStart()
                ->like('name', (string) $q)
                ->orLike('skills', (string) $q)
                ->orLike('bio', (string) $q)
                ->orLike('qualification', (string) $q)
                ->groupEnd();
        }

        if ($exp !== null && $exp !== '') {
            $builder->where('years_of_experience >=', (int) $exp);
        }

        if ($gender) {
            $builder->where('gender', $gender);
        }

        if ($education) {
            $builder->where('qualification', (string) $education);
        }

        if ($location) {
            $builder->like('address', (string) $location);
        }

        if ($min_salary) {
            $builder->where('expected_salary >=', (float) $min_salary);
        }

        if ($notice) {
            $builder->where('notice_period', $notice);
        }

        if ($job_type) {
            $builder->where('preferred_job_type', $job_type);
        }

        $candidates = $builder->findAll();

        return view('employer/candidate_search', [
            'title' => 'Candidate Search',
            'candidates' => $candidates
        ]);
    }

    public function candidateView($id)
    {
        $userModel = new \App\Models\UserModel();
        $candidate = $userModel->where('id', $id)->where('role', 'seeker')->first();

        if (!$candidate) {
            return redirect()->to('/employer/candidate-search')->with('error', 'Candidate not found.');
        }

        return view('employer/candidate_view', [
            'title' => 'Candidate Profile',
            'candidate' => $candidate
        ]);
    }

    public function billing()
    {
        return view('employer/billing', ['title' => 'Billing & Plans']);
    }
}
