<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">New Successor Identification</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Select an employee, enter performance history, and the 9-Box classification will be calculated automatically.</p>
                </div>
                <a href="{{ route('admin.successor-identification.index') }}"
                   class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Back to List
                </a>
            </section>

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <h4 class="text-sm font-bold text-red-800 uppercase tracking-tight">Missing or Invalid Fields</h4>
                    </div>
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8 max-w-4xl">
                <form action="{{ route('admin.successor-identification.store') }}" method="POST">
                    @csrf

                    {{-- Section 1: Employee Selection & Auto-Population --}}
                    <div class="space-y-5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-[#8B0000]/10 text-[#8B0000] flex items-center justify-center text-xs font-black">1</div>
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Employee Selection</h3>
                        </div>

                        @php
                            $oldEmployee = $employees->firstWhere('id', (int) old('employee_id'));
                        @endphp

                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Employee <span class="text-red-500">*</span></label>
                            <input type="text" id="employee_search" list="employees-list" autocomplete="off" required
                                   value="{{ $oldEmployee?->full_name }}"
                                   placeholder="Start typing a name to search…"
                                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('employee_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
                            <input type="hidden" name="employee_id" id="employee_id" value="{{ old('employee_id') }}">
                            <datalist id="employees-list">
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->full_name }}"
                                            data-employee-db-id="{{ $employee->id }}"
                                            data-employee-code="{{ $employee->employee_id ?? '—' }}"
                                            data-subsidiary="{{ $employee->subsidiary?->name ?? '—' }}"
                                            data-business-unit="{{ $employee->company?->name ?? '—' }}"
                                            data-department="{{ $employee->department?->name ?? '—' }}"
                                            data-job-title="{{ $employee->job_title ?? '—' }}"
                                            data-job-grade="{{ $employee->job_grade ?? '—' }}"
                                            data-employment-type="{{ $employee->employment_type ?? '—' }}"
                                            data-employment-status="{{ ucfirst(str_replace('_', ' ', $employee->employment_status)) }}"
                                            data-hire-date="{{ $employee->hire_date?->format('M j, Y') ?? '—' }}"
                                            data-years-of-service="{{ $employee->years_of_service !== null ? $employee->years_of_service . ' yrs' : '—' }}"
                                            data-manager="{{ $employee->manager?->name ?? '—' }}"></option>
                                @endforeach
                            </datalist>
                            <p class="mt-1 text-[10px] text-gray-400">Type a name to search. Only employees without an existing identification profile are listed.</p>
                            @error('employee_id')
                                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="employee-profile-card" class="hidden rounded-2xl border border-[#8B0000]/10 bg-[#8B0000]/5 px-5 py-4">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Employee Profile (read-only, from HRIS)</p>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach([
                                    'profile-employee-code' => 'Employee ID',
                                    'profile-subsidiary' => 'Subsidiary',
                                    'profile-business-unit' => 'Business Unit',
                                    'profile-department' => 'Department',
                                    'profile-job-title' => 'Job Title',
                                    'profile-job-grade' => 'Job Grade',
                                    'profile-employment-type' => 'Employment Type',
                                    'profile-employment-status' => 'Employment Status',
                                    'profile-hire-date' => 'Date of Employment',
                                    'profile-years-of-service' => 'Years of Service',
                                    'profile-manager' => 'Current Line Manager',
                                ] as $id => $label)
                                    <div>
                                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">{{ $label }}</p>
                                        <p id="{{ $id }}" class="text-sm font-semibold text-gray-800 mt-0.5">—</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Performance Assessment --}}
                    <div class="space-y-5 mt-10">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-[#8B0000]/10 text-[#8B0000] flex items-center justify-center text-xs font-black">2</div>
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Performance Assessment</h3>
                        </div>
                        <p class="text-xs text-gray-500">Enter the score (%) for each completed performance cycle on record. If Years 2–4 are all filled in, their average determines the Performance Rating; otherwise whichever years you do have are averaged instead.</p>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                            @for($year = 1; $year <= 4; $year++)
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Year {{ $year }} Score (%)</label>
                                    <input type="number" name="performance_year_{{ $year }}" id="performance_year_{{ $year }}" min="0" max="100"
                                           value="{{ old('performance_year_' . $year) }}"
                                           placeholder="0–100"
                                           class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('performance_year_' . $year) ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
                                    @error('performance_year_' . $year)
                                        <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endfor
                        </div>

                        <div class="rounded-2xl bg-[#8B0000]/5 border border-[#8B0000]/10 px-5 py-4">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Average Performance Score</p>
                            <p id="avg-performance-score" class="text-lg font-black text-gray-400">—</p>
                            <p id="performance-rating-desc" class="text-xs text-gray-500 mt-1">Enter at least one year's score to calculate.</p>
                        </div>
                    </div>

                    <div class="mt-10 flex items-center gap-3">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Save
                        </button>
                        <a href="{{ route('admin.successor-identification.index') }}"
                           class="px-5 py-2.5 text-gray-500 text-sm font-semibold hover:text-gray-700 transition-all">
                            Cancel
                        </a>
                    </div>
                    <p class="mt-3 text-[11px] text-gray-400">Saved as a draft. You can finalize and add them to the Succession Pipeline from their profile page afterward.</p>
                </form>
            </div>
        </div>
    </main>

    <script>
        (function () {
            const search = document.getElementById('employee_search');
            const hidden = document.getElementById('employee_id');
            const datalist = document.getElementById('employees-list');
            const card = document.getElementById('employee-profile-card');
            const options = [...datalist.options];

            const fieldMap = {
                'profile-employee-code': 'employeeCode',
                'profile-subsidiary': 'subsidiary',
                'profile-business-unit': 'businessUnit',
                'profile-department': 'department',
                'profile-job-title': 'jobTitle',
                'profile-job-grade': 'jobGrade',
                'profile-employment-type': 'employmentType',
                'profile-employment-status': 'employmentStatus',
                'profile-hire-date': 'hireDate',
                'profile-years-of-service': 'yearsOfService',
                'profile-manager': 'manager',
            };

            function findMatch(value) {
                return options.find(option => option.value === value) || null;
            }

            function updateProfile() {
                const match = findMatch(search.value);

                if (!match) {
                    hidden.value = '';
                    card.classList.add('hidden');
                    return;
                }

                hidden.value = match.dataset.employeeDbId;
                Object.entries(fieldMap).forEach(([elementId, dataKey]) => {
                    const el = document.getElementById(elementId);
                    if (el) el.textContent = match.dataset[dataKey] || '—';
                });
                card.classList.remove('hidden');
            }

            search.addEventListener('input', updateProfile);
            search.addEventListener('focus', function () {
                this.dataset.prevValue = this.value;
                this.value = '';
                updateProfile();
            });
            search.addEventListener('blur', function () {
                if (this.value === '' && this.dataset.prevValue) {
                    this.value = this.dataset.prevValue;
                }
                updateProfile();
            });

            updateProfile();
        })();

        (function () {
            const yearInputs = [1, 2, 3, 4].map(year => document.getElementById('performance_year_' + year));
            const avgEl = document.getElementById('avg-performance-score');
            const descEl = document.getElementById('performance-rating-desc');

            function ratingForScore(score) {
                if (score >= 80) return 'High Performance';
                if (score >= 60) return 'Moderate Performance';
                return 'Low Performance';
            }

            // Mirrors SuccessorIdentification::averagePerformanceScore() —
            // prefers the standard Year 2-4 average when all three are
            // filled, otherwise falls back to averaging whichever years
            // are filled in (including Year 1).
            function updateAverage() {
                const [y1, y2, y3, y4] = yearInputs.map(el => el.value === '' ? null : parseFloat(el.value));

                let avg = null;
                if (y2 !== null && !isNaN(y2) && y3 !== null && !isNaN(y3) && y4 !== null && !isNaN(y4)) {
                    avg = (y2 + y3 + y4) / 3;
                } else {
                    const filled = [y1, y2, y3, y4].filter(v => v !== null && !isNaN(v));
                    if (filled.length > 0) {
                        avg = filled.reduce((a, b) => a + b, 0) / filled.length;
                    }
                }

                if (avg === null) {
                    avgEl.textContent = '—';
                    avgEl.classList.add('text-gray-400');
                    descEl.textContent = "Enter at least one year's score to calculate.";
                    return;
                }

                avgEl.textContent = avg.toFixed(1) + '%';
                avgEl.classList.remove('text-gray-400');
                descEl.textContent = ratingForScore(avg) + ' — this will be saved as the Performance Rating and Succession Readiness.';
            }

            yearInputs.forEach(el => el.addEventListener('input', updateAverage));
            updateAverage();
        })();
    </script>
</body>
</html>
