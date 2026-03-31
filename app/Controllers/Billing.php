<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Razorpay\Api\Api;

class Billing extends BaseController
{
    private $razorpayId = 'rzp_test_dummykey12345'; // Placeholder
    private $razorpaySecret = 'dummysecret12345'; // Placeholder

    public function pricing()
    {
        // Require employer login
        if (session()->get('user_role') !== 'employer') {
            return redirect()->to('/login');
        }

        // Static fallback plans
        $fallbackPlans = [
            ['id' => 1, 'name' => 'Free', 'price' => 0, 'duration_days' => 30, 'job_limit' => 2, 'features' => 'Post up to 2 jobs,Basic applicant view,Standard listing', 'is_popular' => 0],
            ['id' => 2, 'name' => 'Starter', 'price' => 499, 'duration_days' => 30, 'job_limit' => 10, 'features' => 'Post up to 10 jobs,Full applicant management,Featured listing,Email support', 'is_popular' => 0],
            ['id' => 3, 'name' => 'Pro', 'price' => 999, 'duration_days' => 30, 'job_limit' => 30, 'features' => 'Post up to 30 jobs,Priority listing,Advanced analytics,Dedicated support,Company profile badge', 'is_popular' => 1],
            ['id' => 4, 'name' => 'Enterprise', 'price' => 2499, 'duration_days' => 30, 'job_limit' => 999, 'features' => 'Unlimited job posts,Premium listing,Full ATS access,API access,Priority support', 'is_popular' => 0],
        ];

        try {
            $db = \Config\Database::connect();
            $plans = $db->table('plans')->get()->getResultArray();
            if (empty($plans)) {
                $plans = $fallbackPlans;
            }
        } catch (\Exception $e) {
            $plans = $fallbackPlans;
        }

        return view('employer/pricing', [
            'title' => 'Upgrade Plan',
            'plans' => $plans
        ]);
    }

    public function checkout($plan_id)
    {
        if (session()->get('user_role') !== 'employer') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $plan = $db->table('plans')->where('id', $plan_id)->get()->getRowArray();

        if (!$plan) {
            return redirect()->back()->with('error', 'Invalid plan selected.');
        }

        // Initialize Razorpay API
        try {
            if ($this->razorpayId === 'rzp_test_dummykey12345') {
                // Mock Order for local testing
                $razorpayOrder = (object) [
                    'id' => 'order_dummy_' . time(),
                    'amount' => $plan['price'] * 100
                ];
            } else {
                $api = new Api($this->razorpayId, $this->razorpaySecret);
                // Create Razorpay Order
                $orderData = [
                    'receipt' => 'rcptid_' . time() . '_' . session()->get('user_id'),
                    'amount' => $plan['price'] * 100, // Amount in paise
                    'currency' => 'INR',
                    'payment_capture' => 1 // auto capture
                ];
                $razorpayOrder = $api->order->create($orderData);
            }

            $data = [
                'title' => 'Checkout',
                'plan' => $plan,
                'order' => $razorpayOrder,
                'razorpayId' => $this->razorpayId
            ];

            return view('employer/checkout', $data);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Payment gateway error: ' . $e->getMessage());
        }
    }

    public function verify()
    {
        if (session()->get('user_role') !== 'employer') {
            return redirect()->to('/login');
        }

        $razorpay_payment_id = $this->request->getPost('razorpay_payment_id');
        $razorpay_order_id = $this->request->getPost('razorpay_order_id');
        $razorpay_signature = $this->request->getPost('razorpay_signature');
        $plan_id = $this->request->getPost('plan_id');

        if (empty($razorpay_payment_id) || empty($razorpay_signature)) {
            return redirect()->to('/employer/dashboard')->with('error', 'Payment failed or cancelled.');
        }

        try {
            if ($this->razorpayId !== 'rzp_test_dummykey12345') {
                $api = new Api($this->razorpayId, $this->razorpaySecret);
                $attributes = array(
                    'razorpay_order_id' => $razorpay_order_id,
                    'razorpay_payment_id' => $razorpay_payment_id,
                    'razorpay_signature' => $razorpay_signature
                );
                $api->utility->verifyPaymentSignature($attributes);
            }

            // Payment successful, save subscription
            $db = \Config\Database::connect();

            $subscriptionData = [
                'employer_id' => session()->get('employer_id') ?? session()->get('user_id'), // Fallback if employer_id session is missing
                'plan_id' => $plan_id,
                'razorpay_order_id' => $razorpay_order_id,
                'razorpay_payment_id' => $razorpay_payment_id,
                'razorpay_signature' => $razorpay_signature,
                'status' => 'active',
                'jobs_posted' => 0,
                'expires_at' => date('Y-m-d H:i:s', strtotime('+30 days')) // 30 day subscription
            ];

            // In our system user_id maps to employers.user_id, we need the employers.id
            $employer = $db->table('employers')->where('user_id', session()->get('user_id'))->get()->getRowArray();
            if ($employer) {
                $subscriptionData['employer_id'] = $employer['id'];
            }

            $db->table('employer_subscriptions')->insert($subscriptionData);

            return redirect()->to('/employer/dashboard')->with('success', 'Plan upgraded successfully!');

        } catch (\Exception $e) {
            return redirect()->to('/employer/billing')->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }
}
