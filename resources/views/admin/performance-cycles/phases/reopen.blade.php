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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Reopen: {{ $phase->label() }}</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">{{ $cycle->name }} — grant a specific scope access to this closed phase.</p>
                </div>
                <a href="{{ route('admin.performance-cycles.edit', $cycle) }}"
                   class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Back to Cycle
                </a>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl shadow-md">
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8 max-w-3xl">
                <form action="{{ route('admin.performance-cycles.phases.reopenings.store', [$cycle, $phase]) }}" method="POST">
                    @csrf

                    <div class="space-y-5">
                        <div>
                            <label for="scope_type" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Scope <span class="text-red-500">*</span></label>
                            <select name="scope_type" id="scope_type" required
                                    class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('scope_type') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                <option value="" disabled selected>Select scope</option>
                                @foreach (\App\Models\PerformanceCyclePhaseReopening::SCOPE_TYPES as $value => $label)
                                    <option value="{{ $value }}" {{ old('scope_type') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('scope_type')
                                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Subsidiary scope --}}
                        <div id="scope-subsidiary" class="hidden">
                            <label for="subsidiary_id" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Subsidiary</label>
                            <select name="subsidiary_id" id="subsidiary_id"
                                    class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                <option value="">Select subsidiary</option>
                                @foreach ($subsidiaries as $subsidiary)
                                    <option value="{{ $subsidiary->id }}" {{ (string) old('subsidiary_id') === (string) $subsidiary->id ? 'selected' : '' }}>{{ $subsidiary->name }}</option>
                                @endforeach
                            </select>
                            @error('subsidiary_id')
                                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Department scope --}}
                        <div id="scope-department" class="hidden space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Subsidiary</label>
                                <select id="dept_subsidiary_filter" class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                    <option value="">Select subsidiary</option>
                                    @foreach ($subsidiaries as $subsidiary)
                                        <option value="{{ $subsidiary->id }}">{{ $subsidiary->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Company</label>
                                <select id="dept_company_filter" class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700" disabled>
                                    <option value="">Select subsidiary first</option>
                                </select>
                            </div>
                            <div>
                                <label for="department_id" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Department</label>
                                <select name="department_id" id="department_id" class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700" disabled>
                                    <option value="">Select company first</option>
                                </select>
                                @error('department_id')
                                    <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Employee scope --}}
                        <div id="scope-employee" class="hidden space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Subsidiary (optional filter)</label>
                                <select id="emp_subsidiary_filter" class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                    <option value="">All subsidiaries</option>
                                    @foreach ($subsidiaries as $subsidiary)
                                        <option value="{{ $subsidiary->id }}">{{ $subsidiary->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Companies in this Subsidiary</label>
                                <select id="emp_company_filter" class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700" disabled>
                                    <option value="">Select a subsidiary above</option>
                                </select>
                                <p class="mt-1 text-xs text-gray-400">Shown for reference only — the employee list below covers the whole subsidiary.</p>
                            </div>
                            <div>
                                <label for="employee_id" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Employee <span class="text-red-500">*</span></label>
                                <select name="employee_id" id="employee_id" class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                    <option value="">Loading employees…</option>
                                </select>
                                @error('employee_id')
                                    <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="reopened_until" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Reopen Until (optional)</label>
                            <input type="date" name="reopened_until" id="reopened_until" value="{{ old('reopened_until') }}"
                                   class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                            <p class="mt-1 text-xs text-gray-400">Leave blank for no automatic expiry — revoke manually below when done.</p>
                        </div>

                        <div>
                            <label for="reason" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Reason</label>
                            <textarea name="reason" id="reason" rows="3"
                                      class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old('reason') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center gap-3">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Reopen Phase
                        </button>
                        <a href="{{ route('admin.performance-cycles.edit', $cycle) }}"
                           class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

            {{-- ── Active Reopenings ── --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md max-w-3xl">
                <div class="px-8 py-6 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Active Reopenings</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse ($phase->activeReopenings as $reopening)
                        <div class="px-8 py-5 flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">{{ $reopening->scopeLabel() }}</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Reopened by {{ $reopening->reopenedBy?->name ?? 'System' }} on {{ $reopening->created_at->format('d M Y') }}
                                    @if ($reopening->reopened_until)
                                        · until {{ $reopening->reopened_until->format('d M Y') }}
                                    @endif
                                    @if ($reopening->reason)
                                        · "{{ $reopening->reason }}"
                                    @endif
                                </p>
                            </div>
                            <form action="{{ route('admin.performance-cycles.phases.reopenings.destroy', [$cycle, $phase, $reopening]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Revoke this reopening?')"
                                        class="px-3 py-2 text-xs font-semibold text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                                    Revoke
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="px-8 py-10 text-center text-sm text-gray-400">No active reopenings for this phase.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <script>
    (function () {
        const scopeSelect = document.getElementById('scope_type');
        const panels = {
            organization: null,
            subsidiary: document.getElementById('scope-subsidiary'),
            department: document.getElementById('scope-department'),
            employee: document.getElementById('scope-employee'),
        };

        function showPanel(scope) {
            Object.values(panels).forEach(el => el && el.classList.add('hidden'));
            if (panels[scope]) panels[scope].classList.remove('hidden');
        }

        scopeSelect.addEventListener('change', () => showPanel(scopeSelect.value));
        showPanel(scopeSelect.value);

        function populateSelect(select, items, valueKey, labelKey, placeholder) {
            select.innerHTML = `<option value="">${placeholder}</option>`;
            items.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item[valueKey];
                opt.textContent = typeof labelKey === 'function' ? labelKey(item) : item[labelKey];
                select.appendChild(opt);
            });
        }

        function fetchJson(url, params) {
            const qs = new URLSearchParams(params).toString();
            return fetch(`${url}?${qs}`, { headers: { 'Accept': 'application/json' } }).then(r => r.json());
        }

        // ── Department scope chain ──
        const deptSubsidiary = document.getElementById('dept_subsidiary_filter');
        const deptCompany = document.getElementById('dept_company_filter');
        const deptSelect = document.getElementById('department_id');

        deptSubsidiary.addEventListener('change', function () {
            deptCompany.disabled = true;
            deptSelect.disabled = true;
            populateSelect(deptSelect, [], 'id', 'name', 'Select company first');
            if (! this.value) {
                populateSelect(deptCompany, [], 'id', 'name', 'Select subsidiary first');
                return;
            }
            fetchJson('{{ route("ajax.companies.by-subsidiary") }}', { subsidiary_id: this.value }).then(companies => {
                populateSelect(deptCompany, companies, 'id', 'name', 'Select company');
                deptCompany.disabled = false;
            });
        });

        deptCompany.addEventListener('change', function () {
            deptSelect.disabled = true;
            if (! this.value) {
                populateSelect(deptSelect, [], 'id', 'name', 'Select company first');
                return;
            }
            fetchJson('{{ route("ajax.departments.by-company") }}', { company_id: this.value }).then(departments => {
                populateSelect(deptSelect, departments, 'id', 'name', 'Select department');
                deptSelect.disabled = false;
            });
        });

        // ── Employee scope chain ──
        const empSubsidiary = document.getElementById('emp_subsidiary_filter');
        const empCompany = document.getElementById('emp_company_filter');
        const empSelect = document.getElementById('employee_id');

        // Employees are always filtered by subsidiary only — employee.company_id
        // isn't reliably populated, so using it to narrow the list silently drops
        // most real employees. The company dropdown below is reference-only.
        function loadEmployees() {
            const params = {};
            if (empSubsidiary.value) params.subsidiary_id = empSubsidiary.value;
            fetchJson('{{ route("ajax.employees.by-filters") }}', params).then(employees => {
                populateSelect(empSelect, employees, 'id', (e) => e.name, 'Select employee');
            });
        }

        empSubsidiary.addEventListener('change', function () {
            empCompany.disabled = true;
            populateSelect(empCompany, [], 'id', 'name', 'Select a subsidiary above');
            if (this.value) {
                fetchJson('{{ route("ajax.companies.by-subsidiary") }}', { subsidiary_id: this.value }).then(companies => {
                    populateSelect(empCompany, companies, 'id', 'name', 'No companies under this subsidiary');
                    empCompany.disabled = false;
                });
            }
            loadEmployees();
        });

        loadEmployees();
    })();
    </script>
</body>
</html>
