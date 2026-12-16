<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'slug'       => 'welcome-to-codeigniter',
                'title'      => 'Welcome to CodeIgniter',
                'body'       => 'This is a seeded news item welcoming you to the CodeIgniter application.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'slug'       => 'release-v4-6-3',
                'title'      => 'Release v4.6.3 Available',
                'body'       => 'CodeIgniter v4.6.3 is now available. This seeded entry demonstrates inserting release notes.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'slug'       => 'sample-crud-seed',
                'title'      => 'Sample CRUD Seeder',
                'body'       => 'Sample data used for CRUD examples in the tutorial application.',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($data as $row) {
            $this->db->table('news')->insert($row);
        }
    }
}
