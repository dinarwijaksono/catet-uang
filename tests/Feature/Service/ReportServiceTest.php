<?php

namespace Tests\Feature\Service;

use App\Models\Period;
use App\Models\Transaction;
use App\Models\User;
use App\Service\ReportService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use stdClass;
use Tests\TestCase;

class ReportServiceTest extends TestCase
{
    protected ReportService $reportService;
    protected User $user;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->reportService = $this->app->make(ReportService::class);
        $this->user = User::first();
    }

    public function test_get_summary_each_category_by_period_fail()
    {
        $response = $this->reportService->getSummaryEachCategoryByPeriod($this->user->id, 1000);

        $this->assertInstanceOf(Collection::class, $response);
        $this->assertNull($response->first());
    }

    public function test_get_summary_each_category_by_period_success()
    {
        $period = Period::where('user_id', $this->user->id)->first();

        $response = $this->reportService->getSummaryEachCategoryByPeriod($this->user->id, $period->id);

        $this->assertInstanceOf(Collection::class, $response);
        $this->assertNotNull($response->first());

        $transaction = $response->first();

        $this->assertInstanceOf(Transaction::class, $transaction);
        $this->assertArrayHasKey('period_id', $transaction);
        $this->assertArrayHasKey('category_id', $transaction);
        $this->assertArrayHasKey('total_income', $transaction);
        $this->assertArrayHasKey('total_spending', $transaction);
        $this->assertIsInt($transaction['total_income']);
        $this->assertIsInt($transaction['total_spending']);
    }

    public function test_get_total_income_spending()
    {
        $result = $this->reportService->getTotalIncomeSpending($this->user->id);

        $this->assertInstanceOf(stdClass::class, $result);
        $this->assertObjectHasProperty('total_income', $result);
        $this->assertObjectHasProperty('total_spending', $result);
        $this->assertIsInt($result->total_income);
        $this->assertIsInt($result->total_spending);
        $this->assertEquals($result->total_income, 10000);
        $this->assertEquals($result->total_spending, 30000);
    }
}
