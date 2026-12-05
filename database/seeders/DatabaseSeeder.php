<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@doctorretail.local'],
            [
                'name' => 'Portal Administrator',
                'password' => Hash::make('Admin@12345'),
            ]
        );

        Employee::updateOrCreate(
            ['employee_id' => 'EMP-001'],
            [
                'full_name' => 'Rahul Verma',
                'email_or_phone' => '+91 9876543210',
                'region' => 'North Zone',
                'is_active' => true,
            ]
        );

        Employee::updateOrCreate(
            ['employee_id' => 'EMP-002'],
            [
                'full_name' => 'Priya Nair',
                'email_or_phone' => 'priya.nair@doctorretail.local',
                'region' => 'South Zone',
                'is_active' => false,
            ]
        );
    }
}
