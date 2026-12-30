<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::orderBy('id')->get()->keyBy('name');

        if ($departments->isEmpty()) {
            $this->call(DepartmentSeeder::class);
            $departments = Department::orderBy('id')->get()->keyBy('name');
        }

        $firstNames = [
            'James', 'Mary', 'John', 'Patricia', 'Robert', 'Jennifer', 'Michael', 'Linda',
            'William', 'Elizabeth', 'David', 'Barbara', 'Richard', 'Susan', 'Joseph', 'Jessica',
            'Thomas', 'Sarah', 'Charles', 'Karen', 'Christopher', 'Lisa', 'Daniel', 'Nancy',
            'Matthew', 'Betty', 'Anthony', 'Margaret', 'Mark', 'Sandra', 'Donald', 'Ashley',
            'Steven', 'Kimberly', 'Paul', 'Emily', 'Andrew', 'Donna', 'Joshua', 'Michelle',
            'Kenneth', 'Dorothy', 'Kevin', 'Carol', 'Brian', 'Amanda', 'George', 'Melissa',
            'Edward', 'Deborah', 'Ronald', 'Stephanie', 'Timothy', 'Rebecca', 'Jason', 'Sharon',
            'Jeffrey', 'Laura', 'Ryan', 'Cynthia', 'Jacob', 'Kathleen', 'Gary', 'Amy',
        ];

        $lastNames = [
            'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis',
            'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas',
            'Taylor', 'Moore', 'Jackson', 'Martin', 'Lee', 'Perez', 'Thompson', 'White',
            'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson', 'Walker', 'Young',
            'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Nguyen', 'Hill', 'Flores',
            'Green', 'Adams', 'Nelson', 'Baker', 'Hall', 'Rivera', 'Campbell', 'Mitchell',
        ];

        $positionsByDepartment = [
            'Engineering' => ['Senior Software Engineer', 'Backend Developer', 'Frontend Developer', 'DevOps Engineer', 'QA Engineer', 'Engineering Manager'],
            'Human Resources' => ['HR Specialist', 'Talent Acquisition Lead', 'HR Coordinator', 'People Operations Manager', 'Recruiter'],
            'Finance' => ['Financial Analyst', 'Accountant', 'Payroll Specialist', 'Finance Manager', 'Controller'],
            'Marketing' => ['Marketing Specialist', 'Content Strategist', 'SEO Analyst', 'Digital Marketing Lead', 'Brand Manager'],
            'Sales' => ['Account Executive', 'Sales Representative', 'Business Development Manager', 'Sales Operations Analyst', 'Regional Sales Lead'],
            'Operations' => ['Operations Coordinator', 'Logistics Specialist', 'Supply Chain Analyst', 'Operations Manager', 'Facilities Lead'],
            'IT Support' => ['IT Support Specialist', 'Systems Administrator', 'Network Technician', 'Helpdesk Analyst', 'IT Manager'],
            'Product' => ['Product Manager', 'Associate Product Manager', 'Product Analyst', 'Technical Product Manager', 'Product Owner'],
            'Design' => ['UI/UX Designer', 'Product Designer', 'Graphic Designer', 'Design Systems Lead', 'User Researcher'],
            'Customer Service' => ['Customer Support Representative', 'Client Success Manager', 'Technical Support Agent', 'Support Team Lead', 'Onboarding Specialist'],
            'Legal' => ['Legal Counsel', 'Compliance Officer', 'Contract Specialist', 'Paralegal', 'Legal Operations Analyst'],
            'Administration' => ['Administrative Assistant', 'Office Manager', 'Executive Assistant', 'Reception Coordinator', 'Document Controller'],
        ];

        $departmentNames = array_keys($positionsByDepartment);
        $totalRecords = 333;
        $onLeaveCount = 12;
        $onLeaveIndices = [];

        // Evenly distribute 12 "On leave" records across the 333 records
        for ($j = 0; $j < $onLeaveCount; $j++) {
            $onLeaveIndices[] = (int) round(10 + ($j * 27));
        }

        $baseDate = Carbon::create(2020, 1, 15);

        for ($i = 1; $i <= $totalRecords; $i++) {
            $staffId = sprintf('STF-%03d', $i);
            $firstName = $firstNames[($i - 1) % count($firstNames)];
            $lastName = $lastNames[(int) floor(($i - 1) / 3) % count($lastNames)];
            $fullName = $firstName . ' ' . $lastName;

            $emailSlug = strtolower($firstName . '.' . $lastName . $i);
            $email = $emailSlug . '@company.com';

            $deptName = $departmentNames[($i - 1) % count($departmentNames)];
            $department = $departments->get($deptName) ?? $departments->first();

            $positions = $positionsByDepartment[$deptName] ?? ['Staff Member'];
            $position = $positions[($i - 1) % count($positions)];

            $status = in_array($i, $onLeaveIndices, true) ? 'On leave' : 'Active';
            $joinDate = $baseDate->copy()->addDays(($i * 7) % 1800)->toDateString();
            $phone = sprintf('+1 (555) %03d-%04d', 200 + ($i % 700), 1000 + (($i * 37) % 8999));

            Staff::updateOrCreate(
                ['staff_id' => $staffId],
                [
                    'name' => $fullName,
                    'email' => $email,
                    'phone' => $phone,
                    'department_id' => $department->id,
                    'position' => $position,
                    'join_date' => $joinDate,
                    'status' => $status,
                ]
            );
        }
    }
}
