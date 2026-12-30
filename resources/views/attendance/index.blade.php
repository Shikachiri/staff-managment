@extends('layouts.app')

@section('title', 'Attendance - Staff Management')
@section('header', 'Attendance')

@section('content')
    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm p-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
                <div class="flex items-center gap-3 pt-2 sm:pt-0">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 shrink-0"></span>
                    <div>
                        <p class="text-2xl font-bold text-slate-900 leading-none">{{ $activeStaff }}</p>
                        <p class="mt-1 text-sm text-slate-500">Active / available</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 pt-4 sm:pt-0 sm:pl-6">
                    <span class="w-3 h-3 rounded-full bg-amber-500 shrink-0"></span>
                    <div>
                        <p class="text-2xl font-bold text-slate-900 leading-none">{{ $onLeaveStaff }}</p>
                        <p class="mt-1 text-sm text-slate-500">On leave</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 pt-4 sm:pt-0 sm:pl-6">
                    <span class="w-3 h-3 rounded-full bg-slate-400 shrink-0"></span>
                    <div>
                        <p class="text-2xl font-bold text-slate-900 leading-none">{{ $inactiveStaff }}</p>
                        <p class="mt-1 text-sm text-slate-500">Inactive</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inline Status Switching Table -->
        <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm overflow-hidden">
            <form method="GET" action="{{ route('attendance.index') }}" class="p-4 sm:p-5 border-b border-slate-100">
                <div class="flex flex-col lg:flex-row gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email or staff ID..."
                           class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                    <select name="department" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm lg:w-52">
                        <option value="">All departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ (string) request('department') === (string) $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                    <select name="status" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm lg:w-44">
                        <option value="">All statuses</option>
                        @foreach(['Active', 'On leave', 'Inactive'] as $st)
                            <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-700">
                        Search
                    </button>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">Employee</th>
                            <th class="px-5 py-3.5">Staff ID</th>
                            <th class="px-5 py-3.5">Department</th>
                            <th class="px-5 py-3.5">Current Status</th>
                            <th class="px-5 py-3.5 text-right">Change Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($staff as $member)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $member->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $member->email }}</p>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs text-slate-600">{{ $member->staff_id }}</td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $member->department?->name ?? '—' }}</td>
                                <td class="px-5 py-3.5">
                                    @php
                                        $badgeClass = match($member->status) {
                                            'Active' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                            'On leave' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                            default => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ring-1 ring-inset {{ $badgeClass }}">
                                        {{ $member->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form method="POST" action="{{ route('attendance.update-status', $member) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs text-slate-700">
                                            @foreach(['Active', 'On leave', 'Inactive'] as $st)
                                                <option value="{{ $st }}" {{ $member->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#6356E5] hover:bg-[#4F42CC] text-white text-xs font-semibold">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-slate-500">No staff records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <p class="text-sm text-slate-500">Showing {{ $staff->count() }} records</p>
                <div>{{ $staff->links() }}</div>
            </div>
        </div>
    </div>
@endsection
