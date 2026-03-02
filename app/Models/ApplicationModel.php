<?php

namespace App\Models;

use CodeIgniter\Model;

class ApplicationModel extends Model
{
    protected $table            = 'applications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['job_id', 'user_id', 'resume_path', 'status'];

    protected $useTimestamps = false;
    protected $createdField  = 'applied_at';

    // Validation
    protected $validationRules = [
        'job_id'  => 'required|numeric',
        'user_id' => 'required|numeric',
    ];
}
