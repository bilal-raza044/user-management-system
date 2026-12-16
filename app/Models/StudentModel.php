<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table      = 'students';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $returnType     = 'array';
    protected $validationRules = [
        'name'  => 'required|min_length[3]|max_length[255]',
        'email' => 'required|valid_email|is_unique[students.email,id,{id}]',
    ];
    protected $validationMessages = [
        'name' => [
            'required' => 'Name is required.',
        ],
        'email' => [
            'required' => 'Email is required.',
            'valid_email' => 'Please provide a valid email address.',
            'is_unique' => 'This email is already in use.',
        ],
    ];
}
