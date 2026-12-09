<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\RestaurantTable;
use App\Models\UpiPaymentSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UpiOrderPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_configure_upi_for_only_their_restaurant(): void
    {
        Storage::fake('public');
        [$restaurant, $owner] = $this->createOwner('upi-owner');
        [$otherRestaurant] = $this->createOwner('other-upi');

        $this->actingAs($owner, 'web')
            ->put(route('admin.payments.settings'), [
                'upi_id' => 'balaji@okaxis',
                'upi_qr' => UploadedFile::fake()->image('merchant-qr.png'),
            ])
            ->assertRedirect(route('admin.payments.index'));

        $restaurant->refresh();
        $this->assertSame('balaji@okaxis', $restaurant->upi_id);
        $this->assertNotEmpty($restaurant->upi_qr_code);
        Storage::disk('public')->assertExists($restaurant->upi_qr_code);
        $this->assertNull($otherRestaurant->fresh()->upi_id);

        $this->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('UPI payment settings')
            ->assertSee('balaji@okaxis');
    }

    public function test_owner_can_print_a_branded_itemized_payment_receipt(): void
    {
        [$restaurant, $owner] = $this->createOwner('receipt-owner');
        $restaurant->update([
            'address' => '12 Main Street',
            'phone' => '9000000000',
        ]);
        $order = $restaurant->orders()->create([
            'order_number' => 'RECEIPT-ORDER-001',
            'customer_name' => 'Receipt Customer',
            'customer_phone' => '9000000001',
            'subtotal' => 300,
            'tax' => 15,
            'total' => 315,
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);
        $order->items()->create([
            'product_name' => 'Paneer Tikka',
            'price' => 150,
            'quantity' => 2,
            'total' => 300,
        ]);
        $payment = Payment::create([
            'restaurant_id' => $restaurant->id,
            'order_id' => $order->id,
            'payment_method' => 'upi',
            'amount' => 315,
            'reference' => 'UTR123456789',
            'paid_at' => now(),
        ]);

        $this->actingAs($owner, 'web')
            ->get(route('admin.payments.show', $payment))
            ->assertOk()
            ->assertSee('12 Main Street')
            ->assertSee('Paneer Tikka')
            ->assertSee('Receipt Customer')
            ->assertSee('UTR123456789')
            ->assertSee('₹315.00')
            ->assertSee('#payment-receipt')
            ->assertSee('@media print', false)
            ->assertSee('.sidebar', false);
    }

    public function test_customer_can_submit_upi_reference_for_admin_verification(): void
    {
        [$restaurant, $owner] = $this->createOwner('upi-order');
        $restaurant->update(['upi_id' => 'balaji@okaxis']);

        $category = Category::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Meals',
            'slug' => 'meals',
            'status' => true,
        ]);
        $product = Product::create([
            'restaurant_id' => $restaurant->id,
            'category_id' => $category->id,
            'name' => 'Veg Thali',
            'slug' => 'veg-thali',
            'price' => 180,
            'food_type' => 'veg',
            'is_available' => true,
        ]);
        $table = RestaurantTable::create([
            'restaurant_id' => $restaurant->id,
            'table_number' => 'T1',
            'qr_token' => 'upi-table-token',
            'status' => true,
        ]);
        $cartKey = "qr_cart_{$restaurant->id}_{$table->id}";

        $this->withSession([$cartKey => [$product->id => 2]])
            ->get(route('menu.order.cart', [
                'slug' => $restaurant->slug,
                'token' => $table->qr_token,
            ]))
            ->assertOk()
            ->assertSee('Pay with UPI')
            ->assertSee('balaji@okaxis');

        $this->withSession([$cartKey => [$product->id => 2]])
            ->post(route('menu.order.checkout', [
                'slug' => $restaurant->slug,
                'token' => $table->qr_token,
            ]), [
                'payment_method' => 'upi',
                'customer_name' => 'Menu Guest',
                'customer_phone' => '9000000000',
            ])
            ->assertRedirect();

        $order = Order::query()->where('restaurant_id', $restaurant->id)->firstOrFail();
        $this->assertSame('upi', $order->payment_method);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame(360.0, (float) $order->total);

        $successUrl = route('menu.order.success', [
            'slug' => $restaurant->slug,
            'order' => $order->order_number,
        ]);
        $this->get($successUrl)
            ->assertOk()
            ->assertSee('Complete your UPI payment')
            ->assertSee('balaji@okaxis')
            ->assertSee('₹360.00');

        $this->from($successUrl)
            ->post(route('menu.order.upi-reference', [
                'slug' => $restaurant->slug,
                'order' => $order->order_number,
            ]), [
                'reference' => '123456789012',
            ])
            ->assertRedirect($successUrl);

        $this->assertDatabaseHas('upi_payment_submissions', [
            'restaurant_id' => $restaurant->id,
            'order_id' => $order->id,
            'reference' => '123456789012',
            'status' => 'pending',
        ]);
        $this->assertDatabaseMissing('payments', ['order_id' => $order->id]);

        $submission = $order->upiPaymentSubmission;
        $this->actingAs($owner, 'web')
            ->post(route('admin.payments.upi.reject', $submission->id), [
                'review_notes' => 'Reference could not be verified.',
            ])
            ->assertRedirect(route('admin.payments.index'));

        $this->assertSame('rejected', $submission->fresh()->status);
        $this->get($successUrl)
            ->assertOk()
            ->assertSee('Reference could not be verified.');

        $this->from($successUrl)
            ->post(route('menu.order.upi-reference', [
                'slug' => $restaurant->slug,
                'order' => $order->order_number,
            ]), [
                'reference' => '987654321098',
            ])
            ->assertRedirect($successUrl);

        $this->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('987654321098');

        $this->post(route('admin.payments.upi.approve', $submission->id))
            ->assertRedirect(route('admin.payments.index'));

        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertDatabaseHas('payments', [
            'restaurant_id' => $restaurant->id,
            'order_id' => $order->id,
            'payment_method' => 'upi',
            'amount' => 360,
            'reference' => '987654321098',
        ]);
        $this->assertDatabaseHas('upi_payment_submissions', [
            'order_id' => $order->id,
            'status' => 'approved',
        ]);
    }

    public function test_owner_cannot_review_another_restaurants_upi_submission(): void
    {
        [$restaurant, $owner] = $this->createOwner('upi-review-owner');
        [$otherRestaurant] = $this->createOwner('upi-review-other');
        $order = $otherRestaurant->orders()->create([
            'order_number' => 'UPI-OTHER-ORDER',
            'total' => 100,
            'payment_method' => 'upi',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
        $submission = UpiPaymentSubmission::create([
            'restaurant_id' => $otherRestaurant->id,
            'order_id' => $order->id,
            'reference' => '998877665544',
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        $this->actingAs($owner, 'web')
            ->post(route('admin.payments.upi.approve', $submission->id))
            ->assertNotFound();

        $this->assertSame('pending', $submission->fresh()->status);
        $this->assertSame('pending', $order->fresh()->payment_status);
    }

    public function test_cancelling_order_closes_its_pending_upi_submission(): void
    {
        [$restaurant, $owner] = $this->createOwner('upi-cancel');
        $order = $restaurant->orders()->create([
            'order_number' => 'UPI-CANCEL-ORDER',
            'total' => 100,
            'payment_method' => 'upi',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);
        $submission = UpiPaymentSubmission::create([
            'restaurant_id' => $restaurant->id,
            'order_id' => $order->id,
            'reference' => '998877665544',
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        $this->actingAs($owner, 'web')
            ->patch(route('admin.orders.status', $order->id), [
                'status' => 'cancelled',
            ])
            ->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame('rejected', $submission->fresh()->status);
        $this->assertSame('Order was cancelled.', $submission->fresh()->review_notes);
    }

    public function test_upi_checkout_is_rejected_when_restaurant_has_no_upi_id(): void
    {
        [$restaurant] = $this->createOwner('upi-disabled');
        $category = Category::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Meals',
            'slug' => 'meals',
            'status' => true,
        ]);
        $product = Product::create([
            'restaurant_id' => $restaurant->id,
            'category_id' => $category->id,
            'name' => 'Veg Thali',
            'slug' => 'veg-thali',
            'price' => 180,
            'food_type' => 'veg',
            'is_available' => true,
        ]);
        $table = RestaurantTable::create([
            'restaurant_id' => $restaurant->id,
            'table_number' => 'T1',
            'qr_token' => 'upi-disabled-token',
            'status' => true,
        ]);

        $this->withSession(["qr_cart_{$restaurant->id}_{$table->id}" => [$product->id => 1]])
            ->post(route('menu.order.checkout', [
                'slug' => $restaurant->slug,
                'token' => $table->qr_token,
            ]), ['payment_method' => 'upi'])
            ->assertSessionHasErrors('payment_method');

        $this->assertSame(0, $restaurant->orders()->count());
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
}
