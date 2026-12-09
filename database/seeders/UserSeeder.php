<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RestaurantTable;
use App\Models\Staff;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $restaurant = Restaurant::updateOrCreate(
            ['slug' => 'demo-restaurant'],
            [
                'name' => 'Demo Restaurant',
                'phone' => '9876543210',
                'address' => 'Demo Address, India',
                'status' => true,
            ]
        );

        $owner = User::updateOrCreate(
            ['email' => 'owner@example.com'],
            [
                'restaurant_id' => $restaurant->id,
                'name' => 'Demo Owner',
                'password' => 'Owner@123',
                'role' => 'owner',
                'status' => true,
            ]
        );

        $freePlan = Plan::where('slug', 'free')
            ->where('is_active', true)
            ->first();

        if ($freePlan) {
            Subscription::updateOrCreate(
                [
                    'restaurant_id' => $restaurant->id,
                    'plan_id' => $freePlan->id,
                ],
                [
                    'billing_cycle' => 'trial',
                    'amount' => 0,
                    'starts_at' => now(),
                    'ends_at' => now()->addDays(14),
                    'status' => 'trial',
                ]
            );
        }

        $menu = [
            [
                'name' => 'Fast Food',
                'description' => 'Popular quick bites.',
                'sort_order' => 1,
                'products' => [
                    ['name' => 'Veg Burger', 'description' => 'Veg patty burger with fresh vegetables.', 'price' => 120, 'food_type' => 'veg'],
                    ['name' => 'Chicken Burger', 'description' => 'Grilled chicken burger with house sauce.', 'price' => 160, 'food_type' => 'non_veg'],
                    ['name' => 'French Fries', 'description' => 'Crispy golden potato fries.', 'price' => 90, 'food_type' => 'veg'],
                ],
            ],
            [
                'name' => 'Main Course',
                'description' => 'Freshly prepared main dishes.',
                'sort_order' => 2,
                'products' => [
                    ['name' => 'Paneer Butter Masala', 'description' => 'Paneer in a rich tomato gravy.', 'price' => 220, 'food_type' => 'veg'],
                    ['name' => 'Chicken Curry', 'description' => 'Chicken cooked in a traditional gravy.', 'price' => 280, 'food_type' => 'non_veg'],
                    ['name' => 'Dal Tadka', 'description' => 'Yellow lentils tempered with spices.', 'price' => 150, 'food_type' => 'veg'],
                ],
            ],
        ];

        foreach ($menu as $categoryData) {
            $category = Category::updateOrCreate(
                [
                    'restaurant_id' => $restaurant->id,
                    'slug' => Str::slug($categoryData['name']),
                ],
                [
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'],
                    'status' => true,
                    'sort_order' => $categoryData['sort_order'],
                ]
            );

            foreach ($categoryData['products'] as $productData) {
                Product::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'slug' => Str::slug($productData['name']),
                    ],
                    [
                        'category_id' => $category->id,
                        'name' => $productData['name'],
                        'description' => $productData['description'],
                        'price' => $productData['price'],
                        'food_type' => $productData['food_type'],
                        'is_available' => true,
                    ]
                );
            }
        }

        foreach ([
            ['name' => 'Manager User', 'email' => 'manager@example.com', 'phone' => '9000000001', 'role' => 'manager'],
            ['name' => 'Kitchen User', 'email' => 'kitchen@example.com', 'phone' => '9000000002', 'role' => 'kitchen'],
        ] as $employee) {
            Staff::updateOrCreate(
                [
                    'restaurant_id' => $restaurant->id,
                    'email' => $employee['email'],
                ],
                [
                    'name' => $employee['name'],
                    'phone' => $employee['phone'],
                    'password' => 'Staff@123',
                    'role' => $employee['role'],
                    'status' => true,
                ]
            );
        }

        foreach (range(1, 5) as $tableNumber) {
            RestaurantTable::firstOrCreate(
                [
                    'restaurant_id' => $restaurant->id,
                    'table_number' => (string) $tableNumber,
                ],
                [
                    'qr_token' => Str::lower(Str::random(32)),
                    'status' => true,
                ]
            );
        }

        $this->command?->info('UserSeeder created owner ' . $owner->email . ' for ' . $restaurant->name);
    }
}
