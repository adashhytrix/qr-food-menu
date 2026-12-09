<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RestaurantTable;
use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BalaJiDemoSeeder extends Seeder
{
    private const PRODUCT_ACCENTS = [
        '#d77b38',
        '#c9553c',
        '#bc8a3d',
        '#648856',
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $restaurant = Restaurant::query()
                ->where(function ($query): void {
                    $query->whereRaw('LOWER(name) = ?', ['bala ji'])
                        ->orWhereRaw('LOWER(name) = ?', ['balaji'])
                        ->orWhereIn('slug', ['bala-ji', 'balaji']);
                })
                ->first();

            if (!$restaurant) {
                $restaurant = Restaurant::create([
                    'name' => 'Bala Ji',
                    'slug' => 'bala-ji',
                    'phone' => '9000000000',
                    'address' => 'Demo Restaurant Address',
                    'status' => true,
                ]);
            } else {
                $restaurant->update(['name' => 'Bala Ji', 'status' => true]);
            }

            $menu = [
                [
                    'name' => 'Starters',
                    'description' => 'Freshly prepared snacks and appetizers.',
                    'style' => 'grill',
                    'accent' => '#e58a3d',
                    'products' => [
                        ['name' => 'Paneer Tikka', 'description' => 'Marinated paneer grilled with peppers and spices.', 'price' => 220, 'food_type' => 'veg'],
                        ['name' => 'Veg Manchurian', 'description' => 'Crispy vegetable balls tossed in a tangy Indo-Chinese sauce.', 'price' => 180, 'food_type' => 'veg'],
                        ['name' => 'Chicken Tikka', 'description' => 'Tandoor-grilled chicken marinated with house spices.', 'price' => 280, 'food_type' => 'non_veg'],
                    ],
                ],
                [
                    'name' => 'Main Course',
                    'description' => 'Comforting Indian curries served fresh.',
                    'style' => 'curry',
                    'accent' => '#d86943',
                    'products' => [
                        ['name' => 'Shahi Paneer', 'description' => 'Paneer in a rich, mildly spiced tomato and cream gravy.', 'price' => 260, 'food_type' => 'veg'],
                        ['name' => 'Dal Tadka', 'description' => 'Yellow lentils finished with a traditional cumin tempering.', 'price' => 180, 'food_type' => 'veg'],
                        ['name' => 'Chicken Curry', 'description' => 'Chicken simmered in a homestyle onion and tomato gravy.', 'price' => 290, 'food_type' => 'non_veg'],
                    ],
                ],
                [
                    'name' => 'Biryani & Rice',
                    'description' => 'Fragrant rice dishes cooked with aromatic spices.',
                    'style' => 'rice',
                    'accent' => '#d4a84e',
                    'products' => [
                        ['name' => 'Veg Biryani', 'description' => 'Basmati rice layered with seasonal vegetables and herbs.', 'price' => 200, 'food_type' => 'veg'],
                        ['name' => 'Chicken Biryani', 'description' => 'Spiced basmati rice cooked with tender chicken.', 'price' => 280, 'food_type' => 'non_veg'],
                    ],
                ],
                [
                    'name' => 'Breads',
                    'description' => 'Fresh breads to pair with your meal.',
                    'style' => 'bread',
                    'accent' => '#c9964e',
                    'products' => [
                        ['name' => 'Butter Naan', 'description' => 'Soft tandoor-baked naan brushed with butter.', 'price' => 45, 'food_type' => 'veg'],
                        ['name' => 'Tandoori Roti', 'description' => 'Whole-wheat roti baked in the tandoor.', 'price' => 20, 'food_type' => 'veg'],
                    ],
                ],
                [
                    'name' => 'Beverages',
                    'description' => 'Cooling drinks and Indian favorites.',
                    'style' => 'drink',
                    'accent' => '#75a995',
                    'products' => [
                        ['name' => 'Masala Chai', 'description' => 'Indian tea brewed with milk and warming spices.', 'price' => 40, 'food_type' => 'veg'],
                        ['name' => 'Sweet Lassi', 'description' => 'Chilled yogurt drink lightly sweetened.', 'price' => 80, 'food_type' => 'veg'],
                    ],
                ],
                [
                    'name' => 'Desserts',
                    'description' => 'A sweet finish to your meal.',
                    'style' => 'dessert',
                    'accent' => '#b66d61',
                    'products' => [
                        ['name' => 'Gulab Jamun', 'description' => 'Soft milk dumplings served in fragrant syrup.', 'price' => 70, 'food_type' => 'veg'],
                        ['name' => 'Kheer', 'description' => 'Slow-cooked rice pudding with cardamom and nuts.', 'price' => 90, 'food_type' => 'veg'],
                    ],
                ],
            ];

            foreach ($menu as $index => $categoryData) {
                $categoryImage = 'demo/balaji/categories/'.Str::slug($categoryData['name']).'.svg';
                $this->writeDemoImage(
                    $categoryImage,
                    $categoryData['name'],
                    $categoryData['style'],
                    $categoryData['accent']
                );

                $category = Category::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'slug' => Str::slug($categoryData['name']),
                    ],
                    [
                        'name' => $categoryData['name'],
                        'description' => $categoryData['description'],
                        'status' => true,
                        'sort_order' => $index + 1,
                        'image' => $categoryImage,
                    ]
                );

                foreach ($categoryData['products'] as $productIndex => $productData) {
                    $productImage = 'demo/balaji/products/'.Str::slug($productData['name']).'.svg';
                    $this->writeDemoImage(
                        $productImage,
                        $productData['name'],
                        $categoryData['style'],
                        self::PRODUCT_ACCENTS[($index + $productIndex) % count(self::PRODUCT_ACCENTS)]
                    );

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
                            'image' => $productImage,
                        ]
                    );
                }
            }

            foreach ([
                [
                    'name' => 'Amit Verma',
                    'email' => 'amit.manager@balaji.example.test',
                    'phone' => '9000000001',
                    'role' => 'manager',
                ],
                [
                    'name' => 'Neha Singh',
                    'email' => 'neha.kitchen@balaji.example.test',
                    'phone' => '9000000002',
                    'role' => 'kitchen',
                ],
                [
                    'name' => 'Ravi Patel',
                    'email' => 'ravi.waiter@balaji.example.test',
                    'phone' => '9000000003',
                    'role' => 'waiter',
                ],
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

            foreach (range(1, 10) as $tableNumber) {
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
        });
    }

    private function writeDemoImage(string $path, string $label, string $style, string $accent): void
    {
        $safeLabel = htmlspecialchars($label, ENT_QUOTES | ENT_XML1, 'UTF-8');

        $illustration = match ($style) {
            'grill' => "<g transform=\"rotate(-10 320 185)\"><rect x=\"220\" y=\"178\" width=\"200\" height=\"12\" rx=\"6\" fill=\"#77553a\"/><rect x=\"245\" y=\"146\" width=\"42\" height=\"62\" rx=\"10\" fill=\"{$accent}\"/><rect x=\"299\" y=\"146\" width=\"42\" height=\"62\" rx=\"10\" fill=\"#d5a856\"/><rect x=\"353\" y=\"146\" width=\"42\" height=\"62\" rx=\"10\" fill=\"{$accent}\"/><path d=\"M256 153v45M310 153v45M364 153v45\" stroke=\"#8f452c\" stroke-width=\"5\"/></g>",
            'curry' => "<ellipse cx=\"320\" cy=\"185\" rx=\"93\" ry=\"58\" fill=\"{$accent}\"/><circle cx=\"285\" cy=\"173\" r=\"14\" fill=\"#f2d18a\"/><circle cx=\"345\" cy=\"197\" r=\"16\" fill=\"#f2d18a\"/><circle cx=\"363\" cy=\"163\" r=\"11\" fill=\"#f2d18a\"/><path d=\"M300 205q18-28 37-3q-16 7-37 3M327 157q17-28 33-5q-16 8-33 5\" fill=\"#66854f\"/>",
            'rice' => "<path d=\"M230 201q18-76 90-64q48-53 93 9q48 9 23 67q-20 27-102 28q-84-1-104-40\" fill=\"#f5e8c9\"/><path d=\"M260 170l22 10m18-32l20 12m14 18l21-10m16 27l21-11m-91 35l23-12m43-61l16 10\" stroke=\"{$accent}\" stroke-width=\"8\" stroke-linecap=\"round\"/><circle cx=\"309\" cy=\"192\" r=\"8\" fill=\"#6c8c4e\"/><circle cx=\"370\" cy=\"177\" r=\"7\" fill=\"#b94a36\"/>",
            'bread' => "<g transform=\"rotate(-8 320 185)\"><ellipse cx=\"320\" cy=\"187\" rx=\"105\" ry=\"58\" fill=\"{$accent}\"/><ellipse cx=\"320\" cy=\"176\" rx=\"91\" ry=\"49\" fill=\"#efc982\"/><ellipse cx=\"300\" cy=\"171\" rx=\"12\" ry=\"7\" fill=\"#a96b3d\"/><ellipse cx=\"350\" cy=\"191\" rx=\"10\" ry=\"6\" fill=\"#a96b3d\"/><ellipse cx=\"324\" cy=\"151\" rx=\"8\" ry=\"5\" fill=\"#a96b3d\"/></g>",
            'drink' => "<path d=\"M265 130h110l-15 115q-40 27-80 0z\" fill=\"#e6f4e9\" stroke=\"#7aa58a\" stroke-width=\"7\"/><path d=\"M273 175h94l-7 58q-39 23-76 0z\" fill=\"{$accent}\" opacity=\".8\"/><path d=\"M345 121l29 47\" stroke=\"#b45e42\" stroke-width=\"8\" stroke-linecap=\"round\"/><circle cx=\"298\" cy=\"191\" r=\"10\" fill=\"#fff\" opacity=\".75\"/><circle cx=\"337\" cy=\"215\" r=\"8\" fill=\"#fff\" opacity=\".75\"/>",
            'dessert' => "<ellipse cx=\"320\" cy=\"213\" rx=\"108\" ry=\"40\" fill=\"#e6d3bc\"/><ellipse cx=\"320\" cy=\"190\" rx=\"91\" ry=\"46\" fill=\"{$accent}\"/><circle cx=\"281\" cy=\"180\" r=\"22\" fill=\"#7f3f2d\"/><circle cx=\"324\" cy=\"167\" r=\"23\" fill=\"#87432e\"/><circle cx=\"358\" cy=\"194\" r=\"21\" fill=\"#7f3f2d\"/><path d=\"M280 176q8-11 17-3M322 163q8-11 17-3M356 190q8-11 15-3\" stroke=\"#d7a56c\" stroke-width=\"5\" fill=\"none\"/>",
            default => '',
        };

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 360" role="img" aria-label="{$safeLabel}">
  <defs>
    <linearGradient id="background" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#fbf4e7"/>
      <stop offset="1" stop-color="#e9eee4"/>
    </linearGradient>
    <filter id="shadow" x="-20%" y="-20%" width="140%" height="150%">
      <feDropShadow dx="0" dy="10" stdDeviation="10" flood-color="#3d3528" flood-opacity=".18"/>
    </filter>
  </defs>
  <rect width="640" height="360" rx="26" fill="url(#background)"/>
  <circle cx="570" cy="55" r="115" fill="{$accent}" opacity=".13"/>
  <circle cx="65" cy="300" r="95" fill="{$accent}" opacity=".1"/>
  <ellipse cx="320" cy="183" rx="166" ry="116" fill="#fff" filter="url(#shadow)"/>
  <ellipse cx="320" cy="183" rx="138" ry="91" fill="#f7efdf"/>
  {$illustration}
</svg>
SVG;

        if (!Storage::disk('public')->put($path, $svg)) {
            throw new \RuntimeException("Unable to write demo image: {$path}");
        }
    }
}
