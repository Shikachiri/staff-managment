@extends('layouts.app')

@section('title', 'Add Department - Staff Management')
@section('header', 'Add department')

@section('content')
    <div class="max-w-xl">
        <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Create department</h2>
                <p class="text-sm text-slate-500">Add a new department to organize your staff.</p>
            </div>
            <form method="POST" action="{{ route('departments.store') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Department Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Research & Development" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Code</label>
                    <input type="text" name="code" value="{{ old('code') }}" placeholder="e.g. RND"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                    @error('code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Description</label>
                    <textarea name="description" rows="3" placeholder="Brief description of the department's responsibilities"
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
                    <a href="{{ route('departments.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6356E5] hover:bg-[#4F42CC] text-white text-sm font-semibold shadow-sm">
                        Save department
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
