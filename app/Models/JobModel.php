<?php

namespace App\Models;

use CodeIgniter\Model;

class JobModel extends Model
{
    protected $table            = 'jobs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'employer_id', 'title', 'description', 'salary', 
        'location', 'type', 'category', 'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'employer_id' => 'required|numeric',
        'title'       => 'required|min_length[3]|max_length[255]',
        'description' => 'required',
        'type'        => 'required|in_list[full-time,part-time,contract,internship]',
    ];
}
