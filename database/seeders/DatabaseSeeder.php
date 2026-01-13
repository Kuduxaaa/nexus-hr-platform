<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Company;
use App\Models\LeaveRequest;
use App\Models\Position;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================
        // 1. GLOBAL ADMIN (No Company)
        // ============================================
        $admin = User::create([
            'name' => 'Global Admin',
            'email' => 'admin@nexus.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'company_id' => null,
            'is_active' => true,
        ]);

        // ============================================
        // 2. COMPANY A: IT Connect
        // ============================================
        $companyA = Company::create([
            'name' => 'IT Connect',
            'subdomain' => 'itconnect',
        ]);

        // Positions
        $ceoPosA = Position::create(['company_id' => $companyA->id, 'title' => 'CEO']);
        $devPosA = Position::create(['company_id' => $companyA->id, 'title' => 'Laravel Developer']);

        // HR
        $hrA = User::create([
            'name' => 'Nino Beridze',
            'email' => 'hr@itconnect.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_HR,
            'company_id' => $companyA->id,
            'position_id' => $ceoPosA->id,
            'is_active' => true,
        ]);

        // Company Admin
        $adminA = User::create([
            'name' => 'Giorgi Gelashvili',
            'email' => 'admin@itconnect.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_COMPANY_ADMIN,
            'company_id' => $companyA->id,
            'position_id' => $ceoPosA->id,
            'is_active' => true,
        ]);

        // Employee
        $empA = User::create([
            'name' => 'Luka Jokhadze',
            'email' => 'luka@itconnect.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_EMPLOYEE,
            'company_id' => $companyA->id,
            'position_id' => $devPosA->id,
            'manager_id' => $adminA->id,
            'is_active' => true,
        ]);

        // Vacancy (Published)
        Vacancy::create([
            'company_id' => $companyA->id,
            'title' => 'Senior Laravel Developer',
            'description' => 'We are looking for an experienced Laravel developer.',
            'location' => 'Tbilisi',
            'employment_type' => 'full-time',
            'status' => 'published',
            'published_at' => now(),
            'expiration_date' => now()->addDays(30),
        ]);

        // Leave Request (Pending)
        LeaveRequest::create([
            'user_id' => $empA->id,
            'company_id' => $companyA->id,
            'type' => 'vacation',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(15),
            'reason' => 'Family vacation',
            'status' => 'pending',
        ]);

        // Attendance (Today)
        Attendance::create([
            'user_id' => $empA->id,
            'company_id' => $companyA->id,
            'date' => now()->toDateString(),
            'check_in' => now()->setTime(9, 0),
            'check_out' => now()->setTime(18, 0),
            'duration_minutes' => 540,
        ]);

        // ============================================
        // 3. COMPANY B: Tech Solutions
        // ============================================
        $companyB = Company::create([
            'name' => 'Tech Solutions',
            'subdomain' => 'techsolutions',
        ]);

        // Positions
        $managerPosB = Position::create(['company_id' => $companyB->id, 'title' => 'Project Manager']);
        $designerPosB = Position::create(['company_id' => $companyB->id, 'title' => 'UI/UX Designer']);

        // Company Admin
        $adminB = User::create([
            'name' => 'Mariam Kiknadze',
            'email' => 'admin@techsolutions.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_COMPANY_ADMIN,
            'company_id' => $companyB->id,
            'position_id' => $managerPosB->id,
            'is_active' => true,
        ]);

        // Employee
        $empB = User::create([
            'name' => 'Ana Janelidze',
            'email' => 'ana@techsolutions.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_EMPLOYEE,
            'company_id' => $companyB->id,
            'position_id' => $designerPosB->id,
            'manager_id' => $adminB->id,
            'is_active' => true,
        ]);

        // Vacancy (Draft)
        Vacancy::create([
            'company_id' => $companyB->id,
            'title' => 'UI/UX Designer',
            'description' => 'Creative designer needed for web projects.',
            'location' => 'Remote',
            'employment_type' => 'contract',
            'status' => 'draft',
        ]);

        // Leave Request (Approved)
        LeaveRequest::create([
            'user_id' => $empB->id,
            'company_id' => $companyB->id,
            'type' => 'sick',
            'start_date' => now()->subDays(2),
            'end_date' => now(),
            'reason' => 'Medical appointment',
            'status' => 'approved',
            'approved_by' => $adminB->id,
            'approved_at' => now()->subDays(2),
        ]);

        // ============================================
        // SUCCESS MESSAGE
        // ============================================
        $this->command->info('✅ Seeding completed!');
        $this->command->newLine();
        $this->command->info('📧 Login Credentials:');
        $this->command->table(
            ['Role', 'Email', 'Password', 'Company'],
            [
                ['Global Admin', 'admin@nexus.com', 'password', 'None (Global)'],
                ['HR (Company A)', 'hr@itconnect.com', 'password', 'IT Connect'],
                ['Admin (Company A)', 'admin@itconnect.com', 'password', 'IT Connect'],
                ['Employee (Company A)', 'luka@itconnect.com', 'password', 'IT Connect'],
                ['Admin (Company B)', 'admin@techsolutions.com', 'password', 'Tech Solutions'],
                ['Employee (Company B)', 'ana@techsolutions.com', 'password', 'Tech Solutions'],
            ]
        );
        $this->command->newLine();
        $this->command->info('🧪 Test Scenarios:');
        $this->command->info('• Login as admin@itconnect.com → Try to view ana@techsolutions.com profile (should fail)');
        $this->command->info('• Login as luka@itconnect.com → Try to approve own leave (should fail)');
        $this->command->info('• Login as admin@nexus.com → Can see all companies & users');
    }
}
