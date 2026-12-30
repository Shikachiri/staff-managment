@php
    $filterAction = $filterAction ?? route('dashboard');
    $hasFilters = request()->filled('search') || request()->filled('department') || request()->filled('status');
    $showAddButton = $showAddButton ?? true;
    $useModals = $useModals ?? true;
@endphp

<section class="space-y-4">
    <!-- Section Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Staff directory</h2>
            <p class="text-sm text-slate-500">View and manage your organization's employees.</p>
        </div>
        @if($showAddButton)
            @if($useModals)
                <button type="button" onclick="openAddStaffModal()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#6356E5] hover:bg-[#4F42CC] text-white text-sm font-semibold shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add staff member
                </button>
            @else
                <a href="{{ route('staff.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#6356E5] hover:bg-[#4F42CC] text-white text-sm font-semibold shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add staff member
                </a>
            @endif
        @endif
    </div>

    <!-- Card -->
    <div class="bg-white rounded-2xl border border-[#ECEEF5] shadow-sm overflow-hidden">
        <!-- Search & Filter Row -->
        <form method="GET" action="{{ $filterAction }}" class="p-4 sm:p-5 border-b border-slate-100">
            <div class="flex flex-col lg:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
                    </svg>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search name, email or staff ID..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>

                <select name="department" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5] lg:w-52">
                    <option value="">All departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ (string) request('department') === (string) $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5] lg:w-44">
                    <option value="">All statuses</option>
                    @foreach(['Active', 'On leave', 'Inactive'] as $statusOption)
                        <option value="{{ $statusOption }}" {{ request('status') === $statusOption ? 'selected' : '' }}>
                            {{ $statusOption }}
                        </option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-medium transition-colors">
                        Search
                    </button>
                    @if($hasFilters)
                        <a href="{{ $filterAction }}" class="px-3 py-2.5 text-sm font-medium text-[#6356E5] hover:text-[#4F42CC] transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Employee</th>
                        <th class="px-5 py-3.5">Staff ID</th>
                        <th class="px-5 py-3.5">Department</th>
                        <th class="px-5 py-3.5">Position</th>
                        <th class="px-5 py-3.5">Join Date</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($staff as $member)
                        @php
                            $parts = preg_split('/\s+/', trim($member->name));
                            $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[count($parts) - 1] ?? '', 0, 1));
                            $badgeClass = match($member->status) {
                                'Active' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                'On leave' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                default => 'bg-slate-100 text-slate-600 ring-slate-500/20',
                            };
                            $viewStaffPayload = [
                                'id' => $member->id,
                                'staff_id' => $member->staff_id,
                                'name' => $member->name,
                                'email' => $member->email,
                                'phone' => $member->phone,
                                'department' => $member->department?->name,
                                'position' => $member->position,
                                'join_date' => $member->join_date?->format('M d, Y'),
                                'status' => $member->status,
                            ];
                            $editStaffPayload = [
                                'id' => $member->id,
                                'staff_id' => $member->staff_id,
                                'name' => $member->name,
                                'email' => $member->email,
                                'phone' => $member->phone,
                                'department_id' => $member->department_id,
                                'position' => $member->position,
                                'join_date' => $member->join_date?->format('Y-m-d'),
                                'status' => $member->status,
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#F1F0FE] text-[#6356E5] font-semibold text-xs flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $member->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $member->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap font-mono text-xs text-slate-600">
                                {{ $member->staff_id }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-700">
                                {{ $member->department?->name ?? '—' }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-600">
                                {{ $member->position }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-600">
                                {{ $member->join_date?->format('M d, Y') }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ring-1 ring-inset {{ $badgeClass }}">
                                    {{ $member->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    @if($useModals)
                                        <button type="button"
                                                data-staff="{{ json_encode($viewStaffPayload) }}"
                                                onclick="openViewStaffModal(JSON.parse(this.dataset.staff))"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-[#6356E5] hover:bg-[#F1F0FE] transition-colors"
                                                title="View">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </button>
                                        <button type="button"
                                                data-staff="{{ json_encode($editStaffPayload) }}"
                                                onclick="openEditStaffModal(JSON.parse(this.dataset.staff))"
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors"
                                                title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 0 1 2.97 2.97L7.5 19.79l-4 1 1-4L16.862 4.487Z"/>
                                            </svg>
                                        </button>
                                    @else
                                        <a href="{{ route('staff.show', $member) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-[#6356E5] hover:bg-[#F1F0FE] transition-colors" title="View">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('staff.edit', $member) }}" class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 0 1 2.97 2.97L7.5 19.79l-4 1 1-4L16.862 4.487Z"/>
                                            </svg>
                                        </a>
                                    @endif

                                    <form method="POST"
                                          action="{{ route('staff.destroy', $member) }}"
                                          class="inline"
                                          data-confirm-message="Delete {{ $member->name }}? This action cannot be undone."
                                          onsubmit="return confirm(this.dataset.confirmMessage);">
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
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500">
                                No staff records found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer -->
        <div class="px-5 py-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-sm text-slate-500">
                Showing {{ $staff->count() }} records
            </p>
            <div class="overflow-x-auto">
                {{ $staff->links() }}
            </div>
        </div>
    </div>
</section>