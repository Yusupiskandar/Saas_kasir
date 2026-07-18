<?php

namespace Tests\Feature;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopApprovalTest extends TestCase
{
    use RefreshDatabase;

    private User $superadmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superadmin = User::create([
            'name' => 'Superadmin',
            'email' => 'superadmin@test.com',
            'password' => bcrypt('password'),
            'shop_id' => null,
            'role' => 'superadmin',
        ]);
    }

    public function test_new_shop_registration_sets_pending_status_and_redirects_to_login(): void
    {
        $response = $this->post(route('register'), [
            'shop_name' => 'Pending Shop',
            'name' => 'Pending Owner',
            'email' => 'pending@shop.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        // Assert shop status is pending in DB
        $shop = Shop::where('name', 'Pending Shop')->first();
        $this->assertNotNull($shop);
        $this->assertEquals('pending', $shop->status);

        // Assert user is guest (not logged in)
        $this->assertGuest();
    }

    public function test_login_fails_for_pending_shop(): void
    {
        // 1. Create a shop with pending status
        $shop = Shop::create([
            'name' => 'Pending Shop',
            'status' => 'pending',
        ]);

        $user = User::create([
            'name' => 'Pending Admin',
            'email' => 'admin@pending.com',
            'password' => bcrypt('password'),
            'shop_id' => $shop->id,
            'role' => 'admin',
        ]);

        // 2. Attempt login
        $response = $this->post(route('login'), [
            'email' => 'admin@pending.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_fails_for_rejected_shop(): void
    {
        // 1. Create a shop with rejected status
        $shop = Shop::create([
            'name' => 'Rejected Shop',
            'status' => 'rejected',
        ]);

        $user = User::create([
            'name' => 'Rejected Admin',
            'email' => 'admin@rejected.com',
            'password' => bcrypt('password'),
            'shop_id' => $shop->id,
            'role' => 'admin',
        ]);

        // 2. Attempt login
        $response = $this->post(route('login'), [
            'email' => 'admin@rejected.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_succeeds_for_approved_shop(): void
    {
        // 1. Create a shop with approved status
        $shop = Shop::create([
            'name' => 'Approved Shop',
            'status' => 'approved',
        ]);

        $user = User::create([
            'name' => 'Approved Admin',
            'email' => 'admin@approved.com',
            'password' => bcrypt('password'),
            'shop_id' => $shop->id,
            'role' => 'admin',
        ]);

        // 2. Attempt login
        $response = $this->post(route('login'), [
            'email' => 'admin@approved.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_superadmin_can_approve_shop(): void
    {
        // 1. Create a pending shop
        $shop = Shop::create([
            'name' => 'Pending Shop',
            'status' => 'pending',
        ]);

        // 2. Approve via superadmin
        $this->actingAs($this->superadmin);
        $response = $this->post(route('superadmin.shops.approve', $shop->id));

        $response->assertRedirect(route('superadmin.shops'));
        $this->assertEquals('approved', $shop->refresh()->status);
    }

    public function test_superadmin_can_reject_shop(): void
    {
        // 1. Create a pending shop
        $shop = Shop::create([
            'name' => 'Pending Shop',
            'status' => 'pending',
        ]);

        // 2. Reject via superadmin
        $this->actingAs($this->superadmin);
        $response = $this->post(route('superadmin.shops.reject', $shop->id));

        $response->assertRedirect(route('superadmin.shops'));
        $this->assertEquals('rejected', $shop->refresh()->status);
    }
}
