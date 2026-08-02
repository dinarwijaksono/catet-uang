<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Http\Resources\TransactionSummaryIncomeSpendingResource;
use App\Models\Transaction;
use App\Service\CategoryService;
use App\Service\TransactionService;
use App\Service\UserService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TransactionControllerApi extends Controller
{
    public UserService $userService;
    public CategoryService $categoryService;
    public TransactionService $transactionService;

    public function __construct(
        UserService $userService,
        CategoryService $categoryService,
        TransactionService $transactionService
    ) {
        $this->userService = $userService;
        $this->categoryService = $categoryService;
        $this->transactionService = $transactionService;
    }

    public function getPeriods(Request $request): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $periods = $this->transactionService->getAllPeriod($user->user_id);

        return response()->json([
            'data' => $periods,
            'period_count' => $periods->count()
        ], 200);
    }

    public function create(CreateTransactionRequest $request): ?JsonResponse
    {
        if ($request->value <= 0) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'value' => ['Value tidak boleh bernilai 0 atau lebih kecil.']
                ]
            ], 422);
        }

        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $category = $this->categoryService->findByCode($user->id, $request->category);

        if (is_null($category)) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'type' => ['Type tidak sesuai.'],
                    'category' => ['Kategori tidak ditemukan.']
                ]
            ], 422);
        }

        if ($request->type != $category->type) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'type' => ['Type tidak sesuai.'],
                    'category' => ['Kategori tidak sesuai dengan type.']
                ]
            ], 422);
        }

        $income = $request->type == 'income' ? $request->value : 0;
        $spending = $request->type == 'spending' ? $request->value : 0;

        $transaction = $this->transactionService->create(
            $user->id,
            $category->id,
            $request->date,
            $request->description,
            $income,
            $spending
        );

        return response()->json([
            'success' => true,
            'data' => new TransactionResource($transaction)
        ], 201);
    }

    public function createFromText(Request $request)
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        try {
            $validate = Validator::make($request->all(), [
                'text' => 'required'
            ]);

            if ($validate->fails()) {
                return response()->json([
                    'message' => "Transaksi gagal disimpan, text kosong."
                ], 422);
            }

            $this->transactionService->createFromText($user->user_id, $request->text);

            Log::info('Create transaction from text success.', [
                'user_id' => $user->user_id
            ]);

            return response()->json([
                'message' => "Transaksi behasil disimpan."
            ], 201);
        } catch (\Throwable $th) {
            Log::error('Create transaction from text gagal.', [
                'user_id' => $user->user_id,
                'message' => $th->getMessage()
            ]);

            return response()->json([
                'message' => "Transaksi gagal disimpan, format text salah."
            ], 400);
        }
    }

    public function getByCode(Request $request): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $transaction = $this->transactionService->findByCode($user->id, $request->code);

        if (is_null($transaction)) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.'
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => new TransactionResource($transaction)
        ], 200);
    }

    public function getByDate(Request $request, string $date): ?JsonResponse
    {
        try {
            $user = $this->userService->findByToken($request->header('api-token'));

            $dateCarbon = Carbon::createFromFormat('Y-m-d', $date)->setTime(0, 0, 0, 0);

            $transaction = $this->transactionService->getByDate($user->id, $dateCarbon);

            return response()->json([
                'success' => true,
                'data' => [
                    'transaction_list' => TransactionResource::collection($transaction)
                ]
            ], 200);
        } catch (\Throwable $th) {
            $user = $this->userService->findByToken($request->header('api-token'));

            Log::error('Get by date failed, format date is wrong.', [
                'user_id' => $user->id,
                'date' => $date
            ]);

            return response()->json([
                'success' => false,
                'errors' => [
                    'general' => ['Permintaan tidak valid.']
                ]
            ], 400);
        }
    }


    public function getByCategory(Request $request, string $categoryCode, int $page = 1)
    {
        $user = $this->userService->findByToken($request->header('api-token'));

        $category =  $this->categoryService->findByCode($user->id, $categoryCode);

        if (is_null($category)) {
            return response()->json([
                'success' => false,
                'errors' => [
                    'general' => ['Transaksi tidak ditemukan.']
                ]
            ], 400);
        }

        $skip = $page == 1 ? 0 : ($page - 1) * 50;

        $transaction = Transaction::where('category_id', $category->id)
            ->skip($skip)
            ->limit(50)
            ->orderByDesc('date')
            ->get();

        $totalTransaction = Transaction::where('category_id', $category->id)
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'transaction_list' => TransactionResource::collection($transaction),
                'current_page' => $page,
                'total_page' => ceil($totalTransaction / 50)
            ]
        ], 200);
    }


    public function getSummaryIncomeSpending(Request $request, int $page = 1): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $transaction = $this->transactionService->getSummaryIncomeSpending($user->id, $page);

        return response()->json([
            'success' => true,
            'data' => [
                "summary" => TransactionSummaryIncomeSpendingResource::collection($transaction->data),
                "current_page" => $page,
                "total_page" => $transaction->total_page
            ],
        ], 200);
    }

    public function getAllPaging(Request $request, int $page = 1)
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $transaction = $this->transactionService->getAllPaging($user->id, $page);
        $amountTransaction = $this->transactionService->amountTransaction($user->id);

        return response()->json([
            "success" => true,
            "data" => [
                "transaction_list" => TransactionResource::collection($transaction),
                'current_page' => ceil($page),
                'total_page' => ceil($amountTransaction / 50)
            ]
        ], 200);
    }

    public function getByPeriod(Request $request, int $periodId)
    {
        $user = $this->userService->findByToken($request->header('api-token'));

        $transaction = Transaction::where('period_id', $periodId)
            ->where('user_id', $user->id)
            ->orderBy('date')
            ->get();

        if ($transaction->isEmpty()) {
            Log::warning('get transaction by period failed, is wrong', [
                'user_id' => $user->user_id
            ]);

            return response()->json([
                'success' => false,
                'errors' => [
                    'general' => ['Transaksi tidak ditemukan.']
                ]
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'transaction_list' => TransactionResource::collection($transaction)
            ]
        ], 200);
    }

    public function updateTransaction(CreateTransactionRequest $request): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $transaction = $this->transactionService->update($user->user_id, $request);

        if (is_null($transaction)) {
            return response()->json([
                'errors' => [
                    'category' => ['type kategori harus sama dengan type.'],
                    'type' => ["Type tidak valid."],
                ]
            ], 400);
        }

        return response()->json([
            'data' => new TransactionResource($transaction)
        ], 200);
    }

    public function delete(Request $request): ?JsonResponse
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        $this->transactionService->delete($user->id, $request->code);

        return response()->json([], 204);
    }
}
