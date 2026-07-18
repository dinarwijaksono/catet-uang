<?php

namespace Tests\Feature\Http\Controllers\Api;

use App\Models\ApiToken;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\CreateCategorySeeder;
use Database\Seeders\CreateTransactionSeeder;
use Database\Seeders\CreateUserWithTokenSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryControllerApiTest extends TestCase
{
    protected User $user;
    protected ApiToken $token;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(CreateUserWithTokenSeeder::class);
        $this->user = User::first();
        $this->token = ApiToken::first();
    }

    public function test_create_category_but_validate_error()
    {
        $response = $this->withHeader('api-token', $this->token->token)
            ->post('/api/category', [
                'name' => '',
                'type' => ''
            ]);

        $response->assertStatus(422);
        $response->assertJsonStructure(['success', 'errors' => ['name', 'type']]);
        $response->assertJsonPath('success', false);
    }

    public function test_created_success()
    {
        $response = $this->withHeader('api-token', $this->token->token)
            ->post('/api/category', [
                'name' => 'example',
                'type' => 'income'
            ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'category' => ['code', 'name', 'type', 'created_at', 'updated_at']
            ]
        ]);
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('data.category.name', 'example');
    }

    public function test_get_category_but_return_null()
    {
        $response = $this->withHeader('api-token', $this->token->token)
            ->get('/api/category/get-by-code/aaaa');

        $response->assertStatus(422);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('message', 'Kategori tidak ditemukan.');
    }

    public function test_get_category_success()
    {
        $this->seed(CreateCategorySeeder::class);
        $category = Category::first();

        $response = $this->withHeader('api-token', $this->token->token)
            ->get("/api/category/get-by-code/$category->code");

        $response->assertStatus(200);
        $response->assertJsonStructure(['data' => [
            'category' => ['code', 'name', 'type', 'created_at', 'updated_at']
        ]]);
        $response->assertJsonPath('success', true);
    }

    public function test_get_by_type_success()
    {
        $this->seed(CreateCategorySeeder::class);
        $this->seed(CreateCategorySeeder::class);

        $response = $this->withHeader('api-token', $this->token->token)
            ->get('/api/category/get-by-type/spending');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'category' => [['code', 'name', 'type', 'created_at', 'updated_at']],
                'category_count'
            ]
        ]);
        $response->assertJsonPath('success', true);
    }


    public function test_get_all_but_category_null()
    {
        $response = $this->withHeader('api-token', $this->token->token)
            ->get('/api/category/get-all');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'category' => [],
                'category_count'
            ]
        ]);
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('data.category_count', 0);
    }

    public function test_get_all_success()
    {
        $this->seed(CreateCategorySeeder::class);
        $this->seed(CreateCategorySeeder::class);

        $response = $this->withHeader('api-token', $this->token->token)
            ->get('/api/category/get-all');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'category' => [['code', 'name', 'type', 'created_at', 'updated_at']],
                'category_count'
            ]
        ]);
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('data.category_count', 4);
    }


    public function test_delete_but_code_category_invalid()
    {
        $response = $this->withHeader('api-token', $this->token->token)
            ->delete('/api/category/aaaa');

        $response->assertStatus(422);
        $response->assertJsonStructure(['success', 'message']);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('message', 'Kategori tidak ditemukan.');
    }

    public function test_delete_but_code_category_is_still_use()
    {
        $this->seed(CreateCategorySeeder::class);
        $this->seed(CreateTransactionSeeder::class);

        $transaction = Transaction::first();
        $category = Category::find($transaction->category_id);

        $response = $this->withHeader('api-token', $this->token->token)
            ->delete("/api/category/$category->code");

        $response->assertStatus(400);
        $response->assertJsonStructure(['success', 'message']);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('message', 'Tidak bisa menghapus kategori yang masih digunakan.');
    }

    public function test_delete_success()
    {
        $this->seed(CreateCategorySeeder::class);

        $category = Category::first();

        $response = $this->withHeader('api-token', $this->token->token)
            ->delete("/api/category/$category->code");

        $response->assertStatus(204);
    }
}
