<?php

use App\Http\Controllers\Api\AuthControllerApi;
use App\Http\Controllers\Api\CategoryControllerApi;
use App\Http\Controllers\Api\FileFormatControllerApi;
use App\Http\Controllers\Api\PeriodControllerApi;
use App\Http\Controllers\Api\ReportControllerApi;
use App\Http\Controllers\Api\TransactionControllerApi;
use App\Http\Controllers\Api\UploadFileControllerApi;
use App\Http\Middleware\HasTokenMiddleware;
use App\Http\Middleware\MissingTokenMiddelware;
use Illuminate\Support\Facades\Route;

// AuthController
Route::post('/register', [AuthControllerApi::class, 'register'])->middleware(MissingTokenMiddelware::class);
Route::post('/login', [AuthControllerApi::class, 'login'])->middleware(MissingTokenMiddelware::class);
Route::get('/user', [AuthControllerApi::class, 'findByToken'])->middleware([HasTokenMiddleware::class]);
Route::delete('/logout', [AuthControllerApi::class, 'logout'])->middleware(HasTokenMiddleware::class);

// CategoryController
Route::get('/category/get-by-type/{type}', [CategoryControllerApi::class, 'getByType'])->middleware(HasTokenMiddleware::class);
// Route::get('/category/{code}', [CategoryControllerApi::class, 'getCategory'])->middleware(HasTokenMiddleware::class);
Route::get('/category/get-all', [CategoryControllerApi::class, 'getAll'])->middleware(HasTokenMiddleware::class);
Route::delete('/category/{code}', [CategoryControllerApi::class, 'delete'])->middleware(HasTokenMiddleware::class);

Route::controller(CategoryControllerApi::class)
    ->prefix('category')
    ->middleware(HasTokenMiddleware::class)
    ->group(function () {
        Route::post('/', 'create');
    });

// TransactionControler
Route::controller(TransactionControllerApi::class)
    ->prefix('transaction')
    ->middleware(HasTokenMiddleware::class)
    ->group(function () {
        Route::get('/get-by-period/{periodId}', 'getByPeriod');
        Route::post('/create-from-text', 'createFromText');
    });

Route::post('/transaction', [TransactionControllerApi::class, 'create'])->middleware(HasTokenMiddleware::class);
Route::get('/transaction/get-by-date/{date}', [TransactionControllerApi::class, 'getByDate'])->middleware(HasTokenMiddleware::class);
Route::get('/transaction/get-summary-income-spending', [TransactionControllerApi::class, 'getSummaryIncomeSpending'])->middleware(HasTokenMiddleware::class);
Route::get('/transaction/get-summary-income-spending/{page}', [TransactionControllerApi::class, 'getSummaryIncomeSpending'])->middleware(HasTokenMiddleware::class);
Route::get('/transaction/get-period', [TransactionControllerApi::class, 'getPeriods'])->middleware(HasTokenMiddleware::class);
Route::get('/transaction/all/{page}', [TransactionControllerApi::class, 'getAllPaging'])->middleware(HasTokenMiddleware::class);
Route::get('/transaction/{code}', [TransactionControllerApi::class, 'getByCode'])->middleware(HasTokenMiddleware::class);
Route::put('/transaction/{code}', [TransactionControllerApi::class, 'updateTransaction'])->middleware(HasTokenMiddleware::class);
Route::delete('/transaction/{code}', [TransactionControllerApi::class, 'delete'])->middleware(HasTokenMiddleware::class);

// UploadFIle
Route::controller(UploadFileControllerApi::class)
    ->middleware(HasTokenMiddleware::class)
    ->group(function () {
        Route::post('/file/csv-upload', 'uploadCsv');
        Route::get('/file/get-all', 'getAll');
        Route::post('/file/csv-generate/{fileId}', 'generatCsv');
    });

// FileFormat
Route::controller(FileFormatControllerApi::class)
    ->middleware(HasTokenMiddleware::class)
    ->group(function () {
        Route::post('/file/csv-format-download', 'downloadCsv');
    });

// period
Route::controller(PeriodControllerApi::class)
    ->prefix('period')
    ->middleware(HasTokenMiddleware::class)
    ->group(function () {
        Route::get('/get-by-id/{id}', 'getById');
        Route::get('/get-all', 'getAll');
    });

// Report
Route::controller(ReportControllerApi::class)
    ->prefix('report')
    ->middleware(HasTokenMiddleware::class)
    ->group(function () {
        Route::get('/total-income-spending', 'getTotalIncomeSpending');
        Route::get('/total-income-spending-every-period', 'getTotalIncomeSpendingEveryPeriod');
    });
