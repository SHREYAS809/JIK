<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $session = session();
        $userModel = new UserModel();

        $email = trim($this->request->getPost('email'));
        $password = trim($this->request->getPost('password'));

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            $session->set([
                'user_id'   => $user['id'],
                'user_name' => $user['name'],
                'user_role' => $user['role'],
                'logged_in' => true,
            ]);

            return $this->redirectUser($user['role']);
        }

        return redirect()->back()->with('error', 'Invalid email or password');
    }

    protected function redirectUser($role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'employer':
                return redirect()->to('/employer/dashboard');
            default:
                return redirect()->to('/seeker/dashboard');
        }
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $db = \Config\Database::connect();
        $userModel = new UserModel();
        $employerModel = new \App\Models\EmployerModel();

        $role = $this->request->getPost('role');
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => $role,
            'phone'    => $this->request->getPost('phone'),
        ];

        // Start transaction for atomic user + employer creation
        $db->transStart();

        if ($userModel->insert($data)) {
            $userId = $userModel->getInsertID();

            // If registering as employer, create employer profile
            if ($role === 'employer') {
                $companyName = $this->request->getPost('company_name');
                $employerData = [
                    'user_id'         => $userId,
                    'company_name'    => $companyName,
                    'verified_status' => 'pending'
                ];
                $employerModel->insert($employerData);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Registration failed on server.');
            }

            return redirect()->to('/login')->with('success', 'Registration successful. Please login.');
        }

        $db->transRollback();
        return redirect()->back()->withInput()->with('errors', $userModel->errors());
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
