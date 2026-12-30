<!-- Add Staff Modal -->
<div id="addStaffModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-xl max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">Add new staff member</h3>
            <button type="button" onclick="closeModal('addStaffModal')" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>
        </div>
        <form method="POST" action="{{ route('staff.store') }}" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Staff ID *</label>
                    <input type="text" name="staff_id" value="{{ old('staff_id') }}" placeholder="STF-334" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Jane Doe" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="jane.doe@company.com" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 123-4567"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Department *</label>
                    <select name="department_id" required
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        <option value="">Select department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ (string) old('department_id') === (string) $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Position *</label>
                    <input type="text" name="position" value="{{ old('position') }}" placeholder="Software Engineer" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Join Date *</label>
                    <input type="date" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status *</label>
                    <select name="status" required
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        @foreach(['Active', 'On leave', 'Inactive'] as $st)
                            <option value="{{ $st }}" {{ old('status', 'Active') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-slate-100">
                <button type="button" onclick="closeModal('addStaffModal')" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#6356E5] hover:bg-[#4F42CC] text-white text-sm font-semibold shadow-sm">
                    Save staff member
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Staff Modal -->
<div id="editStaffModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-xl max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">Edit staff member</h3>
            <button type="button" onclick="closeModal('editStaffModal')" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>
        </div>
        <form id="editStaffForm" method="POST" action="" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Staff ID *</label>
                    <input id="edit_staff_id" type="text" name="staff_id" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
                    <input id="edit_name" type="text" name="name" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                    <input id="edit_email" type="email" name="email" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Phone</label>
                    <input id="edit_phone" type="text" name="phone"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Department *</label>
                    <select id="edit_department_id" name="department_id" required
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Position *</label>
                    <input id="edit_position" type="text" name="position" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Join Date *</label>
                    <input id="edit_join_date" type="date" name="join_date" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status *</label>
                    <select id="edit_status" name="status" required
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6356E5]/20 focus:border-[#6356E5]">
                        <option value="Active">Active</option>
                        <option value="On leave">On leave</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="pt-3 flex items-center justify-end gap-2.5 border-t border-slate-100">
                <button type="button" onclick="closeModal('editStaffModal')" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#6356E5] hover:bg-[#4F42CC] text-white text-sm font-semibold shadow-sm">
                    Update staff member
                </button>
            </div>
        </form>
    </div>
</div>

<!-- View Staff Modal -->
<div id="viewStaffModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">Employee details</h3>
            <button type="button" onclick="closeModal('viewStaffModal')" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>
        </div>
        <div class="p-6 space-y-3 text-sm">
            <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Staff ID</span>
                <span id="view_staff_id" class="font-mono font-semibold text-slate-800"></span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Name</span>
                <span id="view_name" class="font-semibold text-slate-900"></span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Email</span>
                <span id="view_email" class="text-slate-800"></span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Phone</span>
                <span id="view_phone" class="text-slate-800"></span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Department</span>
                <span id="view_department" class="text-slate-800"></span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Position</span>
                <span id="view_position" class="text-slate-800"></span>
            </div>
            <div class="flex justify-between py-1.5 border-b border-slate-100">
                <span class="text-slate-500">Join Date</span>
                <span id="view_join_date" class="text-slate-800"></span>
            </div>
            <div class="flex justify-between py-1.5">
                <span class="text-slate-500">Status</span>
                <span id="view_status" class="font-semibold text-slate-800"></span>
            </div>
        </div>
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button type="button" onclick="closeModal('viewStaffModal')" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">
                Close
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    function openAddStaffModal() {
        openModal('addStaffModal');
    }

    function openEditStaffModal(member) {
        document.getElementById('editStaffForm').action = "{{ url('/staff') }}/" + member.id;
        document.getElementById('edit_staff_id').value = member.staff_id || '';
        document.getElementById('edit_name').value = member.name || '';
        document.getElementById('edit_email').value = member.email || '';
        document.getElementById('edit_phone').value = member.phone || '';
        document.getElementById('edit_department_id').value = member.department_id || '';
        document.getElementById('edit_position').value = member.position || '';
        document.getElementById('edit_join_date').value = member.join_date || '';
        document.getElementById('edit_status').value = member.status || 'Active';
        openModal('editStaffModal');
    }

    function openViewStaffModal(member) {
        document.getElementById('view_staff_id').textContent = member.staff_id || '—';
        document.getElementById('view_name').textContent = member.name || '—';
        document.getElementById('view_email').textContent = member.email || '—';
        document.getElementById('view_phone').textContent = member.phone || '—';
        document.getElementById('view_department').textContent = member.department || '—';
        document.getElementById('view_position').textContent = member.position || '—';
        document.getElementById('view_join_date').textContent = member.join_date || '—';
        document.getElementById('view_status').textContent = member.status || '—';
        openModal('viewStaffModal');
    }
</script>
@endpush
