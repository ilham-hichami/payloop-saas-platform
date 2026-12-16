<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        $this->call(PlanSeeder::class);

        
        $company = Company::create([
            'name' => 'Test Company',
            'email' => 'company@test.com',
        ]);

    
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('123456'),
            'company_id' => $company->id,
        ]);
    }
}