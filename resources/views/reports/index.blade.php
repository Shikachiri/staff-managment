@extends('layouts.app')

@section('title', 'Reports - Staff Management')
@section('header', 'Reports')

@section('content')
    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Staff</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalStaff }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active</p>
                <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $activeStaff }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">On Leave</p>
                <p class="mt-2 text-3xl font-bold text-amber-600">{{ $onLeaveStaff }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Departments</p>
                <p class="mt-2 text-3xl font-bold text-[#6356E5]">{{ $totalDepartments }}</p>
            </div>
        </div>

        <!-- Department Breakdown -->
        <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Department headcount report</h2>
                <p class="text-sm text-slate-500">Live MySQL aggregation across all departments.</p>
            </div>
            <div class="p-6 space-y-5">
                @forelse($departments as $dept)
                    @php
                        $pct = $totalStaff > 0 ? round(($dept->staff_count / $totalStaff) * 100, 1) : 0;
                    @endphp
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                            <span class="font-semibold text-slate-900">{{ $dept->name }}</span>
                            <span class="text-slate-600">
                                <strong>{{ $dept->staff_count }}</strong> staff ({{ $pct }}%)
                                &middot; <span class="text-emerald-600">{{ $dept->active_staff_count }} active</span>
                                &middot; <span class="text-amber-600">{{ $dept->on_leave_staff_count }} on leave</span>
                                &middot; <span class="text-slate-500">{{ $dept->inactive_staff_count }} inactive</span>
                            </span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#6356E5] rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No department data available.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
