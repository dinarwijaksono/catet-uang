<?php

namespace Database\Seeders;

use App\Models\ApiToken;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        ApiToken::create([
            'user_id' => $user->id,
            'token' => \Illuminate\Support\Str::random(32),
            'expired_at' => Carbon::now()->addDays(3)
        ]);
    }
}
