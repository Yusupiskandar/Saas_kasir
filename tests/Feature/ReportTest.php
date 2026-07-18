<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Shop;
use App\Models\User;
use App\Models\Transaction;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $userA;
    private User $userB;
    private Shop $shopA;
    private Shop $shopB;
    private Transaction $transactionA;
    private Transaction $transactionB;

    protected function setUp(): void
    {
        parent::setUp();

        // Create Shops
        $this->shopA = Shop::create(['name' => 'Shop Alpha']);
        $this->shopB = Shop::create(['name' => 'Shop Beta']);

        // Create Users
        $this->userA = User::create([
            'name' => 'User Alpha',
            'email' => 'alpha@shop.com',
            'password' => bcrypt('password'),
            'shop_id' => $this->shopA->id,
            'role' => 'admin',
        ]);

        $this->userB = User::create([
            'name' => 'User Beta',
            'email' => 'beta@shop.com',
            'password' => bcrypt('password'),
            'shop_id' => $this->shopB->id,
            'role' => 'admin',
        ]);

        // Create Transaction A under Shop A
        $this->actingAs($this->userA);
        $this->transactionA = Transaction::create([
            'user_id' => $this->userA->id,
            'invoice_number' => 'INV-SHOPA-001',
            'subtotal' => 10000,
            'discount' => 0,
            'tax' => 1100,
            'total' => 11100,
            'payment_amount' => 12000,
            'change_amount' => 900,
            'customer_name' => 'Customer Alpha',
            'profit' => 4000,
        ]);

        // Create Transaction B under Shop B
        $this->actingAs($this->userB);
        $this->transactionB = Transaction::create([
            'user_id' => $this->userB->id,
            'invoice_number' => 'INV-SHOPB-001',
            'subtotal' => 20000,
            'discount' => 2000,
            'tax' => 1980,
            'total' => 19980,
            'payment_amount' => 20000,
            'change_amount' => 20,
            'customer_name' => 'Customer Beta',
            'profit' => 8000,
        ]);

        auth()->logout();
    }

    public function test_guests_cannot_access_reports_index(): void
    {
        $response = $this->get(route('reports.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_access_own_reports_index(): void
    {
        $response = $this->actingAs($this->userA)->get(route('reports.index'));
        $response->assertStatus(200);
        $response->assertSee('INV-SHOPA-001');
        $response->assertSee('Customer Alpha');
        $response->assertSee('Total Keuntungan');
        $response->assertSee('Rp 4.000');
        $response->assertDontSee('INV-SHOPB-001'); // Isolation check
    }

    public function test_user_can_filter_reports(): void
    {
        // Filter search by invoice
        $response = $this->actingAs($this->userA)->get(route('reports.index', ['search' => 'SHOPA']));
        $response->assertStatus(200);
        $response->assertSee('INV-SHOPA-001');

        // Filter search that returns no result
        $responseNoResult = $this->actingAs($this->userA)->get(route('reports.index', ['search' => 'NONEXISTENT']));
        $responseNoResult->assertStatus(200);
        $responseNoResult->assertDontSee('INV-SHOPA-001');
    }

    public function test_user_can_view_own_transaction_details_json(): void
    {
        $response = $this->actingAs($this->userA)->get(route('reports.show', $this->transactionA->id));
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'transaction' => [
                'id' => $this->transactionA->id,
                'invoice_number' => 'INV-SHOPA-001',
            ]
        ]);
    }

    public function test_user_cannot_view_other_shop_transaction_details_json(): void
    {
        // Act as User A, try to view Transaction B (under Shop B)
        $response = $this->actingAs($this->userA)->get(route('reports.show', $this->transactionB->id));
        $response->assertStatus(404); // Scoped out entirely by TenantScope!
    }

    public function test_user_can_view_own_print_receipt(): void
    {
        $response = $this->actingAs($this->userA)->get(route('reports.print', $this->transactionA->id));
        $response->assertStatus(200);
        $response->assertSee('INV-SHOPA-001');
        $response->assertSee('Shop Alpha');
    }

    public function test_user_cannot_view_other_shop_print_receipt(): void
    {
        // Act as User A, try to access print page for Transaction B (under Shop B)
        $response = $this->actingAs($this->userA)->get(route('reports.print', $this->transactionB->id));
        $response->assertStatus(404); // Scoped out entirely by TenantScope!
    }

    public function test_guests_cannot_export_reports(): void
    {
        $response = $this->get(route('reports.export'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_export_own_reports_csv(): void
    {
        $response = $this->actingAs($this->userA)->get(route('reports.export'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        
        $content = $response->streamedContent();

        // Should see headers
        $this->assertStringContainsString('No. Invoice', $content);
        $this->assertStringContainsString('Total Akhir', $content);
        $this->assertStringContainsString('Keuntungan', $content);

        // Tenant A should see their own transaction
        $this->assertStringContainsString('INV-SHOPA-001', $content);
        $this->assertStringContainsString('Customer Alpha', $content);

        // Tenant A should NOT see Tenant B's transaction (isolation check)
        $this->assertStringNotContainsString('INV-SHOPB-001', $content);
        $this->assertStringNotContainsString('Customer Beta', $content);

        // Sum footer check (semicolons are used as delimiter for excel compatibility)
        $this->assertStringContainsString('"Total Akhir";11100', $content);
        $this->assertStringContainsString('"Total Keuntungan";4000', $content);
    }
}
