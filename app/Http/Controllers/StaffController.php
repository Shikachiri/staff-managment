<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\Department;
use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $departments = Department::orderBy('name')->get();

        $staff = Staff::with('department')
            ->search($request->query('search'))
            ->department($request->query('department'))
            ->status($request->query('status'))
            ->orderBy('staff_id')
            ->paginate(10)
            ->withQueryString();

        return view('staff.index', compact('staff', 'departments'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();

        return view('staff.create', compact('departments'));
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        Staff::create($request->validated());

        return redirect()
            ->back()
            ->with('success', 'Staff member added successfully.');
    }

    public function show(Staff $staff): View
    {
        $staff->load('department');

        return view('staff.show', compact('staff'));
    }

    public function edit(Staff $staff): View
    {
        $departments = Department::orderBy('name')->get();

        return view('staff.edit', compact('staff', 'departments'));
    }

    public function update(UpdateStaffRequest $request, Staff $staff): RedirectResponse
    {
        $staff->update($request->validated());

        return redirect()
            ->back()
            ->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $name = $staff->name;
        $staff->delete();

        return redirect()
            ->back()
            ->with('success', "{$name} has been removed from the staff directory.");
    }
}
