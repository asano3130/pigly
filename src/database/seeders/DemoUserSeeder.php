<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\WeightLog;
use App\Models\WeightTarget;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([
            'name' => 'テストユーザー',
            'email' => 'test@test.com',
            'password' => Hash::make('password123'),
        ]);

        WeightLog::factory()
            ->count(35)
            ->for($user)
            ->create();

        WeightTarget::factory()
            ->for($user)
            ->create();
    }
}
