<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $totalStaff = Staff::count();
        $activeStaff = Staff::where('status', 'Active')->count();
        $onLeaveStaff = Staff::where('status', 'On leave')->count();
        $inactiveStaff = Staff::where('status', 'Inactive')->count();
        $totalDepartments = Department::count();

        $departments = Department::withCount([
            'staff',
            'staff as active_staff_count' => fn ($q) => $q->where('status', 'Active'),
            'staff as on_leave_staff_count' => fn ($q) => $q->where('status', 'On leave'),
            'staff as inactive_staff_count' => fn ($q) => $q->where('status', 'Inactive'),
        ])
            ->orderByDesc('staff_count')
            ->get();

        return view('reports.index', compact(
            'totalStaff',
            'activeStaff',
            'onLeaveStaff',
            'inactiveStaff',
            'totalDepartments',
            'departments'
        ));
    }
}
