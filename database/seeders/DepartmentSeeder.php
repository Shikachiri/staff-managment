<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Engineering', 'code' => 'ENG', 'description' => 'Software development, architecture, and platform engineering.'],
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'Talent acquisition, employee relations, and people operations.'],
            ['name' => 'Finance', 'code' => 'FIN', 'description' => 'Accounting, budgeting, payroll, and financial planning.'],
            ['name' => 'Marketing', 'code' => 'MKT', 'description' => 'Brand strategy, digital campaigns, and demand generation.'],
            ['name' => 'Sales', 'code' => 'SLS', 'description' => 'Business development, account management, and revenue growth.'],
            ['name' => 'Operations', 'code' => 'OPS', 'description' => 'Logistics, facilities, and day-to-day operational excellence.'],
            ['name' => 'IT Support', 'code' => 'ITS', 'description' => 'Helpdesk, hardware provisioning, and internal systems support.'],
            ['name' => 'Product', 'code' => 'PRD', 'description' => 'Product strategy, roadmap management, and user research.'],
            ['name' => 'Design', 'code' => 'DSN', 'description' => 'UX/UI design, brand identity, and design systems.'],
            ['name' => 'Customer Service', 'code' => 'CS', 'description' => 'Customer onboarding, technical assistance, and retention.'],
            ['name' => 'Legal', 'code' => 'LGL', 'description' => 'Compliance, contracts, and corporate governance.'],
            ['name' => 'Administration', 'code' => 'ADM', 'description' => 'Executive support, office management, and general administration.'],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate(
                ['name' => $department['name']],
                [
                    'code' => $department['code'],
                    'description' => $department['description'],
                ]
            );
        }
    }
}
