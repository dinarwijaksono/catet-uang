<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PeriodResource;
use App\Http\Resources\ReportMonthlyTotal;
use App\Http\Resources\ReportSummaryEachCategoryResource;
use App\Http\Resources\ReportTotalIncomeSpendingResource;
use App\Models\Period;
use App\Service\ReportService;
use App\Service\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReportControllerApi extends Controller
{
    protected UserService $userService;
    protected ReportService $reportService;

    public function __construct(
        UserService $userService,
        ReportService $reportService
    ) {
        $this->userService = $userService;
        $this->reportService = $reportService;
    }

    public function getTotalIncomeSpending(Request $request)
    {
        $user = $this->userService->findByToken($request->header('api-token'));

        $data = $this->reportService->getTotalIncomeSpending($user->id);

        Log::info('get total income spending success', [
            'token' => $request->header('api-token'),
        ]);

        return response()->json([
            'success' => true,
            'data' => new ReportTotalIncomeSpendingResource($data)
        ], 200);
    }

    public function getSummaryEachCatgoryByPeriod(Request $request, int $periodId)
    {
        $user = $this->userService->findByToken($request->header('api-token'));

        $reportSummary = $this->reportService->getSummaryEachCategoryByPeriod($user->id, $periodId);

        if (is_null($reportSummary->first())) {
            Log::warning('get summary each category by period failed.', [
                'user_id' => $user->id,
                'period_d' => $periodId
            ]);

            return response()->json([
                'success' => false,
                'errors' => [
                    'general' => ['Data tidak ditemukan.']
                ]
            ], 400);
        }

        Log::info('get summary each category by period successfull.', [
            'user_id' => $user->id,
            'period_d' => $periodId
        ]);

        $period = Period::where('id', $periodId)->first();

        return response()->json([
            'success' => true,
            'data' => [
                'period' => new PeriodResource($period),
                'summary' => ReportSummaryEachCategoryResource::collection($reportSummary)
            ]
        ], 200);
    }

    public function getTotalIncomeSpendingEveryPeriod(Request $request)
    {
        $user = $this->userService->findByToken($request->header('api-token'));
        $monthlyTotal = $this->reportService->getTotalIncomeSpendingEveryPeriod($user->id);

        Log::info('get total income spending by period success', [
            'token' => $request->header('api-token')
        ]);

        return response()->json([
            'success' => true,
            'data' => ReportMonthlyTotal::collection($monthlyTotal)
        ], 200);
    }
}
