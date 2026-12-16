<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class UserSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create();
        $data = [];

        for ($i = 0; $i < 1000; $i++) {
            $gender = $faker->randomElement(['male', 'female', 'other']);
            $createdAt = $faker->dateTimeThisYear()->format('Y-m-d H:i:s');

            $data[] = [
                'first_name' => $faker->firstName($gender),
                'last_name'  => $faker->lastName,
                'email'      => $faker->unique()->safeEmail,
                'gender'     => $gender,
                'telephone'  => $faker->optional(0.8)->numerify('+1 555 ### ####'),
                'age'        => $faker->numberBetween(18, 80),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ];
        }

        $this->db->table('users')->insertBatch($data);
    }
}
