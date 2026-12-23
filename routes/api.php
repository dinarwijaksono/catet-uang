<?php

use App\Http\Controllers\Api\AuthControllerApi;
use App\Http\Controllers\Api\CategoryControllerApi;
use App\Http\Controllers\Api\FileFormatControllerApi;
use App\Http\Controllers\Api\PeriodControllerApi;
use App\Http\Controllers\Api\ReportControllerApi;
use App\Http\Controllers\Api\TransactionControllerApi;
use App\Http\Controllers\Api\UploadFileControllerApi;
use App\Http\Middleware\HasTokenMiddleware;
use Illuminate\Support\Facades\Route;

// AuthController
Route::post('/register', [AuthControllerApi::class, 'register']);
Route::post('/login', [AuthControllerApi::class, 'login']);
Route::get('/user', [AuthControllerApi::class, 'findByToken'])->middleware([HasTokenMiddleware::class]);
Route::delete('/logout', [AuthControllerApi::class, 'logout'])->middleware(HasTokenMiddleware::class);

Route::controller(CategoryControllerApi::class)
    ->prefix('category')
    ->middleware(HasTokenMiddleware::class)
    ->group(function () {
        Route::post('/', 'create');
        Route::get('/get-by-code/{code}', 'getCategory');
        Route::get('/get-by-type/{type}', 'getByType');
        Route::get('/get-all', 'getAll');
        Route::delete('/{code}', 'delete');
    });

// TransactionControler
Route::controller(TransactionControllerApi::class)
    ->prefix('transaction')
    ->middleware(HasTokenMiddleware::class)
    ->group(function () {
        Route::get('/get-by-period/{periodId}', 'getByPeriod');
        Route::post('/', 'create');
        Route::post('/create-from-text', 'createFromText');
        Route::get('/get-by-code/{code}', 'getByCode');
        Route::get('/get-by-date/{date}', 'getByDate');
        Route::get('/summary-each-date', 'getSummaryIncomeSpending');
        Route::get('/summary-each-date/{page}', 'getSummaryIncomeSpending');
        Route::get('/get-by-category/{categoryCode}/page', 'getByCategory');
        Route::get('/get-by-category/{categoryCode}/page/{page}', 'getByCategory');
        Route::get('/get-all-paging', 'getAllPaging');
        Route::get('/get-all-paging/{page}', 'getAllPaging');
        Route::get('/get-by-period/{periodId}', 'getByPeriod');
        Route::delete('/{code}', 'delete');
    });

Route::put('/transaction/{code}', [TransactionControllerApi::class, 'updateTransaction'])->middleware(HasTokenMiddleware::class);

// UploadFIle
Route::controller(UploadFileControllerApi::class)
    ->middleware(HasTokenMiddleware::class)
    ->prefix('file')
    ->group(function () {
        Route::post('/csv-upload', 'uploadCsv');
        Route::get('/get-all', 'getAll');
        Route::patch('/csv-generate/{fileId}', 'generatCsv');
    });

// FileFormat
Route::controller(FileFormatControllerApi::class)
    ->middleware(HasTokenMiddleware::class)
    ->prefix('file')
    ->group(function () {
        Route::post('/csv-format-download', 'downloadCsv');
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
        Route::get('/summary-each-category-by-period/{periodId}', 'getSummaryEachCatgoryByPeriod');
        Route::get('/total-income-spending-every-period', 'getTotalIncomeSpendingEveryPeriod');
        Route::get('/get-csv-total-income-spending-every-period', 'getCsvTotalIncomeSpendingEveryPeriod');
    });
