@extends('layouts.app')

@section('title', 'Staff Management')
@section('header', 'Staff dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Welcome Hero Banner Card -->
        <section class="rounded-2xl bg-gradient-to-r from-[#7B6CE8] to-[#5F52E6] px-6 py-7 sm:px-8 sm:py-8 text-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Good Night, Admin !</h2>
                <p class="mt-1 text-indigo-100 text-sm sm:text-base">Start Your Future Today.</p>
            </div>
            <button type="button" onclick="openAddStaffModal()" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white hover:bg-indigo-50 text-[#5F52E6] text-sm font-semibold shadow-sm transition-colors shrink-0">
                + Add new staff
            </button>
        </section>

        <!-- 4 KPI Stat Cards (2x2 Grid) -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Total staff -->
            <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm p-6 flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total staff</p>
                    <p class="mt-4 text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">{{ $totalStaff }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#F1F0FE] text-[#6356E5] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 0 0-3-3.87M9 20H4v-2a4 4 0 0 1 3-3.87m6-1.13a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-2a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                    </svg>
                </div>
            </div>

            <!-- Active staff -->
            <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm p-6 flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Active staff</p>
                    <p class="mt-4 text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">{{ $activeStaff }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m7-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8 1 2 2 4-4"/>
                    </svg>
                </div>
            </div>

            <!-- Departments -->
            <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm p-6 flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Departments</p>
                    <p class="mt-4 text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">{{ $totalDepartments }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v16m0-12h4a2 2 0 0 1 2 2v10M8 7h2m-2 4h2m-2 4h2"/>
                    </svg>
                </div>
            </div>

            <!-- On leave -->
            <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm p-6 flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">On leave</p>
                    <p class="mt-4 text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">{{ $onLeaveStaff }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>
                    </svg>
                </div>
            </div>
        </section>

        <!-- Staff directory Section -->
        @include('partials.staff-table-section', [
            'filterAction' => route('dashboard'),
            'showAddButton' => true,
            'useModals' => true,
        ])

        <!-- Attendance Section -->
        <section class="space-y-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Attendance</h2>
                <p class="text-sm text-slate-500">A quick overview based on current staff status.</p>
            </div>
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
        </section>
    </div>

    @include('partials.staff-modals')
@endsection
