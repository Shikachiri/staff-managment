<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::withCount([
            'staff',
            'staff as active_staff_count' => fn ($q) => $q->where('status', 'Active'),
            'staff as on_leave_staff_count' => fn ($q) => $q->where('status', 'On leave'),
            'staff as inactive_staff_count' => fn ($q) => $q->where('status', 'Inactive'),
        ])
            ->orderBy('name')
            ->get();

        return view('departments.index', compact('departments'));
    }

    public function create(): View
    {
        return view('departments.create');
    }

    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        Department::create($request->validated());

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function edit(Department $department): View
    {
        return view('departments.edit', compact('department'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update($request->validated());

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $staffCount = $department->staff()->count();

        if ($staffCount > 0) {
            return redirect()
                ->route('departments.index')
                ->with('error', "Cannot delete {$department->name} because {$staffCount} staff member(s) are still assigned to it.");
        }

        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
