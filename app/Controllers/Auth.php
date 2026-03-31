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

        $identity = trim($this->request->getPost('identity'));
        $password = trim($this->request->getPost('password'));

        $user = $userModel->groupStart()
            ->where('email', $identity)
            ->orWhere('phone', $identity)
            ->groupEnd()
            ->first();

        if ($user && password_verify($password, $user['password'])) {

            $session->set([
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_role' => $user['role'],
                'logged_in' => true,
            ]);

            return $this->redirectUser($user['role']);
        }

        return redirect()->back()->with('error', 'Invalid login identity or password');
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

    // --- EMAIL VERIFICATION ---

    private function sendVerificationEmail(string $email, string $name, string $otp): void
    {
        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setSubject('Your Verification Code — Jobs in Kolar');
        $emailService->setMessage("
            <div style='font-family: sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                <h2 style='color: #d32f2f;'>Hello {$name},</h2>
                <p>Thank you for joining <strong>Jobs in Kolar</strong>.</p>
                <p>To verify your email address, please use the 6-digit verification code below:</p>
                <div style='background: #f8f9fa; padding: 20px; text-align: center; border-radius: 8px; margin: 25px 0;'>
                    <span style='font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #1a1a1a;'>{$otp}</span>
                </div>
                <p style='color: #666; font-size: 14px;'>This code will expire in 10 minutes.</p>
                <hr style='border: 0; border-top: 1px solid #eee; margin: 25px 0;'>
                <small style='color: #999;'>Jobs in Kolar | Kolar District, Karnataka</small>
            </div>
        ");
        $emailService->send();
    }

    public function verifyEmail()
    {
        return view('auth/verify_otp', ['title' => 'Enter Verification Code']);
    }

    public function verifyEmailOtp()
    {
        $otp = $this->request->getPost('otp');
        $email = $this->request->getPost('email');

        if (!$otp || !$email) {
            return redirect()->back()->with('error', 'Please enter the verification code.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)
            ->where('verification_token', $otp)
            ->where('email_verified', 0)
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Invalid verification code. Please check and try again.');
        }

        // Check expiry
        if (strtotime($user['otp_expires_at']) < time()) {
            return redirect()->back()->with('error', 'Verification code has expired. Please request a new one.');
        }

        $userModel->update($user['id'], [
            'email_verified' => 1,
            'verification_token' => null,
            'otp_expires_at' => null,
        ]);

        return view('auth/verify_result', ['title' => 'Email Verified!', 'success' => true]);
    }

    public function verifyPending()
    {
        $email = $this->request->getGet('email');
        return view('auth/verify_pending', ['title' => 'Verify Your Email', 'email' => $email]);
    }

    public function resendVerification()
    {
        $email = $this->request->getGet('email');
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->where('email_verified', 0)->first();

        if ($user) {
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
            $userModel->update($user['id'], [
                'verification_token' => $otp,
                'otp_expires_at' => $expiry
            ]);
            $this->sendVerificationEmail($user['email'], $user['name'], $otp);
        }

        return redirect()->to('/verify-email?email=' . urlencode($email))
            ->with('success', 'A new verification code has been sent.' . (ENVIRONMENT === 'development' ? " (Dev Mode OTP: $otp)" : ""));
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
        $email = trim($this->request->getPost('email'));
        $name = trim($this->request->getPost('name'));

        $data = [
            'name' => $name,
            'email' => $email,
            'password' => trim($this->request->getPost('password')),
            'role' => $role,
            'phone' => $this->request->getPost('phone'),
            'email_verified' => 1,
            'verification_token' => null,
            'otp_expires_at' => null,
        ];

        // Start transaction for atomic user + employer creation
        $db->transStart();

        if ($userModel->insert($data)) {
            $userId = $userModel->getInsertID();

            // If registering as employer, create full employer profile
            if ($role === 'employer') {
                $foundedYear = $this->request->getPost('founded_year');
                $employerData = [
                    'user_id' => $userId,
                    'company_name' => $this->request->getPost('company_name'),
                    'industry' => $this->request->getPost('industry'),
                    'company_size' => $this->request->getPost('company_size'),
                    'founded_date' => $foundedYear ? $foundedYear . '-01-01' : null,
                    'address' => $this->request->getPost('address'),
                    'website' => $this->request->getPost('website'),
                    'phone' => $this->request->getPost('company_phone'),
                    'bio' => $this->request->getPost('bio'),
                    'verified_status' => 'pending'
                ];
                $employerModel->insert($employerData);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Registration failed on server.');
            }

            return redirect()->to('/login')
                ->with('success', 'Account created successfully! You can now log in.');
        }

        $db->transRollback();
        return redirect()->back()->withInput()->with('errors', $userModel->errors());
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // --- FORGOT PASSWORD FLOW ---

    public function forgotPassword()
    {
        return view('auth/forgot_password', ['title' => 'Forgot Password']);
    }

    public function sendResetLink()
    {
        $email = trim($this->request->getPost('email'));
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'We could not find an account with that email.');
        }

        // Generate token
        $token = bin2hex(random_bytes(32));
        $db = \Config\Database::connect();

        // Remove old tokens
        $db->table('password_resets')->where('email', $email)->delete();

        $db->table('password_resets')->insert([
            'email' => $email,
            'token' => $token,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $resetLink = base_url('reset-password?token=' . $token);

        // Send Email
        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setSubject('Password Reset Request - Jobs in Kolar');
        $message = "
        <h2>Hello " . esc($user['name']) . ",</h2>
        <p>You requested a password reset. Please click the button below to set a new password:</p>
        <p><a href='" . $resetLink . "' style='display:inline-block;padding:10px 20px;background:#4F46E5;color:#fff;text-decoration:none;border-radius:5px;'>Reset Password</a></p>
        <p>If you didn't request this, you can safely ignore this email.</p>
        ";
        $emailService->setMessage($message);

        // Dummy send logic fallback if SMTP is not configured
        if ($emailService->send()) {
            return redirect()->back()->with('success', 'A password reset link has been sent to your email.');
        } else {
            // For local development without SMTP, we just print the link in success message
            log_message('error', 'Email failed to send. Token link: ' . $resetLink);
            return redirect()->back()->with('success', "A password reset link has been sent to your email. (Dev Mode Link: <a href='$resetLink'>$resetLink</a>)");
        }
    }

    public function resetPassword()
    {
        $token = $this->request->getGet('token');
        if (!$token) {
            return redirect()->to('/login')->with('error', 'Invalid or missing password reset token.');
        }

        $db = \Config\Database::connect();
        $resetRecord = $db->table('password_resets')->where('token', $token)->get()->getRowArray();

        if (!$resetRecord) {
            return redirect()->to('/login')->with('error', 'This password reset link is invalid or has expired.');
        }

        // Token expires in 1 hour
        if (strtotime($resetRecord['created_at']) < strtotime('-1 hour')) {
            $db->table('password_resets')->where('token', $token)->delete();
            return redirect()->to('/login')->with('error', 'This password reset link has expired. Please request a new one.');
        }

        return view('auth/reset_password', ['title' => 'Set New Password', 'token' => $token]);
    }

    public function updatePassword()
    {
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        $confirm = $this->request->getPost('confirm_password');

        if ($password !== $confirm) {
            return redirect()->back()->with('error', 'Passwords do not match.');
        }

        if (strlen($password) < 6) {
            return redirect()->back()->with('error', 'Password must be at least 6 characters long.');
        }

        $db = \Config\Database::connect();
        $resetRecord = $db->table('password_resets')->where('token', $token)->get()->getRowArray();

        if (!$resetRecord) {
            return redirect()->to('/login')->with('error', 'Invalid token.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('email', $resetRecord['email'])->first();

        if ($user) {
            $userModel->update($user['id'], [
                'password' => $password
            ]);

            // Delete token
            $db->table('password_resets')->where('token', $token)->delete();

            return redirect()->to('/login')->with('success', 'Your password has been reset successfully. You can now log in.');
        }

        return redirect()->to('/login')->with('error', 'User not found.');
    }
}
