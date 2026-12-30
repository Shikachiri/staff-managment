@extends('layouts.app')

@section('title', 'Add Staff - Staff Management')
@section('header', 'Add staff member')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Employee information</h2>
                <p class="text-sm text-slate-500">Fill in the details below to add a new staff member.</p>
            </div>
            <form method="POST" action="{{ route('staff.store') }}" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Staff ID *</label>
                        <input type="text" name="staff_id" value="{{ old('staff_id') }}" placeholder="STF-334" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        @error('staff_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Jane Doe" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="jane.doe@company.com" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 123-4567"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Department *</label>
                        <select name="department_id" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                            <option value="">Select department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (string) old('department_id') === (string) $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Position *</label>
                        <input type="text" name="position" value="{{ old('position') }}" placeholder="Software Engineer" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        @error('position') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Join Date *</label>
                        <input type="date" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        @error('join_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status *</label>
                        <select name="status" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                            @foreach(['Active', 'On leave', 'Inactive'] as $st)
                                <option value="{{ $st }}" {{ old('status', 'Active') === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                    <a href="{{ route('staff.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6356E5] hover:bg-[#4F42CC] text-white text-sm font-semibold shadow-sm">
                        Save staff member
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
