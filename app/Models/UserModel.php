<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'resume_path',
        'bio',
        'education',
        'experience',
        'years_of_experience',
        'current_salary',
        'expected_salary',
        'gender',
        'age',
        'notice_period',
        'preferred_job_type',
        'verified_user',
        'email_verified',
        'verification_token',
        'otp_expires_at',
        'skills',
        'qualification',
        'address',
        'linkedin',
        'portfolio',
        'profile_pic',
        'education_json',
        'experience_json',
        'certifications_json',
        'projects_json',
        'languages_json',
        'soft_skills',
        'tools',
        'achievements',
        'hobbies',
        'languages',
    ];


    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[255]',
        'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
        'role' => 'required|in_list[seeker,employer,admin]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;

    // Hashing password before saving
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }
        return $data;
    }
}
