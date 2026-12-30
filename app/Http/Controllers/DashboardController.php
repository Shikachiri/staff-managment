<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $totalStaff = Staff::count();
        $activeStaff = Staff::where('status', 'Active')->count();
        $totalDepartments = Department::count();
        $onLeaveStaff = Staff::where('status', 'On leave')->count();
        $inactiveStaff = Staff::where('status', 'Inactive')->count();

        $departments = Department::orderBy('name')->get();

        $staff = Staff::with('department')
            ->search($request->query('search'))
            ->department($request->query('department'))
            ->status($request->query('status'))
            ->orderBy('staff_id')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard', compact(
            'totalStaff',
            'activeStaff',
            'totalDepartments',
            'onLeaveStaff',
            'inactiveStaff',
            'departments',
            'staff'
        ));
    }
}
