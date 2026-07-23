@php $successor = $successor ?? null; @endphp

<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Critical Role --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Critical Role <span class="text-red-500">*</span></label>
            <select name="critical_role_id" id="critical_role_id"
                    class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('critical_role_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                <option value="">— Select Role —</option>
                @foreach($roles as $r)
                    <option value="{{ $r->id }}"
                            data-job-title="{{ $r->job_title }}"
                            data-job-grade="{{ $r->job_grade }}"
                            {{ old('critical_role_id', $successor?->critical_role_id) == $r->id ? 'selected' : '' }}>
                        {{ $r->job_title }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-[10px] text-gray-400">Selecting a role loads every employee who currently holds that job title below.</p>
            @error('critical_role_id')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        {{-- Successor Employee --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Successor <span class="text-red-500">*</span></label>
            <select name="employee_id" id="employee_id"
                    class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('employee_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                <option value="">— Select Employee —</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}"
                            data-job-title="{{ $employee->job_title }}"
                            data-job-grade="{{ $employee->job_grade }}"
                            data-department="{{ $employee->department?->name }}"
                            data-company="{{ $employee->company?->name }}"
                            data-subsidiary="{{ $employee->subsidiary?->name }}"
                            {{ old('employee_id', $successor?->employee_id) == $employee->id ? 'selected' : '' }}>
                        {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
            @error('employee_id')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Employee details card --}}
    <div id="employee-details-card" class="hidden rounded-2xl border border-[#8B0000]/10 bg-[#8B0000]/5 px-5 py-4">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Current Employee Details</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest">Job Title</p>
                <p id="detail-job-title" class="text-sm font-semibold text-gray-800 mt-0.5">—</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest">Job Grade</p>
                <p id="detail-job-grade" class="text-sm font-semibold text-gray-800 mt-0.5">—</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest">Subsidiary / Company</p>
                <p id="detail-subsidiary-company" class="text-sm font-semibold text-gray-800 mt-0.5">—</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest">Department</p>
                <p id="detail-department" class="text-sm font-semibold text-gray-800 mt-0.5">—</p>
            </div>
        </div>
    </div>

    {{-- Target Job Title & Grade --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Target Job /Critical Role</label>
            <input type="text" id="target_job_title_search" list="target-job-title-list" autocomplete="off"
                   value="{{ old('target_job_title', $successor?->target_job_title) }}"
                   placeholder=" Select a job title or type to search…"
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('target_job_title') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
            <input type="hidden" name="target_job_title" id="target_job_title" value="{{ old('target_job_title', $successor?->target_job_title) }}">
            <datalist id="target-job-title-list">
                @foreach($jobTitles as $title)
                    <option value="{{ $title }}"></option>
                @endforeach
            </datalist>
            <p class="mt-1 text-[10px] text-gray-400">
                The role this successor is being groomed for. Defaults to the selected critical role's title; descriptive only — doesn't affect the readiness calculation.
            </p>
            @error('target_job_title')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Target Job Grade</label>
            <input type="text" id="target_job_grade_search" list="target-job-grade-list" autocomplete="off"
                   value="{{ old('target_job_grade', $successor?->target_job_grade) }}"
                   placeholder=" Select a job grade or type to search…"
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('target_job_grade') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
            <input type="hidden" name="target_job_grade" id="target_job_grade" value="{{ old('target_job_grade', $successor?->target_job_grade) }}">
            <datalist id="target-job-grade-list">
                @foreach($jobGrades as $grade)
                    <option value="{{ $grade }}"></option>
                @endforeach
            </datalist>
            <p class="mt-1 text-[10px] text-gray-400">
                Defaults to the selected critical role's grade; type to search for a different one.
                Required competencies for the readiness assessment come from this grade — not the employee's current one.
            </p>
            @error('target_job_grade')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Assess Competencies --}}
    @if($successor)
        <div class="rounded-2xl border border-[#8B0000]/10 bg-[#8B0000]/5 px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-gray-800">Competency-based readiness scoring and notes now live on the Assess page.</p>
                <p class="text-xs text-gray-500 mt-0.5">Score this successor against each competency required for the target job grade to generate their readiness level.</p>
            </div>
            <a href="{{ route('admin.successors.assess', $successor) }}"
               class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95 shrink-0">
                Assess Competencies
            </a>
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-gray-200 px-5 py-4 text-sm text-gray-500">
            Save this successor first — you will be taken straight to score their readiness against each required competency.
        </div>
    @endif

</div>

<script>
(function () {
    const roleSelect = document.getElementById('critical_role_id');
    const employeeSelect = document.getElementById('employee_id');
    const detailsCard = document.getElementById('employee-details-card');

    // Wires a text+datalist pair so it behaves like a combobox: typing filters
    // suggestions, and focusing an already-filled field clears it first so the
    // full option list shows again (datalist otherwise filters by current text),
    // restoring the prior value on blur if nothing new was chosen.
    function setupSearchableField(searchId, hiddenId, datalistId) {
        const search = document.getElementById(searchId);
        const hidden = document.getElementById(hiddenId);
        const options = [...document.getElementById(datalistId).options].map(o => o.value);

        search.addEventListener('input', function () {
            hidden.value = this.value;
        });
        search.addEventListener('focus', function () {
            this.dataset.prevValue = this.value;
            this.value = '';
        });
        search.addEventListener('blur', function () {
            if (this.value === '' && this.dataset.prevValue) {
                this.value = this.dataset.prevValue;
                hidden.value = this.dataset.prevValue;
            }
        });

        return { search, hidden, options };
    }

    const targetTitleField = setupSearchableField('target_job_title_search', 'target_job_title', 'target-job-title-list');
    const targetGradeField = setupSearchableField('target_job_grade_search', 'target_job_grade', 'target-job-grade-list');

    function setDetail(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = value || '—';
    }

    function updateEmployeeDetails() {
        const option = employeeSelect.options[employeeSelect.selectedIndex];
        if (!option || !option.value) {
            detailsCard.classList.add('hidden');
            return;
        }
        setDetail('detail-job-title', option.dataset.jobTitle);
        setDetail('detail-job-grade', option.dataset.jobGrade);
        const subsidiaryCompany = [option.dataset.subsidiary, option.dataset.company].filter(Boolean).join(' / ');
        setDetail('detail-subsidiary-company', subsidiaryCompany);
        setDetail('detail-department', option.dataset.department);
        detailsCard.classList.remove('hidden');
    }

    function refreshEmployees(preserveValue) {
        const roleOption = roleSelect.options[roleSelect.selectedIndex];
        const jobTitle = roleOption ? roleOption.dataset.jobTitle : '';

        if (!jobTitle) {
            employeeSelect.innerHTML = '<option value="">— Select Employee —</option>';
            detailsCard.classList.add('hidden');
            return;
        }

        const currentValue = preserveValue ? employeeSelect.value : '';

        fetch('{{ route("ajax.employees.by-filters") }}?job_title=' + encodeURIComponent(jobTitle))
            .then(function (response) { return response.json(); })
            .then(function (employees) {
                let options = '<option value="">— Select Employee —</option>';
                employees.forEach(function (employee) {
                    const selected = String(employee.id) === String(currentValue) ? 'selected' : '';
                    options += `<option value="${employee.id}"
                        data-job-title="${employee.job_title || ''}"
                        data-job-grade="${employee.job_grade || ''}"
                        data-department="${employee.department || ''}"
                        data-company="${employee.company || ''}"
                        data-subsidiary="${employee.subsidiary || ''}"
                        ${selected}>${employee.name} (${employee.email})</option>`;
                });
                employeeSelect.innerHTML = options;
                updateEmployeeDetails();
            });
    }

    roleSelect.addEventListener('change', function () {
        refreshEmployees(false);

        const roleOption = this.options[this.selectedIndex];
        const roleTitle = roleOption ? roleOption.dataset.jobTitle : '';
        const roleGrade = roleOption ? roleOption.dataset.jobGrade : '';

        if (roleTitle && targetTitleField.options.includes(roleTitle)) {
            targetTitleField.search.value = roleTitle;
            targetTitleField.hidden.value = roleTitle;
        }
        if (roleGrade && targetGradeField.options.includes(roleGrade)) {
            targetGradeField.search.value = roleGrade;
            targetGradeField.hidden.value = roleGrade;
        }
    });

    employeeSelect.addEventListener('change', updateEmployeeDetails);

    updateEmployeeDetails();
})();
</script>
