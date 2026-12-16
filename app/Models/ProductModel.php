<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name', 'category', 'price', 'stock', 'created_at', 'updated_at'];

    // Let Model handle timestamps automatically
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation rules
    protected $validationRules = [
        'name'     => 'required|min_length[2]|max_length[255]',
        'category' => 'required|min_length[2]|max_length[100]',
        'price'    => 'required|decimal',
        'stock'    => 'required|integer'
    ];

    protected $validationMessages = [];
}
