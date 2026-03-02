<?php

namespace App\Controllers;

use App\Models\JobModel;
use CodeIgniter\Controller;

class Jobs extends BaseController
{
    public function index()
    {
        $jobModel = new JobModel();
        
        // Fetch jobs with employer names
        $jobs = $jobModel->select('jobs.*, employers.company_name as company')
                         ->join('employers', 'employers.id = jobs.employer_id')
                         ->where('jobs.status', 'active')
                         ->orderBy('jobs.created_at', 'DESC')
                         ->findAll();

        $data = [
            'title' => 'Job Listings',
            'jobs'  => $jobs
        ];
        
        return view('jobs/index', $data);
    }

    public function details($id)
    {
        $jobModel = new JobModel();
        
        $job = $jobModel->select('jobs.*, employers.company_name as company, employers.address as company_address')
                        ->join('employers', 'employers.id = jobs.employer_id')
                        ->find($id);

        if (!$job) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Job not found");
        }

        // Add some dummy requirements as they aren't in the schema yet for simplicity
        if (!isset($job['requirements'])) {
            $job['requirements'] = "1. Relevant educational qualification.\n2. Good communication skills.\n3. Ability to work in Kolar region.";
        }

        $data = [
            'title' => 'Job Details',
            'job'   => $job
        ];
        
        return view('jobs/details', $data);
    }
}
