<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create();
        $dataOrders = [];
        $dataItems  = [];

        for ($i = 1; $i <= 1000; $i++) {
            $userId = $faker->numberBetween(1, 1000);
            $orderTotal = 0;
            $orderId = $i;

            $dataOrders[] = [
                'id'         => $orderId,
                'user_id'    => $userId,
                'order_date' => $faker->dateTimeThisYear()->format('Y-m-d H:i:s'),
                'status'     => $faker->randomElement(['pending', 'completed', 'cancelled']),
                'total'      => 0, // temporary, will update later
            ];

            $itemsCount = rand(1, 5);

            for ($j = 0; $j < $itemsCount; $j++) {
                $productId = $faker->numberBetween(1, 500);
                $quantity  = $faker->numberBetween(1, 3);
                $price     = $faker->randomFloat(2, 100, 2000);

                $orderTotal += $price * $quantity;

                $dataItems[] = [
                    'order_id'   => $orderId,
                    'product_id' => $productId,
                    'quantity'   => $quantity,
                    'price'      => $price,
                ];
            }

            // Update total
            $dataOrders[$i - 1]['total'] = $orderTotal;
        }

        $this->db->table('orders')->insertBatch($dataOrders, 100);
        $this->db->table('order_items')->insertBatch($dataItems, 100);
    }
}
