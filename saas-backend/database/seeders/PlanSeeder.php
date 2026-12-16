<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run()
    {
        Plan::insert([
            [
                'name' => 'Starter',
                'price' => 99,
                'duration_days' => 30,
            ],
            [
                'name' => 'Pro',
                'price' => 199,
                'duration_days' => 30,
            ],
            [
                'name' => 'Enterprise',
                'price' => 399,
                'duration_days' => 30,
            ],
        ]);
    }
}