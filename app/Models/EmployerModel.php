<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployerModel extends Model
{
    protected $table = 'employers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'user_id',
        'company_name',
        'industry',
        'company_size',
        'website',
        'email',
        'phone',
        'address',
        'bio',
        'logo',
        'founded_date',
        'facebook',
        'linkedin',
        'twitter',
        'verified_status'
    ];

    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    // Validation
    protected $validationRules = [
        'user_id' => 'required|numeric',
        'company_name' => 'required|min_length[3]|max_length[255]',
        'email' => 'permit_empty|valid_email',
        'website' => 'permit_empty|valid_url',
    ];
}
