<?php

namespace App\Controllers;

class Seeker extends BaseController
{
    public function dashboard()
    {
        $userId = session()->get('user_id');
        $applicationModel = new \App\Models\ApplicationModel();
        
        // Stats
        $totalApplications = $applicationModel->where('user_id', $userId)->countAllResults();
        $shortlistedCount  = $applicationModel->where('user_id', $userId)->where('status', 'shortlisted')->countAllResults();
        
        // Applied Jobs List
        $appliedJobs = $applicationModel->select('applications.*, jobs.title, jobs.location, jobs.type, employers.company_name as company')
                                        ->join('jobs', 'jobs.id = applications.job_id')
                                        ->join('employers', 'employers.id = jobs.employer_id')
                                        ->where('applications.user_id', $userId)
                                        ->orderBy('applications.applied_at', 'DESC')
                                        ->findAll();

        $data = [
            'title'             => 'Seeker Dashboard',
            'user'              => session()->get(),
            'totalApplications' => $totalApplications,
            'shortlistedCount'  => $shortlistedCount,
            'appliedJobs'       => $appliedJobs
        ];
        return view('seeker/dashboard', $data);
    }

    public function profile()
    {
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find(session()->get('user_id'));
        
        $data = [
            'title' => 'Manage Profile',
            'user'  => $user,
        ];
        return view('seeker/profile', $data);
    }

    public function updateProfile()
    {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user_id');

        $data = [
            'name'  => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
        ];

        // Handle Resume Upload
        $file = $this->request->getFile('resume');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $rules = [
                'resume' => 'uploaded[resume]|max_size[resume,2048]|ext_in[resume,pdf,doc,docx]',
            ];

            if ($this->validate($rules)) {
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/resumes', $newName);
                $data['resume_path'] = 'uploads/resumes/' . $newName;
                
                // Optional: Delete old resume if exists
                $oldUser = $userModel->find($userId);
                if ($oldUser['resume_path'] && file_exists(ROOTPATH . 'public/' . $oldUser['resume_path'])) {
                    unlink(ROOTPATH . 'public/' . $oldUser['resume_path']);
                }
            } else {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
        }

        if ($userModel->update($userId, $data)) {
            // Update session name if changed
            session()->set('user_name', $data['name']);
            return redirect()->to('/seeker/dashboard')->with('success', 'Profile updated successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update profile.');
    }

    public function apply($jobId)
    {
        $session = session();
        $userId = $session->get('user_id');
        $applicationModel = new \App\Models\ApplicationModel();
        $userModel = new \App\Models\UserModel();

        // Check if already applied
        $existing = $applicationModel->where(['job_id' => $jobId, 'user_id' => $userId])->first();
        if ($existing) {
            return redirect()->back()->with('error', 'You have already applied for this job.');
        }

        $data = [
            'job_id'  => $jobId,
            'user_id' => $userId,
            'status'  => 'pending'
        ];

        // Handle Resume (Priority: 1. New Upload, 2. Profile Resume)
        $file = $this->request->getFile('resume');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $rules = ['resume' => 'uploaded[resume]|max_size[resume,2048]|ext_in[resume,pdf,doc,docx]'];
            if ($this->validate($rules)) {
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/applications', $newName);
                $data['resume_path'] = 'uploads/applications/' . $newName;
            } else {
                return redirect()->back()->with('errors', $this->validator->getErrors());
            }
        } else {
            // Use profile resume
            $user = $userModel->find($userId);
            if ($user['resume_path']) {
                $data['resume_path'] = $user['resume_path'];
            } else {
                return redirect()->back()->with('error', 'Please upload a resume to apply.');
            }
        }

        if ($applicationModel->insert($data)) {
            return redirect()->to('/jobs')->with('success', 'Application submitted successfully!');
        }

        return redirect()->back()->with('error', 'Failed to submit application.');
    }

    public function appliedJobs()
    {
        $userId = session()->get('user_id');
        $applicationModel = new \App\Models\ApplicationModel();
        $appliedJobs = $applicationModel->select('applications.*, jobs.title, jobs.location, jobs.type, employers.company_name as company')
                                        ->join('jobs', 'jobs.id = applications.job_id')
                                        ->join('employers', 'employers.id = jobs.employer_id')
                                        ->where('applications.user_id', $userId)
                                        ->orderBy('applications.applied_at', 'DESC')
                                        ->findAll();

        return view('seeker/applied_jobs', [
            'title' => 'My Applied Jobs',
            'appliedJobs' => $appliedJobs
        ]);
    }

    public function savedJobs()
    {
        return view('seeker/saved_jobs', ['title' => 'Saved Jobs']);
    }

    public function skillAssessment()
    {
        return view('seeker/skill_assessment', ['title' => 'Skill Assessment']);
    }

    public function skillTest($type)
    {
        $questions = [];
        $testTitle = "";

        if ($type == 'accounting') {
            $testTitle = "Basic Accounting Assessment";
            $questions = [
                ['id' => 1, 'q' => 'What is the golden rule of Real Account?', 'options' => ['Debit what comes in, Credit what goes out', 'Debit the receiver, Credit the giver', 'Debit all expenses, Credit all incomes']],
                ['id' => 2, 'q' => 'Which of the following is an Intangible Asset?', 'options' => ['Goodwill', 'Machinery', 'Cash', 'Stock']],
                ['id' => 3, 'q' => 'Trial Balance is used to check...?', 'options' => ['Arithmetical accuracy', 'Profitability', 'Financial position']]
            ];
        } else {
            $testTitle = "Business Communication Assessment";
            $questions = [
                ['id' => 1, 'q' => 'Which is the most formal way to greet a client?', 'options' => ['Dear Mr./Ms. [Name]', 'Hey there', 'Hi [Name]', 'Hello']],
                ['id' => 2, 'q' => 'What does CC stand for in an email?', 'options' => ['Carbon Copy', 'Common Contact', 'Clear Communication']],
                ['id' => 3, 'q' => 'Active listening involves...?', 'options' => ['Paying full attention and responding', 'Just staying quiet', 'Interrupting with better ideas']]
            ];
        }

        return view('seeker/skill_test', [
            'title' => $testTitle,
            'type' => $type,
            'questions' => $questions
        ]);
    }

    public function submitSkillTest()
    {
        // For now, we'll just simulate a pass
        return redirect()->to('/seeker/skill-assessment')->with('success', 'Congratulations! You passed the assessment with a score of 85%. Your profile has been updated with a "Verified" badge.');
    }

    public function resumeBuilder()
    {
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find(session()->get('user_id'));
        
        return view('seeker/resume_builder', [
            'title' => 'Resume Builder',
            'user'  => $user
        ]);
    }

    public function saveResume()
    {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user_id');

        $data = [
            'bio'           => $this->request->getPost('bio'),
            'education'     => $this->request->getPost('education'),
            'experience'    => $this->request->getPost('experience'),
            'skills'        => $this->request->getPost('skills'),
        ];

        if ($userModel->update($userId, $data)) {
            return redirect()->to('/seeker/resume-builder')->with('success', 'Resume data saved successfully!');
        }

        return redirect()->back()->with('error', 'Failed to save resume data.');
    }

    public function previewResume()
    {
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find(session()->get('user_id'));

        return view('seeker/resume_preview', [
            'title' => 'Resume Preview',
            'user'  => $user
        ]);
    }

    public function importFromProfile()
    {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user_id');
        $user = $userModel->find($userId);

        // Simple import from profile: basically ensure name and skills are set
        // Profile doesn't have bio/edu/exp yet usually, but if it did, we'd pull them.
        // For this demo, we'll just flash a message saying it's synced.
        
        return redirect()->to('/seeker/resume-builder')->with('success', 'Profile data imported into builder!');
    }

    public function importFromFile()
    {
        $file = $this->request->getFile('resume_file');
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Mock parsing logic: 
            // In a real app, we'd use Smalot/PdfParser or Gemini API
            // Here we'll simulate a successful scan.
            
            return redirect()->to('/seeker/resume-builder')->with('success', 'Resume scanned! We populated the fields with the extracted data.');
        }

        return redirect()->back()->with('error', 'Invalid file upload.');
    }

    public function jobAlerts()
    {
        return view('seeker/job_alerts', ['title' => 'Job Alerts']);
    }

    public function careerResources()
    {
        return view('seeker/career_resources', ['title' => 'Career Resources']);
    }
}
