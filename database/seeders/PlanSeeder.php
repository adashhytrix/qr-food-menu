<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'monthly_price' => 0,
                'yearly_price' => 0,
                'max_products' => 20,
                'max_tables' => 5,
                'max_staff' => 2,
                'features' => [
                    'Digital Menu',
                    'QR Code',
                    'Basic Order Management',
                ],
            ],
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'monthly_price' => 499,
                'yearly_price' => 4999,
                'max_products' => 100,
                'max_tables' => 25,
                'max_staff' => 5,
                'features' => [
                    'Digital Menu',
                    'QR Code',
                    'Order Management',
                    'Kitchen Display',
                    'Reports',
                ],
            ],
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'monthly_price' => 999,
                'yearly_price' => 9999,
                'max_products' => 500,
                'max_tables' => 100,
                'max_staff' => 20,
                'features' => [
                    'Digital Menu',
                    'QR Code',
                    'Order Management',
                    'Kitchen Display',
                    'Reports',
                    'Advanced Reports',
                    'Staff Management',
                    'Priority Support',
                ],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug']],
                array_merge($plan, ['is_active' => true])
            );
        }
    }
}