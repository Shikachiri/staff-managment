@extends('layouts.app')

@section('title', 'Departments - Staff Management')
@section('header', 'Departments')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">All departments</h2>
                <p class="text-sm text-slate-500">Manage organizational departments and view headcount distribution.</p>
            </div>
            <a href="{{ route('departments.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#6356E5] hover:bg-[#4F42CC] text-white text-sm font-semibold shadow-sm transition-colors">
                + Add department
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Department</th>
                            <th class="px-5 py-3.5">Code</th>
                            <th class="px-5 py-3.5">Total Staff</th>
                            <th class="px-5 py-3.5">Active</th>
                            <th class="px-5 py-3.5">On Leave</th>
                            <th class="px-5 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($departments as $department)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $department->name }}</p>
                                    @if($department->description)
                                        <p class="text-xs text-slate-500 truncate max-w-md">{{ $department->description }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-slate-600">
                                    {{ $department->code ?: '—' }}
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">
                                    {{ $department->staff_count }}
                                </td>
                                <td class="px-5 py-3.5 text-emerald-700 font-medium">
                                    {{ $department->active_staff_count }}
                                </td>
                                <td class="px-5 py-3.5 text-amber-700 font-medium">
                                    {{ $department->on_leave_staff_count }}
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('departments.edit', $department) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 0 1 2.97 2.97L7.5 19.79l-4 1 1-4L16.862 4.487Z"/>
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('departments.destroy', $department) }}" class="inline" onsubmit="return confirm('Delete department {{ addslashes($department->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Delete">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12m-9 0V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m-7 0v12a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V7"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-500">No departments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
