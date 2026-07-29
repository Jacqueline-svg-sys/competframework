<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 max-w-4xl mx-auto w-full space-y-6 pb-16">

            {{-- Page Header --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Edit Employee</h1>
                    <p class="text-gray-500 mt-1">Updating profile for: <span class="text-[#8B0000] font-semibold">{{ $employee->first_name }} {{ $employee->last_name }}</span></p>
                </div>
                <a href="{{ route('admin.employees.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#8B0000] transition-colors bg-white px-4 py-2 rounded-xl border border-gray-100 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to List
                </a>
            </section>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <h4 class="text-sm font-bold text-red-800 uppercase tracking-tight">Missing Required Fields</h4>
                    </div>
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.employees.update', $employee) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Section 1: Personal Information --}}
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-[#8B0000]/10 rounded-2xl flex items-center justify-center text-[#8B0000]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">Personal Information</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">First Name *</label>
                            <input type="text" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Last Name *</label>
                            <input type="text" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Employee ID</label>
                            <input type="text" name="employee_id" value="{{ old('employee_id', $employee->employee_id) }}"
                                   placeholder="e.g. EMP-100"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $employee->email) }}"
                                   placeholder="name@company.com"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                    </div>
                </div>

                {{-- Section 2: Organizational Placement --}}
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-[#8B0000]/10 rounded-2xl flex items-center justify-center text-[#8B0000]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">Organizational Placement</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Subsidiary *</label>
                            <select name="subsidiary_id" id="subsidiary_id" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none">
                                @foreach($subsidiaries as $subsidiary)
                                    <option value="{{ $subsidiary->id }}" {{ old('subsidiary_id', $employee->subsidiary_id) == $subsidiary->id ? 'selected' : '' }}>
                                        {{ $subsidiary->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Company *</label>
                            <select name="company_id" id="company_id" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none">
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}" {{ old('company_id', $employee->company_id) == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Department *</label>
                            <select name="department_id" id="department_id" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none">
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Section 3: Job Details & Milestones --}}
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-[#8B0000]/10 rounded-2xl flex items-center justify-center text-[#8B0000]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">Job Details & Milestones</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Job Title</label>
                            <input type="text" name="job_title" value="{{ old('job_title', $employee->job_title) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Job Grade</label>
                            <input type="text" name="job_grade" value="{{ old('job_grade', $employee->job_grade) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Status *</label>
                            <select name="employment_status" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none">
                                <option value="active"     {{ old('employment_status', $employee->employment_status) == 'active'     ? 'selected' : '' }}>Active</option>
                                <option value="inactive"   {{ old('employment_status', $employee->employment_status) == 'inactive'   ? 'selected' : '' }}>Inactive</option>
                                <option value="on_leave"   {{ old('employment_status', $employee->employment_status) == 'on_leave'   ? 'selected' : '' }}>On Leave</option>
                                <option value="terminated" {{ old('employment_status', $employee->employment_status) == 'terminated' ? 'selected' : '' }}>Terminated</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Employment Type</label>
                            <select name="employment_type"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none">
                                <option value="">— Select Type —</option>
                                <option value="Permanent" {{ old('employment_type', $employee->employment_type) == 'Permanent' ? 'selected' : '' }}>Permanent</option>
                                <option value="Contract"  {{ old('employment_type', $employee->employment_type) == 'Contract'  ? 'selected' : '' }}>Contract</option>
                                <option value="Temporary" {{ old('employment_type', $employee->employment_type) == 'Temporary' ? 'selected' : '' }}>Temporary</option>
                                <option value="Intern"    {{ old('employment_type', $employee->employment_type) == 'Intern'    ? 'selected' : '' }}>Intern</option>
                                <option value="Probation" {{ old('employment_type', $employee->employment_type) == 'Probation' ? 'selected' : '' }}>Probation</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">User Category</label>
                            <select name="user_category"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none">
                                <option value="">— None —</option>
                                <optgroup label="L&D Groups">
                                    <option value="L&D Group 1" {{ old('user_category', $employee->user_category) == 'L&D Group 1' ? 'selected' : '' }}>L&D Group 1</option>
                                    <option value="L&D Group 2" {{ old('user_category', $employee->user_category) == 'L&D Group 2' ? 'selected' : '' }}>L&D Group 2</option>
                                </optgroup>
                                <optgroup label="GIP Groups">
                                    <option value="GIP Group 1" {{ old('user_category', $employee->user_category) == 'GIP Group 1' ? 'selected' : '' }}>GIP Group 1</option>
                                    <option value="GIP Group 2" {{ old('user_category', $employee->user_category) == 'GIP Group 2' ? 'selected' : '' }}>GIP Group 2</option>
                                </optgroup>
                                <optgroup label="All Users">
                                    <option value="All Users"                      {{ old('user_category', $employee->user_category) == 'All Users'                      ? 'selected' : '' }}>All Users</option>
                                    <option value="All Users - Without GIPs"       {{ old('user_category', $employee->user_category) == 'All Users - Without GIPs'       ? 'selected' : '' }}>All Users - Without GIPs</option>
                                    <option value="All Udemy Users"                {{ old('user_category', $employee->user_category) == 'All Udemy Users'                ? 'selected' : '' }}>All Udemy Users</option>
                                    <option value="All Udemy Users - Without GIPs" {{ old('user_category', $employee->user_category) == 'All Udemy Users - Without GIPs' ? 'selected' : '' }}>All Udemy Users - Without GIPs</option>
                                    <option value="All Non-Udemy Users"            {{ old('user_category', $employee->user_category) == 'All Non-Udemy Users'            ? 'selected' : '' }}>All Non-Udemy Users</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Date of Birth</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $employee->date_of_birth) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Hire Date</label>
                            <input type="date" name="hire_date" value="{{ old('hire_date', $employee->hire_date) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                    </div>
                </div>

                {{-- Section 4: Access & Reporting --}}
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-[#8B0000]/10 rounded-2xl flex items-center justify-center text-[#8B0000]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">Access & Reporting</h4>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Assigned Manager</label>
                        <select name="manager_id"
                                class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none">
                            <option value="">— No Manager Assigned —</option>
                            @foreach($managers as $manager)
                                <option value="{{ $manager->id }}" {{ old('manager_id', $employee->manager_id) == $manager->id ? 'selected' : '' }}>
                                    {{ $manager->name }} ({{ $manager->email }})
                                </option>
                            @endforeach
                        </select>
                        @if($employee->manager_id)
                            <div class="mt-3 flex items-center gap-2 px-3 py-2 bg-[#8B0000]/5 rounded-xl border border-[#8B0000]/10">
                                <div class="w-2 h-2 bg-[#8B0000] rounded-full"></div>
                                <p class="text-[11px] font-bold text-[#8B0000] uppercase tracking-wider">
                                    Currently managed by: {{ $managers->firstWhere('id', $employee->manager_id)?->name ?? 'Unknown' }}
                                </p>
                            </div>
                        @endif

                        @if($employee->managerChanges->isNotEmpty())
                            <div class="mt-4">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Reporting Line History</p>
                                <div class="space-y-2">
                                    @foreach($employee->managerChanges as $change)
                                        <div class="flex items-center justify-between gap-3 px-3 py-2 bg-gray-50 rounded-xl border border-gray-100 text-[11px] text-gray-600">
                                            <span>
                                                {{ $change->previousManager?->name ?? 'No Manager' }}
                                                <span class="text-gray-400">&rarr;</span>
                                                {{ $change->newManager?->name ?? 'No Manager' }}
                                            </span>
                                            <span class="text-gray-400 whitespace-nowrap">
                                                {{ $change->created_at->format('d M Y H:i') }}
                                                @if($change->changedBy)
                                                    by {{ $change->changedBy->name }}
                                                @endif
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Administrative Notes</label>
                        <textarea name="notes" rows="4"
                                  class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none resize-none">{{ old('notes', $employee->notes) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Linked System User</label>
                        <select name="user_id"
                                class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-800 focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none">
                            <option value="">— No User Linked —</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $employee->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @if($employee->user)
                            <div class="mt-3 flex items-center gap-2 px-3 py-2 bg-[#8B0000]/5 rounded-xl border border-[#8B0000]/10">
                                <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                <p class="text-[11px] font-bold text-[#8B0000] uppercase tracking-wider">
                                    Linked to: {{ $employee->user->name }} ({{ $employee->user->email }})
                                </p>
                            </div>
                        @endif
                        <p class="mt-2 text-[10px] text-gray-400">Link this employee profile to a system user account so they can log in and view their assessments.</p>
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="flex items-center justify-end gap-4 pt-2">
                    <a href="{{ route('admin.employees.index') }}"
                       class="px-8 py-3 text-sm font-bold text-gray-500 hover:text-gray-800 transition-all">
                        Cancel
                    </a>
                    <button type="submit"
                            class="bg-[#8B0000] text-white font-bold px-12 py-3 rounded-3xl shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] active:scale-[0.98] transition-all">
                        Update Employee
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#subsidiary_id').change(function() {
                let subsidiaryId = $(this).val();
                $('#company_id').html('<option value="">Loading...</option>').prop('disabled', true);
                $('#department_id').html('<option value="">— Select Company first —</option>').prop('disabled', true);

                if (subsidiaryId) {
                    $.get('{{ route("ajax.companies.by-subsidiary") }}', { subsidiary_id: subsidiaryId }, function(data) {
                        let options = '<option value="">— Select Company —</option>';
                        $.each(data, function(index, company) {
                            options += `<option value="${company.id}">${company.name}</option>`;
                        });
                        $('#company_id').html(options).prop('disabled', false);
                    });
                } else {
                    $('#company_id').html('<option value="">— Select Subsidiary first —</option>');
                    $('#department_id').html('<option value="">— Select Company first —</option>');
                }
            });

            $('#company_id').change(function() {
                let companyId = $(this).val();
                $('#department_id').html('<option value="">Loading...</option>').prop('disabled', true);

                if (companyId) {
                    $.get('{{ route("ajax.departments.by-company") }}', { company_id: companyId }, function(data) {
                        let options = '<option value="">— Select Department —</option>';
                        $.each(data, function(index, dept) {
                            let selected = (dept.id == {{ $employee->department_id }}) ? 'selected' : '';
                            options += `<option value="${dept.id}" ${selected}>${dept.name}</option>`;
                        });
                        $('#department_id').html(options).prop('disabled', false);
                    });
                } else {
                    $('#department_id').html('<option value="">— Select Company first —</option>');
                }
            });
        });
    </script>
</body>
</html>