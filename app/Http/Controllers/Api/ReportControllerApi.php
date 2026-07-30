<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PeriodResource;
use App\Http\Resources\ReportMonthlyTotal;
use App\Http\Resources\ReportTotalIncomeSpendingResource;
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
