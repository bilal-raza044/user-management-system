<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table      = 'news';
    protected $primaryKey = 'id';
    protected $allowedFields = ['slug', 'title', 'body', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $dateFormat    = 'datetime';
    protected $validationRules = [
        'slug'  => 'required|alpha_dash|is_unique[news.slug,id,{id}]',
        'title' => 'required|max_length[255]',
        'body'  => 'required',
    ];
    protected $validationMessages = [
        'slug' => [
            'required'    => 'The slug is required.',
            'alpha_dash'  => 'The slug may only contain alphanumeric characters, underscores, and dashes.',
            'is_unique'   => 'The slug must be unique.',
        ],
        'title' => [
            'required'    => 'The title is required.',
            'max_length'  => 'The title cannot exceed 255 characters.',
        ],
        'body' => [
            'required'    => 'The body content is required.',
        ],
    ];

    public function getNews($slug = false)
    {
        if ($slug === false) {
            return $this->findAll();
        }

        return $this->where(['slug' => $slug])->first();
    }
}
