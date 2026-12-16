<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class DashboardController extends ResourceController
{
    protected $format = 'json';

    public function summary()
    {
        $db = db_connect();

        $users = $db->table('users')->countAllResults();
        $orders = $db->table('orders')->countAllResults();
        $sales = $db->table('orders')->selectSum('total')->get()->getRow()->total ?? 0;

        return $this->respond([
            'total_users'  => $users,
            'total_orders' => $orders,
            'total_sales'  => round($sales, 2),
        ]);
    }

    public function users()
    {
        $db = db_connect();

        $totals = $db->table('users')->selectCount('id', 'total')->selectAvg('age', 'average_age')->get()->getRow();
        $genders = $db->table('users')->select('gender')->selectCount('id', 'total')->groupBy('gender')->get()->getResultArray();

        return $this->respond(['data' => [
            'total'          => (int) $totals->total,
            'new_this_month' => $db->table('users')->where('created_at >=', date('Y-m-01 00:00:00'))->countAllResults(),
            'average_age'    => round((float) $totals->average_age, 1),
            'by_gender'      => (object) array_map('intval', array_column($genders, 'total', 'gender')),
        ]]);
    }

    public function recentOrders()
    {
        $db = db_connect();

        $builder = $db->table('orders')
            ->select('orders.id, orders.total, orders.status, orders.order_date')
            ->select("CONCAT(first_name, ' ', last_name) AS customer", false)
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.order_date', 'DESC')
            ->limit(10);

        $orders = $builder->get()->getResult();

        return $this->respond($orders);
    }

    public function topProducts()
    {
        $db = db_connect();

        $query = $db->table('order_items')
            ->select('products.name, SUM(order_items.quantity) as total_sold')
            ->join('products', 'products.id = order_items.product_id')
            ->groupBy('order_items.product_id')
            ->orderBy('total_sold', 'DESC')
            ->limit(5)
            ->get();

        return $this->respond($query->getResult());
    }

    public function salesChart()
    {
        $db = db_connect();

        $query = $db->query("
            SELECT 
                DATE_FORMAT(order_date, '%Y-%m') AS month,
                SUM(total) AS total_sales
            FROM orders
            WHERE status = 'completed'
            GROUP BY DATE_FORMAT(order_date, '%Y-%m')
            ORDER BY month ASC
        ");

        $data = $query->getResult();

        return $this->respond($data);
    }
}
