<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create();
        $data = [];

        for ($i = 0; $i < 500; $i++) {
            $data[] = [
                'name'       => ucfirst($faker->word) . ' ' . ucfirst($faker->word),
                'category'   => $faker->randomElement(['Electronics', 'Furniture', 'Accessories', 'Office', 'Gaming']),
                'price'      => $faker->randomFloat(2, 100, 5000),
                'stock'      => $faker->numberBetween(1, 200),
                'created_at' => $faker->dateTimeThisYear()->format('Y-m-d H:i:s'),
            ];
        }

        $this->db->table('products')->insertBatch($data);
    }
}
