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

        // Get Employer ID
        $employer = $employerModel->where('user_id', $userId)->first();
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
            'title'           => 'Employer Dashboard',
            'user'            => session()->get(),
            'activeListings'  => $activeListings,
            'totalApplicants' => $totalApplicants,
            'listings'        => $listings
        ];
        return view('employer/dashboard', $data);
    }

    public function createJob()
    {
        return view('employer/post_job');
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

        $jobModel = new \App\Models\JobModel();
        $data = [
            'employer_id' => $employer['id'],
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'location'    => $this->request->getPost('location'),
            'type'        => $this->request->getPost('type'),
            'category'    => $this->request->getPost('category'),
            'status'      => 'active',
        ];

        if ($jobModel->insert($data)) {
            return redirect()->to('/employer/dashboard')->with('success', 'Job posted successfully!');
        }

        return redirect()->back()->withInput()->with('errors', $jobModel->errors());
    }

    public function profile()
    {
        $userId = session()->get('user_id');
        $employerModel = new \App\Models\EmployerModel();
        $employer = $employerModel->where('user_id', $userId)->first();
        
        return view('employer/profile', [
            'title' => 'Company Profile',
            'employer' => $employer
        ]);
    }

    public function saveProfile()
    {
        $userId = session()->get('user_id');
        $employerModel = new \App\Models\EmployerModel();
        $employer = $employerModel->where('user_id', $userId)->first();

        $data = [
            'company_name' => $this->request->getPost('company_name'),
            'address'      => $this->request->getPost('address'),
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

    public function billing()
    {
        return view('employer/billing', ['title' => 'Billing & Plans']);
    }
}
