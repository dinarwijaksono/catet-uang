<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $con = env('DB_CONNECTION') == 'mysql' ? 'mysql-test' : 'sqlite-test';
        config(['database.default' => $con]);

        DB::delete('delete from users');
        DB::delete('delete from sessions');
        DB::delete('delete from api_tokens');
        DB::delete('delete from periods');
        DB::delete('delete from categories');
        DB::delete('delete from transactions');
        DB::delete('delete from file_uploads');
    }
}
