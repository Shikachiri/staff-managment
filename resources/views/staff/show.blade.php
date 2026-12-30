@extends('layouts.app')

@section('title', $staff->name . ' - Staff Management')
@section('header', 'Employee profile')

@section('content')
    @php
        $badgeClass = match($staff->status) {
            'Active' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'On leave' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            default => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        };
    @endphp

    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $staff->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $staff->position }} &middot; {{ $staff->department?->name }}</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium ring-1 ring-inset {{ $badgeClass }}">
                    {{ $staff->status }}
                </span>
            </div>
            <div class="p-6 space-y-3 text-sm">
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">Staff ID</span>
                    <span class="font-mono font-semibold text-slate-800">{{ $staff->staff_id }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">Email</span>
                    <span class="text-slate-800">{{ $staff->email }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">Phone</span>
                    <span class="text-slate-800">{{ $staff->phone ?: '—' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">Department</span>
                    <span class="text-slate-800">{{ $staff->department?->name ?? '—' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">Join Date</span>
                    <span class="text-slate-800">{{ $staff->join_date?->format('M d, Y') }}</span>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('staff.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                    &larr; Back to directory
                </a>
                <a href="{{ route('staff.edit', $staff) }}" class="px-4 py-2 rounded-xl bg-[#6356E5] hover:bg-[#4F42CC] text-white text-sm font-semibold">
                    Edit employee
                </a>
            </div>
        </div>
    </div>
@endsection
