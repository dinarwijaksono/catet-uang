<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\ApiToken;
use App\Models\Period;
use Database\Seeders\CreateCategorySeeder;
use Database\Seeders\CreateTransactionSeeder;
use Database\Seeders\CreateUserWithTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PeriodControllerApiTest extends TestCase
{
    protected ApiToken $userToken;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(CreateUserWithTokenSeeder::class);
        $this->userToken = ApiToken::first();

        $this->seed(CreateCategorySeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
        $this->seed(CreateTransactionSeeder::class);
    }

    public function test_get_period_by_id_but_id_not_found()
    {
        $response = $this->withHeader('api-token', $this->userToken->token)
            ->get("/api/period/get-by-id/100");

        $response->assertStatus(400);
        $response->assertJsonStructure(['success', 'errors' => ['general']]);
        $response->assertJsonPath('success', false);
    }

    public function test_get_period_by_id_success()
    {
        $period = Period::first();

        $response = $this->withHeader('api-token', $this->userToken->token)
            ->get("/api/period/get-by-id/$period->id");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'period' => ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at']
            ]
        ]);
        $response->assertJsonPath('success', true);
    }

    public function test_get_all_period_success()
    {
        $response = $this->withHeader('api-token', $this->userToken->token)
            ->get('/api/period/get-all');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'period' => [
                    ['id', 'period_date', 'period_name', 'is_close', 'created_at', 'updated_at']
                ]
            ]
        ]);
        $response->assertJsonPath('success', true);
    }
}
