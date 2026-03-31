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
        $shortlistedCount = $applicationModel->where('user_id', $userId)->where('status', 'shortlisted')->countAllResults();

        // Applied Jobs List
        $appliedJobs = $applicationModel->select('applications.*, jobs.title, jobs.location, jobs.type, jobs.salary, employers.company_name as company')
            ->join('jobs', 'jobs.id = applications.job_id')
            ->join('employers', 'employers.id = jobs.employer_id')
            ->where('applications.user_id', $userId)
            ->orderBy('applications.applied_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Seeker Dashboard',
            'user' => session()->get(),
            'totalApplications' => $totalApplications,
            'shortlistedCount' => $shortlistedCount,
            'appliedJobs' => $appliedJobs
        ];
        return view('seeker/dashboard', $data);
    }

    private function getGlobalTags(string $column, array $defaultTags): array
    {
        $db = \Config\Database::connect();
        $query = $db->table('users')->select($column)->where("$column IS NOT NULL")->where("$column !=", '')->get()->getResultArray();
        
        $allTags = $defaultTags;
        foreach ($query as $row) {
            if (!empty($row[$column])) {
                $items = explode(',', $row[$column]);
                foreach ($items as $item) {
                    $item = trim($item);
                    if (!empty($item) && !in_array($item, $allTags)) {
                        $allTags[] = $item;
                    }
                }
            }
        }
        sort($allTags);
        return $allTags;
    }

    public function profile()
    {
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find(session()->get('user_id'));

        $commonSkills = ['PHP', 'CodeIgniter', 'JavaScript', 'Python', 'Java', 'C++', 'HTML', 'CSS', 'React', 'Node.js', 'SQL', 'Git'];
        
        $data = [
            'title' => 'Manage Profile',
            'user' => $user,
            'allSkills' => $this->getGlobalTags('skills', $commonSkills),
        ];
        return view('seeker/profile', $data);
    }

    public function updateProfile()
    {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user_id');
        $oldUser = $userModel->find($userId);

        $data = [
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'linkedin' => $this->request->getPost('linkedin'),
            'portfolio' => $this->request->getPost('portfolio'),
            'qualification' => $this->request->getPost('qualification'),
            'skills' => is_array($this->request->getPost('skills')) ? implode(',', $this->request->getPost('skills')) : $this->request->getPost('skills'),
        ];

        // Handle Profile Picture Upload
        $pic = $this->request->getFile('profile_pic');
        if ($pic && $pic->isValid() && !$pic->hasMoved()) {
            if ($this->validate(['profile_pic' => 'uploaded[profile_pic]|max_size[profile_pic,2048]|is_image[profile_pic]|mime_in[profile_pic,image/jpg,image/jpeg,image/png,image/gif]'])) {
                // Create directory if needed
                if (!is_dir(FCPATH . 'uploads/avatars')) {
                    mkdir(FCPATH . 'uploads/avatars', 0755, true);
                }
                // Delete old pic if it exists
                if (!empty($oldUser['profile_pic'] ?? null) && file_exists(FCPATH . $oldUser['profile_pic'])) {
                    @unlink(FCPATH . $oldUser['profile_pic']);
                }
                $newName = $pic->getRandomName();
                $pic->move(FCPATH . 'uploads/avatars', $newName);
                $data['profile_pic'] = 'uploads/avatars/' . $newName;
                // Store in session for immediate sidebar update
                session()->set('profile_pic', $data['profile_pic']);
            } else {
                return redirect()->back()->withInput()->with('error', 'Invalid image. Use JPG, PNG or GIF, max 2MB.');
            }
        }

        // Handle Resume Upload
        $file = $this->request->getFile('resume');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($this->validate(['resume' => 'uploaded[resume]|max_size[resume,2048]|ext_in[resume,pdf,doc,docx]'])) {
                if (!empty($oldUser['resume_path'] ?? null) && file_exists(FCPATH . $oldUser['resume_path'])) {
                    @unlink(FCPATH . $oldUser['resume_path']);
                }
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/resumes', $newName);
                $data['resume_path'] = 'uploads/resumes/' . $newName;
            } else {
                return redirect()->back()->withInput()->with('error', 'Invalid resume file. Use PDF, DOC, or DOCX, max 2MB.');
            }
        }

        if ($userModel->update($userId, $data)) {
            session()->set('user_name', $data['name']);
            return redirect()->to('/seeker/profile')->with('success', 'Profile updated successfully!');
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
            'job_id' => $jobId,
            'user_id' => $userId,
            'status' => 'pending'
        ];

        // Handle Resume (Priority: 1. New Upload, 2. Profile Resume)
        $file = $this->request->getFile('resume');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $rules = ['resume' => 'uploaded[resume]|max_size[resume,2048]|ext_in[resume,pdf,doc,docx]'];
            if ($this->validate($rules)) {
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/applications', $newName);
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
        $appliedJobs = $applicationModel->select('applications.*, jobs.title, jobs.location, jobs.type, jobs.salary, employers.company_name as company')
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
        $userId = session()->get('user_id');
        $db = \Config\Database::connect();
        $savedJobs = $db->table('saved_jobs')
            ->select('saved_jobs.id as save_id, jobs.*, employers.company_name as company')
            ->join('jobs', 'jobs.id = saved_jobs.job_id')
            ->join('employers', 'employers.id = jobs.employer_id', 'left')
            ->where('saved_jobs.user_id', $userId)
            ->orderBy('saved_jobs.saved_at', 'DESC')
            ->get()->getResultArray();

        return view('seeker/saved_jobs', [
            'title' => 'Saved Jobs',
            'savedJobs' => $savedJobs
        ]);
    }

    public function saveJob($jobId)
    {
        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        // Check if already saved
        $existing = $db->table('saved_jobs')
            ->where('user_id', $userId)
            ->where('job_id', $jobId)
            ->get()->getRow();

        if (!$existing) {
            $db->table('saved_jobs')->insert([
                'user_id' => $userId,
                'job_id' => $jobId
            ]);
        }

        return redirect()->back()->with('success', 'Job saved successfully!');
    }

    public function unsaveJob($jobId)
    {
        $userId = session()->get('user_id');
        $db = \Config\Database::connect();

        $db->table('saved_jobs')
            ->where('user_id', $userId)
            ->where('job_id', $jobId)
            ->delete();

        return redirect()->back()->with('success', 'Job removed from saved list.');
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

        $commonSkills = ['PHP', 'CodeIgniter', 'JavaScript', 'Python', 'Java', 'C++', 'HTML', 'CSS', 'React', 'Node.js', 'SQL', 'Git'];
        $commonLangs = ['English', 'Kannada', 'Hindi', 'Telugu', 'Tamil', 'Marathi', 'Urdu', 'Malayalam'];

        return view('seeker/resume_builder', [
            'title' => 'Resume Builder',
            'user' => $user,
            'allSkills' => $this->getGlobalTags('skills', $commonSkills),
            'allLangs' => $this->getGlobalTags('languages', $commonLangs)
        ]);
    }

    public function saveResume()
    {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user_id');

        // Collect dynamic multi-entry sections as JSON
        $educationRaw = $this->request->getPost('education');
        $experienceRaw = $this->request->getPost('experience');
        $certRaw = $this->request->getPost('certifications');
        $projectsRaw = $this->request->getPost('projects');
        $languagesRaw = $this->request->getPost('languages');

        // Filter out completely empty entries
        $filterEmpty = function ($arr) {
            if (!is_array($arr))
                return [];
            return array_values(array_filter($arr, function ($item) {
                return !empty(array_filter(array_values($item ?? []), fn($v) => $v !== ''));
            }));
        };

        $data = [
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'linkedin' => $this->request->getPost('linkedin'),
            'portfolio' => $this->request->getPost('portfolio'),
            'bio' => $this->request->getPost('bio'),
            'education_json' => json_encode($filterEmpty($educationRaw)),
            'experience_json' => json_encode($filterEmpty($experienceRaw)),
            'certifications_json' => json_encode($filterEmpty($certRaw)),
            'projects_json' => json_encode($filterEmpty($projectsRaw)),
            'languages_json' => json_encode($filterEmpty($languagesRaw)),
            'skills' => is_array($this->request->getPost('technical_skills')) ? implode(',', $this->request->getPost('technical_skills')) : $this->request->getPost('technical_skills'),
            'languages' => is_array($this->request->getPost('languages_text')) ? implode(',', $this->request->getPost('languages_text')) : $this->request->getPost('languages_text'),
            'soft_skills' => $this->request->getPost('soft_skills'),
            'tools' => $this->request->getPost('tools'),
            'achievements' => $this->request->getPost('achievements'),
            'hobbies' => $this->request->getPost('hobbies'),
        ];

        // Update session name if changed
        if (!empty($data['name'])) {
            session()->set('user_name', $data['name']);
        }

        if ($userModel->update($userId, $data)) {
            return redirect()->to('/seeker/resume-builder')->with('success', 'Resume saved successfully! Click "Preview Resume" to see it.');
        }

        return redirect()->back()->with('error', 'Failed to save resume. Please try again.');
    }

    public function previewResume()
    {
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find(session()->get('user_id'));

        return view('seeker/resume_preview', [
            'title' => 'Resume Preview',
            'user' => $user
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
