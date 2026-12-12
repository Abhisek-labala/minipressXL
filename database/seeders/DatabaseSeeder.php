<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\InvitationAdmin;
use App\Models\InvitationEmployee;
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

        InvitationAdmin::updateOrCreate(
            ['email' => 'invadmin@doctorretail.local'],
            [
                'name' => 'Invitation Administrator',
                'password' => Hash::make('InvAdmin@12345'),
            ]
        );

        InvitationEmployee::updateOrCreate(
            ['employee_id' => 'INV-EMP-001'],
            [
                'full_name' => 'Amit Sharma',
                'email_or_phone' => '+91 9811122233',
                'region' => 'North Zone',
                'is_active' => true,
            ]
        );

        InvitationEmployee::updateOrCreate(
            ['employee_id' => 'INV-EMP-002'],
            [
                'full_name' => 'Neha Kulkarni',
                'email_or_phone' => 'neha.kulkarni@doctorretail.local',
                'region' => 'West Zone',
                'is_active' => false,
            ]
        );
    }
}
