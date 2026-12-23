<?php

namespace App\Service;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use stdClass;

class ReportService
{
    public function getTotalIncomeSpending(int $userId): ?stdClass
    {
        return DB::table('transactions')
            ->select(DB::raw('sum(income) as total_income'), DB::raw('sum(spending) as total_spending'))
            ->where('user_id', $userId)
            ->get()
            ->map(function ($row) {
                $row->total_income = (int) $row->total_income;
                $row->total_spending = (int) $row->total_spending;

                return $row;
            })
            ->first();
    }

    public function getSummaryEachCategoryByPeriod(int $userId, int $periodId)
    {
        return Transaction::where('transactions.user_id', $userId)
            ->where('transactions.period_id', $periodId)
            ->select(
                'period_id',
                'category_id',
                DB::raw('sum(transactions.income) as total_income'),
                DB::raw('sum(transactions.spending) as total_spending')
            )
            ->groupBy(
                'period_id',
                'category_id'
            )
            ->get()
            ->map(function ($key) {
                $key->total_income = (int) $key->total_income;
                $key->total_spending = (int) $key->total_spending;

                return $key;
            });
    }

    public function getTotalIncomeSpendingEveryPeriod(int $userId)
    {
        return DB::table('transactions')
            ->join('periods', 'periods.id', '=', 'transactions.period_id')
            ->where('periods.user_id', $userId)
            ->select(
                'periods.period_date',
                'periods.period_name',
                'periods.id as period',
                DB::raw('sum(transactions.income) as total_income'),
                DB::raw('sum(transactions.spending) as total_spending')
            )
            ->groupBy(
                'period',
                'periods.period_date',
                'periods.period_name',
                'periods.user_id',
            )
            ->orderByDesc('periods.period_date')
            ->get()
            ->map(function ($row) {
                $row->total_income = (int) $row->total_income;
                $row->total_spending = (int) $row->total_spending;

                return $row;
            });
    }
}
