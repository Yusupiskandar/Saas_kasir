<?php

namespace Tests\Feature;

use App\Models\Shop;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperadminTest extends TestCase
{
    use RefreshDatabase;

    private User $superadmin;
    private User $shopAdmin;
    private Shop $shop;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a default shop & admin
        $this->shop = Shop::create(['name' => 'Shop Test']);
        
        $this->shopAdmin = User::create([
            'name' => 'Shop Admin',
            'email' => 'admin@shop.com',
            'password' => bcrypt('password'),
            'shop_id' => $this->shop->id,
            'role' => 'admin',
        ]);

        // Create a superadmin
        $this->superadmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@test.com',
            'password' => bcrypt('password'),
            'shop_id' => null,
            'role' => 'superadmin',
        ]);
    }

    public function test_guests_cannot_access_superadmin_pages(): void
    {
        $this->get(route('superadmin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('superadmin.shops'))->assertRedirect(route('login'));
        $this->get(route('superadmin.users'))->assertRedirect(route('login'));
    }

    public function test_standard_shop_admins_cannot_access_superadmin_pages(): void
    {
        $this->actingAs($this->shopAdmin);

        $this->get(route('superadmin.dashboard'))->assertStatus(403);
        $this->get(route('superadmin.shops'))->assertStatus(403);
        $this->get(route('superadmin.users'))->assertStatus(403);
    }

    public function test_superadmin_can_access_superadmin_pages(): void
    {
        $this->actingAs($this->superadmin);

        $this->get(route('superadmin.dashboard'))->assertStatus(200)->assertSee('Dashboard Superadmin');
        $this->get(route('superadmin.shops'))->assertStatus(200)->assertSee('Shop Test');
        $this->get(route('superadmin.users'))->assertStatus(200)->assertSee('superadmin@test.com');
    }

    public function test_superadmin_can_delete_shop_and_triggers_cascade_deletes(): void
    {
        // Act as Shop Admin to bypass Creating trigger scope assignments if needed
        $this->actingAs($this->shopAdmin);

        // 1. Create categories, products, transactions, and users inside the shop
        $category = Category::create([
            'name' => 'Beverages',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Espresso',
            'sku' => 'ESP001',
            'cost_price' => 5000,
            'price' => 12000,
            'stock' => 10,
        ]);

        $transaction = Transaction::create([
            'user_id' => $this->shopAdmin->id,
            'invoice_number' => 'INV-TEST-01',
            'subtotal' => 12000,
            'discount' => 0,
            'tax' => 1320,
            'total' => 13320,
            'payment_amount' => 15000,
            'change_amount' => 1680,
        ]);

        // Assert database has them
        $this->assertDatabaseHas('shops', ['id' => $this->shop->id]);
        $this->assertDatabaseHas('users', ['id' => $this->shopAdmin->id]);
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertDatabaseHas('transactions', ['id' => $transaction->id]);

        // 2. Perform delete as Superadmin
        $this->actingAs($this->superadmin);
        $response = $this->delete(route('superadmin.shops.destroy', $this->shop->id));

        $response->assertRedirect(route('superadmin.shops'));
        
        // 3. Verify all related data is cascade deleted
        $this->assertDatabaseMissing('shops', ['id' => $this->shop->id]);
        $this->assertDatabaseMissing('users', ['id' => $this->shopAdmin->id]);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
    }

    public function test_superadmin_can_filter_dashboard_by_shop(): void
    {
        // 1. Create a second shop and standard admin
        $shop2 = Shop::create(['name' => 'Shop Second']);
        
        $shopAdmin2 = User::create([
            'name' => 'Shop Admin 2',
            'email' => 'admin2@shop.com',
            'password' => bcrypt('password'),
            'shop_id' => $shop2->id,
            'role' => 'admin',
        ]);

        // 2. Create transactions for shop 1
        $this->actingAs($this->shopAdmin);
        Transaction::create([
            'user_id' => $this->shopAdmin->id,
            'invoice_number' => 'INV-SHOP1',
            'subtotal' => 10000,
            'discount' => 0,
            'tax' => 1100,
            'total' => 11100,
            'payment_amount' => 12000,
            'change_amount' => 900,
        ]);

        // 3. Create transactions for shop 2
        $this->actingAs($shopAdmin2);
        Transaction::create([
            'user_id' => $shopAdmin2->id,
            'invoice_number' => 'INV-SHOP2',
            'subtotal' => 20000,
            'discount' => 0,
            'tax' => 2200,
            'total' => 22200,
            'payment_amount' => 25000,
            'change_amount' => 2800,
        ]);

        // 4. Act as superadmin and visit dashboard
        $this->actingAs($this->superadmin);

        // Access dashboard without filters (should show global statistics)
        $responseGlobal = $this->get(route('superadmin.dashboard'));
        $responseGlobal->assertStatus(200);
        $responseGlobal->assertSee('INV-SHOP1');
        $responseGlobal->assertSee('INV-SHOP2');
        $responseGlobal->assertSee('33.300'); 

        // Access dashboard filtering by Shop 1
        $responseShop1 = $this->get(route('superadmin.dashboard', ['shop_id' => $this->shop->id]));
        $responseShop1->assertStatus(200);
        $responseShop1->assertSee('INV-SHOP1');
        $responseShop1->assertDontSee('INV-SHOP2');
        $responseShop1->assertSee('11.100'); 
        $responseShop1->assertDontSee('33.300');

        // Access dashboard filtering by Shop 2
        $responseShop2 = $this->get(route('superadmin.dashboard', ['shop_id' => $shop2->id]));
        $responseShop2->assertStatus(200);
        $responseShop2->assertSee('INV-SHOP2');
        $responseShop2->assertDontSee('INV-SHOP1');
        $responseShop2->assertSee('22.200'); 
        $responseShop2->assertDontSee('33.300');
    }
}
