<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use Illuminate\Support\Str;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            [
                'name' => 'Royal Food Restaurant',
                'slug' => 'royal-food-restaurant',
                'logo' => null,
                'phone' => '9876543210',
                'address' => 'Civil Lines, Gorakhpur, Uttar Pradesh',
                'status' => true,
            ],
            [
                'name' => 'Spicy Hub',
                'slug' => 'spicy-hub',
                'logo' => null,
                'phone' => '9876543211',
                'address' => 'Golghar, Gorakhpur, Uttar Pradesh',
                'status' => true,
            ],
            [
                'name' => 'Food Junction',
                'slug' => 'food-junction',
                'logo' => null,
                'phone' => '9876543212',
                'address' => 'Basti Road, Gorakhpur, Uttar Pradesh',
                'status' => true,
            ],
            [
                'name' => 'Pizza Palace',
                'slug' => 'pizza-palace',
                'logo' => null,
                'phone' => '9876543213',
                'address' => 'Medical Road, Gorakhpur, Uttar Pradesh',
                'status' => true,
            ],
            [
                'name' => 'Desi Tadka Restaurant',
                'slug' => 'desi-tadka-restaurant',
                'logo' => null,
                'phone' => '9876543214',
                'address' => 'Station Road, Gorakhpur, Uttar Pradesh',
                'status' => true,
            ],
        ];

        foreach ($restaurants as $restaurant) {
            Restaurant::updateOrCreate(
                ['slug' => $restaurant['slug']],
                $restaurant
            );
        }
    }
}

