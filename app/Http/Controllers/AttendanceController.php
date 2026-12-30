<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $activeStaff = Staff::where('status', 'Active')->count();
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

        return view('attendance.index', compact(
            'activeStaff',
            'onLeaveStaff',
            'inactiveStaff',
            'departments',
            'staff'
        ));
    }

    public function updateStatus(Request $request, Staff $staff): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Active,On leave,Inactive'],
        ]);

        $staff->update(['status' => $validated['status']]);

        return redirect()
            ->back()
            ->with('success', "Status for {$staff->name} updated to {$validated['status']}.");
    }
}
