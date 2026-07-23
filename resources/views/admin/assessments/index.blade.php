<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">
    @include('components.nav')
    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>
        @include('components.header')
        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Competency Assessments</h1>
                    <p class="text-gray-500 mt-1">Assess your team members and view competency gaps.</p>
                </div>

                {{-- ✅ Export All button --}}
                <a href="{{ route('admin.assessments.export', request()->query()) }}"
                   class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95 self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Export All to Excel
                </a>
            </section>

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

            {{-- Employee Selector Card --}}
            <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl"
                 x-data="{
                     selected: null,
                     employees: {{ Js::from($employees->map(fn($e) => [
                         'id'         => $e->id,
                         'label'      => $e->full_name . ' - ' . $e->job_title . ' (' . ($e->department->name ?? '—') . ')',
                         'name'       => $e->full_name,
                         'title'      => $e->job_title,
                         'grade'      => $e->job_grade ?? '—',
                         'department' => $e->department->name ?? '—',
                         'subsidiary' => $e->subsidiary->name ?? '—',
                         'assess_url' => route('admin.assessments.edit', $e),
                         'report_url' => route('admin.reports.show', $e),
                         'journey_url' => route('admin.assessments.journey', $e),
                     ])) }},
                     get info() { return this.employees.find(e => e.id == this.selected) ?? null; }
                 }">

                <h2 class="text-sm font-bold text-gray-700 mb-4">Select Employee</h2>

                <div class="mb-4">
                    <label class="block text-xs text-gray-500 mb-1.5 font-medium">Employee</label>
                    <select x-model="selected"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all">
                        <option value="">— Select an employee —</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->full_name }} - {{ $employee->job_title }} ({{ $employee->department->name ?? '—' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <template x-if="info">
                    <div>
                        <div class="grid grid-cols-2 gap-x-8 gap-y-5 p-5 rounded-2xl bg-gray-50/60 border border-gray-100 mb-5">
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">Subsidiary</p>
                                <p class="font-bold text-gray-900 text-sm" x-text="info.subsidiary"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">Department</p>
                                <p class="font-bold text-gray-900 text-sm" x-text="info.department"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">Job Title</p>
                                <p class="font-bold text-gray-900 text-sm" x-text="info.title"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">Job Grade</p>
                                <p class="font-bold text-gray-900 text-sm" x-text="info.grade"></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <a :href="info.assess_url"
                               class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                                Assess Employee
                            </a>
                            <a :href="info.report_url"
                               class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Gap Report
                            </a>
                            <a :href="info.journey_url"
                               class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                Journey Map
                            </a>
                        </div>
                    </div>
                </template>

                @if($employees->isEmpty())
                    <p class="text-sm text-gray-400 text-center py-6">No employees are assigned to you.</p>
                @endif
            </div>

            {{-- Team overview table --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/30">
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Job Grade</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Department</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($employees as $employee)
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-8 py-5">
                                        <p class="font-bold text-gray-900">{{ $employee->full_name }}</p>
                                        <p class="text-xs text-gray-400 mt-0.5">{{ $employee->job_title }}</p>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-full">
                                            {{ $employee->job_grade ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-sm text-gray-500">
                                        {{ $employee->department->name ?? '—' }}
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.assessments.edit', $employee) }}"
                                               class="inline-flex items-center gap-1.5 bg-[#8B0000] hover:bg-[#5C0000] text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all active:scale-95">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                                Assess
                                            </a>
                                            <a href="{{ route('admin.reports.show', $employee) }}"
                                               class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold px-3 py-2 rounded-xl border border-gray-200 transition-all">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                Gap Report
                                            </a>
                                            <a href="{{ route('admin.assessments.journey', $employee) }}"
                                               class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold px-3 py-2 rounded-xl border border-gray-200 transition-all">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                                </svg>
                                                Journey
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-16 text-center text-gray-400 text-sm">No employees assigned to you.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</body>
</html>