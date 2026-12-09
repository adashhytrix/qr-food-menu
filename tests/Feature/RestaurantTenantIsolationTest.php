<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Restaurant;
use App\Models\Staff;
use App\Models\Subscription;
use App\Models\User;
use Database\Seeders\BalaJiDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RestaurantTenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_bala_ji_demo_seeder_is_repeatable(): void
    {
        Storage::fake('public');

        $restaurant = Restaurant::create([
            'name' => 'bala ji',
            'slug' => 'bala-ji-demo',
            'status' => true,
        ]);

        $this->seed(BalaJiDemoSeeder::class);
        $this->seed(BalaJiDemoSeeder::class);

        $this->assertSame('Bala Ji', $restaurant->fresh()->name);
        $this->assertSame(6, $restaurant->categories()->count());
        $this->assertSame(14, $restaurant->products()->count());
        $this->assertSame(2, $restaurant->staff()->count());

        foreach ($restaurant->categories()->get() as $category) {
            $this->assertNotEmpty($category->image);
            Storage::disk('public')->assertExists($category->image);
        }

        foreach ($restaurant->products()->get() as $product) {
            $this->assertNotEmpty($product->image);
            Storage::disk('public')->assertExists($product->image);
        }

        $this->assertDatabaseHas('products', [
            'restaurant_id' => $restaurant->id,
            'name' => 'Chicken Biryani',
            'food_type' => 'non_veg',
        ]);
        $this->assertDatabaseHas('staff', [
            'restaurant_id' => $restaurant->id,
            'email' => 'amit.manager@balaji.example.test',
            'role' => 'manager',
        ]);

        $category = $restaurant->categories()->firstOrFail();
        $this->get(route('menu.index', ['slug' => $restaurant->slug]))
            ->assertOk()
            ->assertSee('category-image')
            ->assertSee('storage/'.$category->image);
    }

    public function test_restaurant_registration_creates_an_owner_and_trial(): void
    {
        $freePlan = $this->createPlan('free', ['Digital Menu']);
        $token = str_repeat('b', 40);

        $this->withSession(['_token' => $token])
            ->post(route('restaurant.register.store'), [
                '_token' => $token,
                'restaurant_name' => 'New Restaurant',
                'owner_name' => 'Restaurant Owner',
                'email' => 'new-owner@example.test',
                'phone' => '5551234567',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $owner = User::where('email', 'new-owner@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($owner, 'web');
        $this->assertDatabaseHas('restaurants', [
            'id' => $owner->restaurant_id,
            'name' => 'New Restaurant',
        ]);
        $this->assertDatabaseHas('subscriptions', [
            'restaurant_id' => $owner->restaurant_id,
            'plan_id' => $freePlan->id,
            'status' => 'trial',
        ]);
    }

    public function test_owner_admin_routes_are_scoped_to_their_restaurant(): void
    {
        [$restaurant, $owner] = $this->createOwner('first');
        [$otherRestaurant] = $this->createOwner('second');

        $restaurant->categories()->create([
            'name' => 'First Category',
            'slug' => 'first-category',
            'status' => true,
        ]);
        $otherCategory = $otherRestaurant->categories()->create([
            'name' => 'Second Category',
            'slug' => 'second-category',
            'status' => true,
        ]);

        $this->actingAs($owner, 'web')
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('First Category')
            ->assertDontSee('Second Category');

        $this->get(route('admin.categories.edit', $otherCategory))
            ->assertNotFound();

        $this->get("/admin/categories/{$otherCategory->id}")
            ->assertStatus(405);
    }

    public function test_non_owner_web_users_cannot_access_restaurant_admin(): void
    {
        [$restaurant] = $this->createOwner('staff-owner');
        $user = User::factory()->create([
            'restaurant_id' => $restaurant->id,
            'role' => 'staff',
            'status' => true,
        ]);

        $this->actingAs($user, 'web')
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }

    public function test_owner_dashboard_uses_only_their_restaurants_data(): void
    {
        [$firstRestaurant] = $this->createOwner('dashboard-first');
        [$restaurant, $owner] = $this->createOwner('dashboard-second');

        $firstRestaurant->orders()->create([
            'order_number' => 'FIRST-ORDER',
            'total' => 999,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);
        $restaurant->orders()->create([
            'order_number' => 'SECOND-ORDER',
            'total' => 125,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        $this->actingAs($owner, 'web')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('₹125.00')
            ->assertDontSee('₹999.00')
            ->assertSee('SECOND-ORDER')
            ->assertDontSee('FIRST-ORDER');
    }

    public function test_product_pagination_uses_bootstrap_and_shows_the_next_page(): void
    {
        [$restaurant, $owner] = $this->createOwner('product-pagination');
        $category = $restaurant->categories()->create([
            'name' => 'Pagination Category',
            'slug' => 'pagination-category',
            'status' => true,
        ]);

        foreach (range(1, 11) as $number) {
            $restaurant->products()->create([
                'category_id' => $category->id,
                'name' => "Pagination Product {$number}",
                'slug' => "pagination-product-{$number}",
                'price' => 10,
            ]);
        }

        $pageOne = $this->actingAs($owner, 'web')
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('class="pagination"', false)
            ->assertSee('page=2');

        $pageOneProducts = $pageOne->viewData('products');
        $this->assertSame(10, $pageOneProducts->count());
        $this->assertSame('Pagination Product 1', $pageOneProducts->first()->name);

        $pageTwo = $this->get(route('admin.products.index', ['page' => 2]))
            ->assertOk();
        $pageTwoProducts = $pageTwo->viewData('products');

        $this->assertSame(1, $pageTwoProducts->count());
        $this->assertSame(11, $pageTwoProducts->firstItem());
        $this->assertNotContains($pageTwoProducts->first()->id, $pageOneProducts->modelKeys());
    }

    public function test_owner_can_sign_in_to_the_admin_workspace(): void
    {
        [, $owner] = $this->createOwner('login');
        $token = str_repeat('a', 40);

        $this->withSession(['_token' => $token])
            ->post(route('admin.login'), [
            '_token' => $token,
            'email' => $owner->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($owner, 'web');
    }

    public function test_owner_can_update_their_restaurant_branding(): void
    {
        Storage::fake('public');
        [$restaurant, $owner] = $this->createOwner('brand-owner');
        [$otherRestaurant] = $this->createOwner('other-brand');

        $this->actingAs($owner, 'web')
            ->get(route('admin.profile.index'))
            ->assertOk()
            ->assertSee('Restaurant logo')
            ->assertSee('Brand-owner');

        $this->put(route('admin.profile.update'), [
            'name' => 'Updated Restaurant Name',
            'phone' => '5551234567',
            'address' => '12 Main Street',
            'logo' => UploadedFile::fake()->image('restaurant-logo.png'),
        ])
            ->assertRedirect(route('admin.profile.index'));

        $restaurant->refresh();
        $this->assertSame('Updated Restaurant Name', $restaurant->name);
        $this->assertSame('5551234567', $restaurant->phone);
        $this->assertSame('12 Main Street', $restaurant->address);
        $this->assertNotEmpty($restaurant->logo);
        Storage::disk('public')->assertExists($restaurant->logo);

        $this->actingAs($owner->fresh(), 'web')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Updated Restaurant Name')
            ->assertSee('storage/'.$restaurant->logo);

        $this->assertSame('Other-brand', $otherRestaurant->fresh()->name);

        $logoPath = $restaurant->logo;
        $this->put(route('admin.profile.update'), [
            'name' => $restaurant->name,
            'phone' => $restaurant->phone,
            'address' => $restaurant->address,
            'remove_logo' => '1',
        ])->assertRedirect(route('admin.profile.index'));

        $this->assertNull($restaurant->fresh()->logo);
        Storage::disk('public')->assertMissing($logoPath);
    }

    public function test_feature_access_uses_the_authenticated_restaurants_plan(): void
    {
        [$firstRestaurant] = $this->createOwner('first-plan');
        [$restaurant, $owner] = $this->createOwner('second-plan');

        $withoutKitchen = $this->createPlan('first-plan', []);
        $withKitchen = $this->createPlan('second-plan', ['Kitchen Display']);

        $this->subscribe($firstRestaurant, $withoutKitchen);
        $this->subscribe($restaurant, $withKitchen);

        $this->actingAs($owner, 'web')
            ->get(route('admin.kitchen.index'))
            ->assertOk();

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.kitchen.index'))
            ->assertDontSee(route('admin.reports.index'));
    }

    public function test_staff_kitchen_requires_their_restaurants_feature(): void
    {
        [$restaurant] = $this->createOwner('staff-plan');
        $plan = $this->createPlan('staff-plan', []);
        $this->subscribe($restaurant, $plan);

        $staff = Staff::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Kitchen Staff',
            'email' => 'kitchen@example.test',
            'password' => 'password',
            'role' => 'kitchen',
            'status' => true,
        ]);

        $this->actingAs($staff, 'staff')
            ->get(route('staff.kitchen'))
            ->assertForbidden();

        $plan->update(['features' => ['Kitchen Display']]);

        $this->get(route('staff.kitchen'))
            ->assertOk();
    }

    private function createOwner(string $slug): array
    {
        $restaurant = Restaurant::create([
            'name' => ucfirst($slug),
            'slug' => $slug,
            'status' => true,
        ]);

        $owner = User::factory()->create([
            'restaurant_id' => $restaurant->id,
            'role' => 'owner',
            'status' => true,
        ]);

        return [$restaurant, $owner];
    }

    private function createPlan(string $slug, array $features): Plan
    {
        return Plan::create([
            'name' => ucfirst($slug),
            'slug' => $slug,
            'monthly_price' => 0,
            'yearly_price' => 0,
            'max_products' => 10,
            'max_tables' => 10,
            'max_staff' => 10,
            'features' => $features,
            'is_active' => true,
        ]);
    }

    private function subscribe(Restaurant $restaurant, Plan $plan): void
    {
        Subscription::create([
            'restaurant_id' => $restaurant->id,
            'plan_id' => $plan->id,
            'billing_cycle' => 'monthly',
            'amount' => 0,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
            'status' => 'active',
        ]);
    }
}
