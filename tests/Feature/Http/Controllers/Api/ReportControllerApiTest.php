<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\ApiToken;
use App\Models\Period;
use App\Models\User;
use Database\Seeders\CreateCategorySeeder;
use Database\Seeders\CreateTransactionSeeder;
use Database\Seeders\CreateUserWithTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ReportControllerApiTest extends TestCase
{
    protected User $user;
    protected ApiToken $token;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(CreateUserWithTokenSeeder::class);
        $this->user = User::first();
        $this->token = ApiToken::first();

        $this->seed(CreateCategorySeeder::class);
    }

    public function test_get_total_income_spending_success(): void
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $response = $this->withHeader('api-token', $this->token->token)
            ->get('/api/report/total-income-spending');

        $response->assertStatus(200);
        $response->assertJsonStructure(['success', 'data' => ['total_income', 'total_spending', 'difference']]);
        $response->assertJsonPath('success', true);

        $this->assertIsNumeric($response['data']['total_income']);
        $this->assertIsNumeric($response['data']['total_spending']);
        $this->assertIsNumeric($response['data']['difference']);
    }

    public function test_get_summary_each_category_by_period_fail_period_not_exist()
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $response = $this->withHeader('api-token', $this->token->token)
            ->get("/api/report/summary-each-category-by-period/1000");

        $response->assertJsonStructure(['success', 'errors' => ['general']]);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('errors.general', ['Data tidak ditemukan.']);
    }

    public function test_get_summary_each_category_by_period_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $period = Period::first();

        $response = $this->withHeader('api-token', $this->token->token)
            ->get("/api/report/summary-each-category-by-period/$period->id");

        $response->assertJsonStructure([
            'success',
            'data' => [
                'period' => ['id', 'period_date', 'period_name', 'created_at', 'updated_at'],
                'summary' => [
                    [
                        'category' => ['code', 'name', 'type', 'created_at', 'updated_at'],
                        'total_income',
                        'total_spending'
                    ]
                ]
            ]
        ]);
        $response->assertJsonPath('success', true);
    }

    public function test_get_total_income_spending_every_period_success()
    {
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $response = $this->withHeader('api-token', $this->token->token)
            ->get('/api/report/total-income-spending-every-period');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                [
                    'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at'],
                    'total_income',
                    'total_spending',
                    'difference'
                ]
            ]
        ]);
        $response->assertJsonPath('success', true);

        $this->assertIsNumeric($response['data'][0]['total_income']);
        $this->assertIsNumeric($response['data'][0]['total_spending']);
        $this->assertIsNumeric($response['data'][0]['difference']);
    }
}
