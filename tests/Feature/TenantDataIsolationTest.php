<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\Shop;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class TenantDataIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_data_is_isolated_to_authenticated_shop(): void
    {
        // 1. Create two separate shops
        $shopA = Shop::create(['name' => 'Store Alpha']);
        $shopB = Shop::create(['name' => 'Store Beta']);

        // 2. Create users for each shop
        $userA = User::create([
            'name' => 'Admin Alpha',
            'email' => 'alpha@test.com',
            'password' => bcrypt('password'),
            'shop_id' => $shopA->id,
            'role' => 'admin',
        ]);

        $userB = User::create([
            'name' => 'Admin Beta',
            'email' => 'beta@test.com',
            'password' => bcrypt('password'),
            'shop_id' => $shopB->id,
            'role' => 'admin',
        ]);

        // 3. Act as User A (Store Alpha)
        $this->actingAs($userA);

        // Verify shop_id is automatically assigned upon model creation
        $categoryA = Category::create([
            'name' => 'Beverages',
            'description' => 'Cold drinks',
        ]);

        $productA = Product::create([
            'category_id' => $categoryA->id,
            'name' => 'Americano',
            'sku' => 'AMR001',
            'cost_price' => 10000,
            'price' => 15000,
            'stock' => 50,
        ]);

        $this->assertEquals($shopA->id, $categoryA->shop_id);
        $this->assertEquals($shopA->id, $productA->shop_id);

        // Act as User B (Store Beta)
        $this->actingAs($userB);

        // Create category and product for Store Beta
        $categoryB = Category::create([
            'name' => 'Food',
            'description' => 'Bakery items',
        ]);

        $productB = Product::create([
            'category_id' => $categoryB->id,
            'name' => 'Croissant',
            'sku' => 'CRO001',
            'cost_price' => 12000,
            'price' => 20000,
            'stock' => 20,
        ]);

        $this->assertEquals($shopB->id, $categoryB->shop_id);
        $this->assertEquals($shopB->id, $productB->shop_id);

        // 4. Verify query isolation
        // While logged in as User B, they should only see Store Beta's products
        $this->actingAs($userB);
        $productsForB = Product::all();
        $this->assertCount(1, $productsForB);
        $this->assertEquals('Croissant', $productsForB->first()->name);
        
        // Assert that User B cannot find Product A directly
        $foundProductA = Product::find($productA->id);
        $this->assertNull($foundProductA);

        // Switch back to User A
        $this->actingAs($userA);
        $productsForA = Product::all();
        $this->assertCount(1, $productsForA);
        $this->assertEquals('Americano', $productsForA->first()->name);

        // Assert that User A cannot find Product B directly
        $foundProductB = Product::find($productB->id);
        $this->assertNull($foundProductB);
    }
}
