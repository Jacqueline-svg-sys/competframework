@php
    $role = $role ?? null;
    $companies = $companies ?? collect();
    $departments = $departments ?? collect();
    $jobGrades = $jobGrades ?? collect();
    $existingScores = $existingScores ?? collect();
@endphp

<div class="space-y-10">

    {{-- Section 1: Role Identification --}}
    <div>
        <div class="flex items-center gap-3 mb-5">
            <div class="w-8 h-8 rounded-xl bg-[#8B0000]/10 text-[#8B0000] flex items-center justify-center text-xs font-black">1</div>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Role Identification</h3>
        </div>

        <div class="space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Subsidiary</label>
                    <select name="subsidiary_id" id="subsidiary_id"
                            class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('subsidiary_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                        <option value="">— Select Subsidiary —</option>
                        @foreach($subsidiaries as $subsidiary)
                            <option value="{{ $subsidiary->id }}" {{ old('subsidiary_id', $role?->subsidiary_id) == $subsidiary->id ? 'selected' : '' }}>
                                {{ $subsidiary->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subsidiary_id')
                        <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Company</label>
                    <select name="company_id" id="company_id" {{ $companies->isEmpty() ? 'disabled' : '' }}
                            class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('company_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none disabled:opacity-50">
                        <option value="">{{ $companies->isEmpty() ? '— Select Subsidiary first —' : '— Select Company —' }}</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ old('company_id', $role?->company_id) == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('company_id')
                        <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Department</label>
                    <select name="department_id" id="department_id" {{ $departments->isEmpty() ? 'disabled' : '' }}
                            class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('department_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none disabled:opacity-50">
                        <option value="">{{ $departments->isEmpty() ? '— Select Company first —' : '— Select Department —' }}</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $role?->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Job Title <span class="text-red-500">*</span></label>
                    <input type="text" id="job_title_search" list="job-titles-list" autocomplete="off" required
                           value="{{ old('job_title', $role?->job_title) }}"
                           placeholder="Start typing to search…"
                           class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('job_title') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
                    <input type="hidden" name="job_title" id="job_title" value="{{ old('job_title', $role?->job_title) }}">
                    <datalist id="job-titles-list">
                        @foreach($jobTitles as $title)
                            <option value="{{ $title }}"></option>
                        @endforeach
                    </datalist>
                    <p class="mt-1 text-[10px] text-gray-400">Type to search job titles already in use across employees.</p>
                    @error('job_title')
                        <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Job Grade</label>
                    <select name="job_grade" id="job_grade"
                            class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('job_grade') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                        <option value="">— Select Job Grade —</option>
                        @foreach($jobGrades as $grade)
                            <option value="{{ $grade }}" {{ old('job_grade', $role?->job_grade) == $grade ? 'selected' : '' }}>
                                {{ $grade }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-[10px] text-gray-400">Populated from the grades of employees currently holding the job title above.</p>
                    @error('job_grade')
                        <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Notes</label>
                <textarea name="notes" rows="4"
                          placeholder="Add a note"
                          class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('notes') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('notes', $role?->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- Section 2: Criticality Scoring --}}
    <div>
        <div class="flex items-center gap-3 mb-5">
            <div class="w-8 h-8 rounded-xl bg-[#8B0000]/10 text-[#8B0000] flex items-center justify-center text-xs font-black">2</div>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Criticality Scoring</h3>
        </div>

        @if($dimensions->isEmpty())
            <div class="rounded-2xl border border-dashed border-gray-200 p-6 text-sm text-gray-500">
                No criticality dimensions configured yet.
                <a href="{{ route('admin.criticality-dimensions.create') }}" class="text-[#8B0000] font-semibold hover:underline">Add dimensions</a>
                first (up to 6, weights summing to 100%) before scoring roles.
            </div>
        @else
            <div class="space-y-4">
                @foreach($dimensions as $dimension)
                    @php
                        $currentScore = old("scores.$dimension->id", $existingScores[$dimension->id] ?? null);
                        $levelDescriptions = $dimension->levels->mapWithKeys(fn ($level) => [
                            (string) $level->score => ['description' => $level->name . ': ' . $level->definition],
                        ]);
                    @endphp
                    <div class="rounded-2xl border border-gray-200 bg-white/70 p-5"
                         x-data="{
                             hovered: null,
                             selected: {{ $currentScore !== null && $currentScore !== '' ? "'" . $currentScore . "'" : 'null' }},
                             descriptions: {{ \Illuminate\Support\Js::from($levelDescriptions) }},
                             get active() { return this.hovered ?? this.selected ?? null; },
                             get activeDesc() { return this.active !== null ? this.descriptions[this.active]?.description : null; }
                         }">
                        <div class="mb-3">
                            <p class="text-sm font-bold text-gray-900">{{ $dimension->name }}</p>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-0.5">Weight: {{ $dimension->weight }}%</p>
                            @if($dimension->definition)
                                <p class="text-xs text-gray-500 mt-2 leading-relaxed">{{ $dimension->definition }}</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-2 dimension-score-group" data-dimension-id="{{ $dimension->id }}" data-weight="{{ $dimension->weight }}">
                            @foreach($dimension->levels as $level)
                                @php $checked = (string) $currentScore === (string) $level->score; @endphp
                                <label class="cursor-pointer" @mouseenter="hovered = '{{ $level->score }}'" @mouseleave="hovered = null">
                                    <input type="radio" name="scores[{{ $dimension->id }}]" value="{{ $level->score }}" class="sr-only peer"
                                           @change="selected = '{{ $level->score }}'"
                                           {{ $checked ? 'checked' : '' }} required>
                                    <span class="flex items-center justify-center w-12 h-12 rounded-xl text-sm font-bold border-2 transition-all
                                        peer-checked:bg-[#8B0000] peer-checked:text-white peer-checked:border-[#8B0000]
                                        border-gray-200 text-gray-400 hover:border-[#8B0000] hover:text-[#8B0000]">
                                        {{ $level->score }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <div x-show="active !== null" x-transition class="mt-3 max-w-md">
                            <p class="text-xs text-gray-500 leading-relaxed" x-text="activeDesc"></p>
                        </div>
                        @error("scores.$dimension->id")
                            <p class="mt-2 text-xs text-red-500 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>

            <div class="mt-6 rounded-2xl bg-[#8B0000]/5 border border-[#8B0000]/10 px-5 py-4 flex items-center justify-between">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Weighted Average Score</span>
                <span id="weighted-score-total" class="text-2xl font-black text-[#8B0000]">— / 5</span>
            </div>

            <div id="scoring-validation-error" class="hidden mt-4 rounded-2xl px-5 py-4 border border-red-200 bg-red-50 flex items-center gap-3">
                <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
                <p id="scoring-validation-error-text" class="text-red-700 text-sm font-medium"></p>
            </div>
        @endif
    </div>

</div>

<script>
(function () {
    const subsidiarySelect = document.getElementById('subsidiary_id');
    const companySelect = document.getElementById('company_id');
    const departmentSelect = document.getElementById('department_id');
    const jobTitleSelect = document.getElementById('job_title');
    const jobTitleSearch = document.getElementById('job_title_search');
    const jobTitlesDatalist = document.getElementById('job-titles-list');
    const jobGradeSelect = document.getElementById('job_grade');

    function setOptions(select, items, labelFn, placeholder) {
        let html = `<option value="">${placeholder}</option>`;
        items.forEach(function (item) {
            html += `<option value="${item.id}">${labelFn(item)}</option>`;
        });
        select.innerHTML = html;
    }

    function refreshJobTitles() {
        if (!jobTitlesDatalist) return;
        const params = new URLSearchParams();
        if (subsidiarySelect.value) params.set('subsidiary_id', subsidiarySelect.value);
        if (companySelect.value) params.set('company_id', companySelect.value);
        if (departmentSelect.value) params.set('department_id', departmentSelect.value);

        fetch('{{ route("ajax.job-titles.by-filters") }}?' + params.toString())
            .then(function (response) { return response.json(); })
            .then(function (titles) {
                jobTitlesDatalist.innerHTML = '';
                titles.forEach(function (title) {
                    const option = document.createElement('option');
                    option.value = title;
                    jobTitlesDatalist.appendChild(option);
                });
            });
    }

    function refreshJobGrades() {
        if (!jobGradeSelect) return;
        const params = new URLSearchParams();
        if (subsidiarySelect.value) params.set('subsidiary_id', subsidiarySelect.value);
        if (companySelect.value) params.set('company_id', companySelect.value);
        if (departmentSelect.value) params.set('department_id', departmentSelect.value);
        if (jobTitleSelect.value) params.set('job_title', jobTitleSelect.value);

        if (!jobTitleSelect.value) {
            jobGradeSelect.innerHTML = '<option value="">— Select Job Grade —</option>';
            return;
        }

        const currentValue = jobGradeSelect.value;

        fetch('{{ route("ajax.job-grades.by-filters") }}?' + params.toString())
            .then(function (response) { return response.json(); })
            .then(function (grades) {
                let options = '<option value="">— Select Job Grade —</option>';
                grades.forEach(function (grade) {
                    const selected = String(grade) === String(currentValue) ? 'selected' : '';
                    options += `<option value="${grade}" ${selected}>${grade}</option>`;
                });
                jobGradeSelect.innerHTML = options;
            });
    }

    subsidiarySelect.addEventListener('change', function () {
        const subsidiaryId = this.value;
        departmentSelect.innerHTML = '<option value="">— Select Company first —</option>';
        departmentSelect.disabled = true;

        if (subsidiaryId) {
            companySelect.innerHTML = '<option value="">Loading…</option>';
            companySelect.disabled = true;
            fetch('{{ route("ajax.companies.by-subsidiary") }}?subsidiary_id=' + subsidiaryId)
                .then(function (response) { return response.json(); })
                .then(function (companies) {
                    setOptions(companySelect, companies, function (c) { return c.name; }, '— Select Company —');
                    companySelect.disabled = false;
                });
        } else {
            companySelect.innerHTML = '<option value="">— Select Subsidiary first —</option>';
            companySelect.disabled = true;
        }
        refreshJobTitles();
        refreshJobGrades();
    });

    companySelect.addEventListener('change', function () {
        const companyId = this.value;

        if (companyId) {
            departmentSelect.innerHTML = '<option value="">Loading…</option>';
            departmentSelect.disabled = true;
            fetch('{{ route("ajax.departments.by-company") }}?company_id=' + companyId)
                .then(function (response) { return response.json(); })
                .then(function (departments) {
                    setOptions(departmentSelect, departments, function (d) { return d.name; }, '— Select Department —');
                    departmentSelect.disabled = false;
                });
        } else {
            departmentSelect.innerHTML = '<option value="">— Select Company first —</option>';
            departmentSelect.disabled = true;
        }
        refreshJobTitles();
        refreshJobGrades();
    });

    departmentSelect.addEventListener('change', function () {
        refreshJobTitles();
        refreshJobGrades();
    });

    let jobTitleDebounce;
    jobTitleSearch.addEventListener('input', function () {
        jobTitleSelect.value = this.value;
        clearTimeout(jobTitleDebounce);
        jobTitleDebounce = setTimeout(refreshJobGrades, 300);
    });

    const totalEl = document.getElementById('weighted-score-total');
    function updateTotal() {
        if (!totalEl) return;
        let total = 0;
        let allSelected = true;
        document.querySelectorAll('.dimension-score-group').forEach(function (group) {
            const weight = parseFloat(group.dataset.weight) || 0;
            const checked = group.querySelector('input[type="radio"]:checked');
            if (!checked) { allSelected = false; return; }
            total += parseFloat(checked.value) * (weight / 100);
        });
        totalEl.textContent = allSelected ? total.toFixed(2) + ' / 5' : '— / 5';
    }

    document.querySelectorAll('.dimension-score-group input[type="radio"]').forEach(function (input) {
        input.addEventListener('change', updateTotal);
    });
    updateTotal();

    window.submitCriticalRole = function () {
        const form = document.getElementById('critical-role-form');
        const total = {{ $dimensions->count() }};
        const banner = document.getElementById('scoring-validation-error');
        const text = document.getElementById('scoring-validation-error-text');

        if (total > 0) {
            const scoredDimensions = new Set();
            form.querySelectorAll('.dimension-score-group input[type="radio"]:checked').forEach(function (input) {
                scoredDimensions.add(input.closest('.dimension-score-group').dataset.dimensionId);
            });

            if (scoredDimensions.size < total) {
                const missing = total - scoredDimensions.size;
                text.textContent = missing + ' dimension' + (missing === 1 ? ' has' : 's have') +
                    ' not been scored yet. Please score all dimensions before saving.';
                banner.classList.remove('hidden');
                banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
        }

        if (banner) banner.classList.add('hidden');
        form.submit();
    };
})();
</script>
