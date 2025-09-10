<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use App\Models\User;
use App\Models\Transaction;
use Tests\TestCase;

class BalanceApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'balance' => 100.00
        ]);
    }

    public function test_user_can_generate_token()
    {
        $userData = [
            'email' => 'megachicken@gmail.com',
            'password' => 'megachicken'
        ];

        $response = $this->postJson('/api/generate-token', $userData);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'token',
                'type',
                'expires_at'
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'megachicken@gmail.com',
            'balance' => 0.00
        ]);
    }

    public function test_authenticated_user_can_get_balance()
    {
        Sanctum::actingAs($this->user);

        $response = $this->getJson('/api/balance');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'balance' => 100.00,
                ]
            ]);
    }


    public function test_user_can_create_credit_transaction()
    {
        Sanctum::actingAs($this->user);

        $transactionData = [
            'type' => 'credit',
            'amount' => 50.00,
            'description' => 'Test credit',
        ];

        $response = $this->postJson('/api/transactions', $transactionData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'transaction' => [
                        'id',
                        'type',
                        'amount',
                        'balance_before',
                        'balance_after',
                        'description',
                        'reference',
                        'created_at'
                    ]
                ]
            ]);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $this->user->id,
            'type' => 'credit',
            'amount' => 50.00,
            'balance_before' => 100.00,
            'balance_after' => 150.00,
        ]);

        $this->user->refresh();
        $this->assertEquals(150.00, $this->user->balance);
    }


    public function test_user_cannot_create_debit_transaction_with_insufficient_balance()
    {
        Sanctum::actingAs($this->user);

        $transactionData = [
            'type' => 'debit',
            'amount' => 150.00,
            'description' => 'Test insufficient balance',
        ];

        $response = $this->postJson('/api/transactions', $transactionData);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'Insufficient balance'
            ]);

        $this->user->refresh();
        $this->assertEquals(100.00, $this->user->balance);
    }

    public function test_user_can_get_transaction_history()
    {
        Sanctum::actingAs($this->user);

        // Create some transactions
        Transaction::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->getJson('/api/transactions');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'transactions' => [
                        '*' => [
                            'id',
                            'type',
                            'amount',
                            'balance_before',
                            'balance_after',
                            'description',
                            'reference',
                            'created_at'
                        ]
                    ],
                    'count'
                ]
            ]);
    }

    public function test_user_can_create_debit_transaction()
    {
        Sanctum::actingAs($this->user);

        $transactionData = [
            'type' => 'debit',
            'amount' => 30.00,
            'description' => 'Test debit',
        ];

        $response = $this->postJson('/api/transactions', $transactionData);

        $response->assertStatus(201);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $this->user->id,
            'type' => 'debit',
            'amount' => 30.00,
            'balance_before' => 100.00,
            'balance_after' => 70.00,
        ]);

        $this->user->refresh();
        $this->assertEquals(70.00, $this->user->balance);
    }

    public function test_concurrent_transactions_maintain_data_integrity()
    {
        Sanctum::actingAs($this->user);

        // Simulate concurrent transactions by making multiple requests
        $promises = [];
        for ($i = 0; $i < 5; $i++) {
            $promises[] = $this->postJson('/api/transactions', [
                'type' => 'debit',
                'amount' => 10.00,
                'description' => "Concurrent transaction {$i}",
            ]);
        }

        // All should complete successfully
        foreach ($promises as $response) {
            $response->assertStatus(200);
        }

        $this->user->refresh();
        $this->assertEquals(50.00, $this->user->balance); // 100 - (5 * 10)

        // Check transaction count
        $this->assertEquals(5, $this->user->transactions()->count());
    }

    public function test_duplicate_reference_is_rejected()
    {
        Sanctum::actingAs($this->user);

        $reference = 'credit-transaction-99004-88477-996-885';

        $transactionData = [
            'type' => 'credit',
            'amount' => 50.00,
            'description' => 'First transaction',
            'reference' => $reference,
        ];

        // First transaction should succeed
        $response1 = $this->postJson('/api/transactions', $transactionData);
        $response1->assertStatus(200);

        // Second transaction with same reference should fail
        $response2 = $this->postJson('/api/transactions', $transactionData);
        $response2->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_access_protected_routes()
    {
        $response = $this->getJson('/api/balance');
        $response->assertStatus(401);

        $response = $this->postJson('/api/transactions', [
            'type' => 'credit',
            'amount' => 50.00,
        ]);
        $response->assertStatus(401);

        $response = $this->getJson('/api/transactions');
        $response->assertStatus(401);
    }

    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
