<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\ApiToken;
use App\Models\Category;
use App\Models\Period;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\CreateCategorySeeder;
use Database\Seeders\CreateTransactionSeeder;
use Database\Seeders\CreateUserWithTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use Tests\TestCase;

class TransactionControllerApiTest extends TestCase
{
    protected User $user;
    protected ApiToken $token;
    protected Collection $category;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(CreateUserWithTokenSeeder::class);
        $this->user = User::first();
        $this->token = ApiToken::first();

        $this->seed(CreateCategorySeeder::class);
        $this->category = Category::get();
    }

    public function test_get_periods_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $response = $this->withHeader('api-token', $this->token->token)->get('/api/transaction/get-period');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                ['id', 'user_id', 'period_name', 'period_date', 'created_at', 'updated_at']
            ],
            'period_count'
        ]);
    }

    public function test_create_validate_error(): void
    {
        $response = $this->withHeader('api-token', $this->token->token)->post('/api/transaction');

        $response->assertStatus(422);
        $response->assertJsonStructure([
            'success',
            'errors' => ['date', 'type', 'category', 'value', 'description']
        ]);
        $response->assertJsonPath('success', false);
    }

    public function test_create_transaction_but_value_0()
    {
        $response = $this->withHeader('api-token', $this->token->token)->post('/api/transaction', [
            'date' => '2025-07-15',
            'type' => 'income',
            'category' => $this->category->where('type', 'income')->first()->id,
            'value' => 0,
            'description' => 'example description'
        ]);

        $response->assertStatus(422);
        $response->assertJsonStructure(['success', 'errors' => ['value']]);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('errors.value.0', 'Value tidak boleh bernilai 0 atau lebih kecil.');

        $response2 = $this->withHeader('api-token', $this->token->token)->post('/api/transaction', [
            'date' => '2025-07-15',
            'type' => 'income',
            'category' => $this->category->where('type', 'income')->first()->id,
            'value' => -10,
            'description' => 'example description'
        ]);

        $response2->assertStatus(422);
        $response2->assertJsonStructure(['success', 'errors' => ['value']]);
        $response2->assertJsonPath('success', false);
        $response2->assertJsonPath('errors.value.0', 'Value tidak boleh bernilai 0 atau lebih kecil.');
    }

    public function test_create_success()
    {
        $response = $this->withHeader('api-token', $this->token->token)->post('/api/transaction', [
            'date' => '2025-07-15',
            'type' => 'income',
            'category' => $this->category->where('type', 'income')->first()->code,
            'value' => 20000,
            'description' => 'example description'
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at'],
                'category' => ['code', 'name', 'type', 'created_at', 'updated_at'],
                'transaction' => ['code', 'date', 'income', 'spending', 'description', 'created_at', 'updated_at']
            ]
        ]);
        $response->assertJsonPath('success', true);
        $this->assertDatabaseHas('transactions', [
            'description' => 'example description',
            'income' => 20000,
            'spending' => 0
        ]);

        $response = $this->withHeader('api-token', $this->token->token)->post('/api/transaction', [
            'date' => '2025-07-15',
            'type' => 'spending',
            'category' => $this->category->where('type', 'spending')->first()->code,
            'value' => 20000,
            'description' => 'example description 2'
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at'],
                'category' => ['code', 'name', 'type', 'created_at', 'updated_at'],
                'transaction' => ['code', 'date', 'income', 'spending', 'description', 'created_at', 'updated_at']
            ]
        ]);
        $response->assertJsonPath('success', true);
        $this->assertDatabaseHas('transactions', [
            'description' => 'example description 2',
            'income' => 0,
            'spending' => 20000
        ]);
    }

    public function test_get_by_code_but_code_is_wrong()
    {
        $response = $this->withHeader('api-token', $this->token->token)->get("/api/transaction/get-by-code/aaaabbbb");

        $response->assertStatus(400);
        $response->assertJsonStructure(['success', 'message']);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('message', 'Transaksi tidak ditemukan.');
    }

    public function test_get_by_code_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $transaction = Transaction::first();

        $response = $this->withHeader('api-token', $this->token->token)->get("/api/transaction/get-by-code/$transaction->code");

        $response->assertStatus(200);
        $response->assertJsonStructure(
            ['success', 'data' => [
                'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at'],
                'category' => ['code', 'name', 'type', 'created_at', 'updated_at'],
                'transaction' => ['code', 'date', 'income', 'spending', 'description', 'created_at', 'updated_at']
            ]]
        );
        $response->assertJsonPath('success', true);
    }

    public function test_get_by_date_but_date_invalid()
    {
        $response = $this->withHeader('api-token', $this->token->token)
            ->get("/api/transaction/get-by-date/asdfas");

        $response->assertStatus(400);
        $response->assertJsonStructure(['success', 'errors' => ['general']]);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('errors.general', ['Permintaan tidak valid.']);
    }

    public function test_get_by_date_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $transaction = Transaction::first();
        $date = Carbon::parse($transaction->date)->format('Y-m-d');

        $response = $this->withHeader('api-token', $this->token->token)
            ->get("/api/transaction/get-by-date/$date");

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'success',
            'data' => [
                'transaction_list' => [
                    [
                        'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at'],
                        'category' => ['code', 'name', 'type', 'created_at', 'updated_at'],
                        'transaction' => ['code', 'date', 'income', 'spending', 'description', 'created_at', 'updated_at']
                    ]
                ]
            ]
        ]);
        $response->assertJsonPath('success', true);
    }

    public function test_get_by_category_but_category_not_exist()
    {
        $response = $this->withHeader('api-token', $this->token->token)
            ->get('/api/transaction/get-by-category/abcd/page/1');

        $response->assertStatus(400);
        $response->assertJsonStructure(['success', 'errors' => ['general']]);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('errors.general', ['Transaksi tidak ditemukan.']);
    }

    public function test_get_by_category_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $category = Category::first();

        $response = $this->withHeader('api-token', $this->token->token)
            ->get("/api/transaction/get-by-category/$category->code/page/1");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'transaction_list' => [
                    [
                        'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at'],
                        'category' => ['code', 'name', 'type', 'created_at', 'updated_at'],
                        'transaction' => ['code', 'date', 'income', 'spending', 'description', 'created_at', 'updated_at']
                    ]
                ],
                'current_page',
                'total_page'
            ]
        ]);
        $response->assertJsonPath('success', true);
    }


    public function test_get_all_paging_success_page_1()
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $response = $this->withHeader('api-token', $this->token->token)->get("/api/transaction/get-all-paging");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'transaction_list' => [
                    [
                        'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at'],
                        'category' => ['code', 'name', 'type', 'created_at', 'updated_at'],
                        'transaction' => ['code', 'date', 'income', 'spending', 'description', 'created_at', 'updated_at']
                    ]
                ],
                'current_page',
                'total_page'
            ]
        ]);
        $response->assertJsonPath('success', true);
    }

    public function test_get_all_paging_success_page_2()
    {
        for ($i = 0; $i < 30; $i++) {
            $this->seed(CreateTransactionSeeder::class);
            $this->seed(CreateTransactionSeeder::class);
        }

        $response = $this->withHeader('api-token', $this->token->token)->get("/api/transaction/get-all-paging/2");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'transaction_list' => [
                    [
                        'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at'],
                        'category' => ['code', 'name', 'type', 'created_at', 'updated_at'],
                        'transaction' => ['code', 'date', 'income', 'spending', 'description', 'created_at', 'updated_at']
                    ]
                ],
                'current_page',
                'total_page'
            ]
        ]);
        $response->assertJsonPath('success', true);
    }

    public function test_get_summary_income_spending_but_return_null()
    {
        $response = $this->withHeader('api-token', $this->token->token)->get("/api/transaction/summary-each-date/2");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'summary' => [],
                'current_page',
                'total_page'
            ]
        ]);
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('data.total_page', 0);
    }

    public function test_get_summary_income_spending_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $response = $this->withHeader('api-token', $this->token->token)->get("/api/transaction/summary-each-date");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'summary' => [['date', 'total_income', 'total_spending']],
                'current_page',
                'total_page'
            ]
        ]);
        $response->assertJsonPath('success', true);
    }

    public function test_get_by_period_but_return_null()
    {
        $response = $this->withHeader('api-token', $this->token->token)
            ->get("/api/transaction/get-by-period/100");

        $response->assertStatus(400);
        $response->assertJsonStructure(['success', 'errors' => ['general']]);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('errors.general', ['Transaksi tidak ditemukan.']);
    }

    public function test_get_by_period_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $period = Period::first();

        $response = $this->withHeader('api-token', $this->token->token)
            ->get("/api/transaction/get-by-period/$period->id");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'transaction_list' => [
                    [
                        'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at'],
                        'category' => ['code', 'name', 'type', 'created_at', 'updated_at'],
                        'transaction' => ['code', 'date', 'income', 'spending', 'description', 'created_at', 'updated_at']
                    ]
                ]
            ]
        ]);
        $response->assertJsonPath('success', true);
    }

    public function test_update_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $transaction = Transaction::first();

        $response = $this->withHeader('api-token', $this->token->token)->put("/api/transaction/$transaction->code", [
            'date' => '2025-07-15',
            'type' => 'income',
            'category' => $this->category->where('type', 'income')->first()->id,
            'value' => 1500,
            'description' => 'example update'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('transactions', [
            'code' => $transaction->code,
            'description' => 'example update',
            'income' => 1500,
            'spending' => 0
        ]);
    }

    public function test_delete_but_code_invalid()
    {
        $response = $this->withHeader('api-token', $this->token->token)->delete("/api/transaction/aaaabbb");

        $response->assertStatus(204);
    }

    public function test_delete_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $transaction = Transaction::first();

        $response = $this->withHeader('api-token', $this->token->token)->delete("/api/transaction/$transaction->code");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('transactions', [
            'code' => $transaction->code
        ]);
    }
}
