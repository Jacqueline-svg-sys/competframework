<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">
    @include('components.nav')
    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>
        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            {{-- Page Header --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Dashboard</h1>
                    <p class="text-gray-500 mt-1">Overview of competency assessments and employee performance.</p>
                </div>
                <div class="flex items-center gap-3 self-start sm:self-auto">
                    <a href="{{ route('admin.dashboard.export', request()->query()) }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download Excel
                    </a>
                    <a href="{{ route('admin.dashboard.export-pdf', request()->query()) }}"
                       class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-[#8B0000] text-sm font-semibold px-5 py-2.5 rounded-xl border border-[#8B0000] shadow-sm transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        Download PDF
                    </a>
                </div>
            </section>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl flex items-center gap-3">
                    <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Cascading Filters --}}
            <form method="GET"
                  class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl"
                  x-data="{
                      subsidiaryId: '{{ request('subsidiary_id') }}',
                      companyId:    '{{ request('company_id') }}',
                      departmentId: '{{ request('department_id') }}',
                      jobGrade:     '{{ request('job_grade') }}',

                      allCompanies:   {{ Js::from($companies->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'subsidiary_id' => $c->subsidiary_id])) }},
                      allDepartments: {{ Js::from($departments->map(fn($d) => ['id' => $d->id, 'name' => $d->name, 'company_id' => $d->company_id])) }},
                      allJobGrades:   {{ Js::from($jobGrades->map(fn($e) => ['grade' => $e->job_grade, 'subsidiary_id' => $e->subsidiary_id, 'company_id' => $e->company_id, 'department_id' => $e->department_id])) }},

                      get filteredCompanies() {
                          if (!this.subsidiaryId) return this.allCompanies;
                          return this.allCompanies.filter(c => String(c.subsidiary_id) === String(this.subsidiaryId));
                      },

                      get filteredDepartments() {
                          if (this.companyId) {
                              return this.allDepartments.filter(d => String(d.company_id) === String(this.companyId));
                          }
                          if (this.subsidiaryId) {
                              const companyIds = this.filteredCompanies.map(c => String(c.id));
                              return this.allDepartments.filter(d => companyIds.includes(String(d.company_id)));
                          }
                          return this.allDepartments;
                      },

                      get filteredJobGrades() {
                          let grades = this.allJobGrades;
                          if (this.subsidiaryId)  grades = grades.filter(g => String(g.subsidiary_id)  === String(this.subsidiaryId));
                          if (this.companyId)     grades = grades.filter(g => String(g.company_id)     === String(this.companyId));
                          if (this.departmentId)  grades = grades.filter(g => String(g.department_id)  === String(this.departmentId));
                          const seen = new Set();
                          return grades.filter(g => seen.has(g.grade) ? false : seen.add(g.grade));
                      },

                      onSubsidiaryChange() {
                          this.companyId    = '';
                          this.departmentId = '';
                          this.jobGrade     = '';
                      },

                      onCompanyChange() {
                          this.departmentId = '';
                          this.jobGrade     = '';
                      },

                      onDepartmentChange() {
                          this.jobGrade = '';
                      }
                  }">

                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Filter</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    {{-- Subsidiary --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5">Subsidiary</label>
                        <select name="subsidiary_id"
                                x-model="subsidiaryId"
                                @change="onSubsidiaryChange()"
                                class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Subsidiaries</option>
                            @foreach($subsidiaries as $subsidiary)
                                <option value="{{ $subsidiary->id }}">{{ $subsidiary->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Company — narrows when subsidiary selected --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5">Company</label>
                        <select name="company_id"
                                x-model="companyId"
                                @change="onCompanyChange()"
                                class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Companies</option>
                            <template x-for="company in filteredCompanies" :key="company.id">
                                <option :value="company.id"
                                        :selected="String(company.id) === String(companyId)"
                                        x-text="company.name">
                                </option>
                            </template>
                        </select>
                    </div>

                    {{-- Department — narrows when subsidiary or company selected --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5">
                            Department
                            <span x-show="subsidiaryId || companyId"
                                  class="ml-1 text-[#8B0000] font-bold"
                                  x-text="'(' + filteredDepartments.length + ')'">
                            </span>
                        </label>
                        <select name="department_id"
                                x-model="departmentId"
                                @change="onDepartmentChange()"
                                class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]"
                                :class="filteredDepartments.length === 0 ? 'opacity-50 cursor-not-allowed' : ''">
                            <option value="">All Departments</option>
                            <template x-for="dept in filteredDepartments" :key="dept.id">
                                <option :value="dept.id"
                                        :selected="String(dept.id) === String(departmentId)"
                                        x-text="dept.name">
                                </option>
                            </template>
                        </select>
                        <p x-show="(subsidiaryId || companyId) && filteredDepartments.length === 0"
                           class="text-xs text-amber-600 mt-1">
                            No departments found for this selection.
                        </p>
                    </div>

                    {{-- Job Grade — narrows when any other filter is selected --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1.5">
                            Job Grade
                            <span x-show="subsidiaryId || companyId || departmentId"
                                  class="ml-1 text-[#8B0000] font-bold"
                                  x-text="'(' + filteredJobGrades.length + ')'">
                            </span>
                        </label>
                        <select name="job_grade"
                                x-model="jobGrade"
                                class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]"
                                :class="filteredJobGrades.length === 0 ? 'opacity-50 cursor-not-allowed' : ''">
                            <option value="">All Grades</option>
                            <template x-for="item in filteredJobGrades" :key="item.grade">
                                <option :value="item.grade"
                                        :selected="item.grade === jobGrade"
                                        x-text="item.grade">
                                </option>
                            </template>
                        </select>
                        <p x-show="(subsidiaryId || companyId || departmentId) && filteredJobGrades.length === 0"
                           class="text-xs text-amber-600 mt-1">
                            No grades found for this selection.
                        </p>
                    </div>

                </div>

                <div class="mt-4 flex items-center gap-3 flex-wrap">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                        </svg>
                        Apply Filter
                    </button>
                    @if(request()->hasAny(['subsidiary_id','company_id','department_id','job_grade']))
                        <a href="{{ route('admin.dashboard') }}"
                           class="text-sm text-gray-500 hover:text-gray-700 font-medium px-4 py-2.5 rounded-xl hover:bg-gray-100 transition-all">
                            Clear
                        </a>
                    @endif
                    <a href="{{ route('admin.dashboard.export', request()->query()) }}"
                       class="inline-flex items-center gap-2 border border-[#8B0000] text-[#8B0000] hover:bg-[#8B0000] hover:text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all active:scale-95 ml-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Export Filtered
                    </a>
                </div>
            </form>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Employees</p>
                    <p class="text-4xl font-bold text-gray-900 mt-2">{{ $totalEmployees }}</p>
                </div>
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Competencies Tracked</p>
                    <p class="text-4xl font-bold text-gray-900 mt-2">{{ $competencyData->count() }}</p>
                </div>
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Departments</p>
                    <p class="text-4xl font-bold text-gray-900 mt-2">{{ $deptData->count() }}</p>
                </div>
            </div>

            {{-- Charts --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Competency Gap</p>
                    <p class="text-sm text-gray-500 mb-4">Required vs actual score per sub-competency</p>
                    @if($competencyData->isEmpty())
                        <div class="flex items-center justify-center h-48 text-gray-400 text-sm">No data available.</div>
                    @else
                        <canvas id="gapChart" height="260"></canvas>
                    @endif
                </div>
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Department Performance</p>
                    <p class="text-sm text-gray-500 mb-4">Average required vs actual score by department</p>
                    @if($deptData->isEmpty())
                        <div class="flex items-center justify-center h-48 text-gray-400 text-sm">No data available.</div>
                    @else
                        <canvas id="deptChart" height="260"></canvas>
                    @endif
                </div>
            </div>

            {{-- Employees Table --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-8 py-5 border-b border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Employees</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/30">
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Job Grade</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Department</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Company</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Subsidiary</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($employees as $emp)
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-8 py-5">
                                        <p class="font-bold text-gray-900">{{ $emp->first_name }} {{ $emp->last_name }}</p>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-full">
                                            {{ $emp->job_grade ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-sm text-gray-500">{{ $emp->department->name ?? '—' }}</td>
                                    <td class="px-8 py-5 text-sm text-gray-500">{{ $emp->company->name ?? '—' }}</td>
                                    <td class="px-8 py-5 text-sm text-gray-500">{{ $emp->subsidiary->name ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center text-gray-400 text-sm">No employees found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- Footer --}}
        <footer class="mt-auto px-4 lg:px-8 py-6 border-t border-gray-200/60">
            <p class="text-xs text-gray-400 text-center">
                &copy; {{ date('Y') }} LMI Holdings. All rights reserved.
            </p>
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        @if($competencyData->isNotEmpty())
        new Chart(document.getElementById('gapChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($competencyData->pluck('competency')),
                datasets: [
                    {
                        label: 'Required',
                        data: @json($competencyData->pluck('required_score')),
                        backgroundColor: 'rgba(139,0,0,0.15)',
                        borderColor: 'rgba(139,0,0,0.6)',
                        borderWidth: 2,
                        borderRadius: 6,
                    },
                    {
                        label: 'Actual',
                        data: @json($competencyData->pluck('actual_score')),
                        backgroundColor: 'rgba(139,0,0,0.7)',
                        borderColor: 'rgba(92,0,0,1)',
                        borderWidth: 2,
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } },
                scales: {
                    y: { beginAtZero: true, max: 5, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.04)' } },
                    x: { grid: { display: false }, ticks: { font: { size: 10 }, maxRotation: 45 } }
                }
            }
        });
        @endif

        @if($deptData->isNotEmpty())
        new Chart(document.getElementById('deptChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($deptData->pluck('department')),
                datasets: [
                    {
                        label: 'Required',
                        data: @json($deptData->pluck('avg_required')),
                        backgroundColor: 'rgba(139,0,0,0.15)',
                        borderColor: 'rgba(139,0,0,0.6)',
                        borderWidth: 2,
                        borderRadius: 6,
                    },
                    {
                        label: 'Actual',
                        data: @json($deptData->pluck('avg_actual')),
                        backgroundColor: 'rgba(139,0,0,0.7)',
                        borderColor: 'rgba(92,0,0,1)',
                        borderWidth: 2,
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } },
                scales: {
                    y: { beginAtZero: true, max: 5, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.04)' } },
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } }
                }
            }
        });
        @endif
    </script>
</body>
</html>