<?php

namespace Tests\Feature;

use App\Models\Shop;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopSettingsTest extends TestCase
{
    use RefreshDatabase;

    private Shop $shop;
    private User $admin;
    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shop = Shop::create([
            'name' => 'Kopi Shop',
            'status' => 'approved',
            'ppn' => 11,
        ]);

        $this->admin = User::create([
            'name' => 'Owner Admin',
            'email' => 'admin@kopi.com',
            'password' => bcrypt('password'),
            'shop_id' => $this->shop->id,
            'role' => 'admin',
        ]);

        $this->cashier = User::create([
            'name' => 'Staff Cashier',
            'email' => 'cashier@kopi.com',
            'password' => bcrypt('password'),
            'shop_id' => $this->shop->id,
            'role' => 'cashier',
        ]);
    }

    public function test_guest_cannot_access_settings(): void
    {
        $this->get(route('settings.edit'))->assertRedirect(route('login'));
        $this->put(route('settings.update'), ['name' => 'New Name'])->assertRedirect(route('login'));
    }

    public function test_cashier_cannot_access_settings(): void
    {
        $this->actingAs($this->cashier);

        $this->get(route('settings.edit'))->assertStatus(403);
        $this->put(route('settings.update'), [
            'name' => 'New Name',
            'ppn' => 10,
        ])->assertStatus(403);
    }

    public function test_admin_can_access_settings_view(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('settings.edit'));
        $response->assertStatus(200);
        $response->assertSee('Kopi Shop');
        $response->assertSee('value="11"', false);
    }

    public function test_admin_can_update_settings(): void
    {
        $this->actingAs($this->admin);

        $response = $this->put(route('settings.update'), [
            'name' => 'Kopi Shop Mantap',
            'phone' => '08123456789',
            'address' => 'Jalan Kopi No. 5',
            'ppn' => 12,
        ]);

        $response->assertRedirect(route('settings.edit'));
        $response->assertSessionHas('success');

        $this->shop->refresh();
        $this->assertEquals('Kopi Shop Mantap', $this->shop->name);
        $this->assertEquals('08123456789', $this->shop->phone);
        $this->assertEquals('Jalan Kopi No. 5', $this->shop->address);
        $this->assertEquals(12, $this->shop->ppn);
    }

    public function test_settings_validation_ppn_range(): void
    {
        $this->actingAs($this->admin);

        // Under 0% limit
        $response = $this->put(route('settings.update'), [
            'name' => 'Kopi Shop',
            'ppn' => -5,
        ]);
        $response->assertSessionHasErrors('ppn');

        // Over 100% limit
        $response = $this->put(route('settings.update'), [
            'name' => 'Kopi Shop',
            'ppn' => 105,
        ]);
        $response->assertSessionHasErrors('ppn');
    }

    public function test_pos_transaction_uses_shop_ppn_rate(): void
    {
        // 1. Set custom PPN of 10%
        $this->shop->update(['ppn' => 10]);

        // 2. Create a product
        $product = Product::create([
            'shop_id' => $this->shop->id,
            'name' => 'Espresso',
            'sku' => 'ESP-001',
            'price' => 20000,
            'stock' => 50,
        ]);

        // 3. Perform checkout via cashier
        $this->actingAs($this->cashier);

        // Subtotal = 20,000. Discount = 0. Tax = 20,000 * 10% = 2,000. Total = 22,000.
        $response = $this->post(route('pos.checkout'), [
            'cart' => [
                [
                    'id' => $product->id,
                    'quantity' => 1,
                ]
            ],
            'discount' => 0,
            'tax' => 2000,
            'payment_amount' => 25000,
            'customer_name' => 'John Doe',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // 4. Verify transaction in DB has correct ppn_rate snapshot stored
        $transaction = Transaction::where('customer_name', 'John Doe')->first();
        $this->assertNotNull($transaction);
        $this->assertEquals(2000, $transaction->tax);
        $this->assertEquals(22000, $transaction->total);
        $this->assertEquals(10, $transaction->ppn_rate); // Dynamic PPN applied correctly!
    }
}
