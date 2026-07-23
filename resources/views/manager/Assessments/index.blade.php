<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Competency Assessments</h1>
                    <p class="text-gray-500 mt-1">Assess your team members and view competency gaps.</p>
                </div>
                <a href="{{ route('manager.assessments.export') }}"
                   class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 shadow-sm transition-all self-start sm:self-auto">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    </svg>
                    Export to Excel
                </a>
            </section>

            @if(session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl flex items-center gap-3">
                    <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    </div>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="glass-panel border-l-4 border-amber-500 px-6 py-4 rounded-2xl flex items-center gap-3">
                    <div class="w-8 h-8 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l6.28 11.18c.75 1.334-.213 2.98-1.742 2.98H3.72c-1.53 0-2.493-1.646-1.743-2.98l6.28-11.18zM11 14a1 1 0 10-2 0 1 1 0 002 0zm-1-7a1 1 0 00-1 1v3a1 1 0 002 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    </div>
                    <p class="text-sm font-medium text-amber-800">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Employee Selector Card --}}
            <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl"
                 x-data="{
                     selected: null,
                     employees: {{ Js::from($employees->map(fn($e) => [
                         'id'              => $e->id,
                         'name'            => $e->full_name,
                         'title'           => $e->job_title,
                         'grade'           => $e->job_grade ?? '—',
                         'department'      => $e->department->name ?? '—',
                         'subsidiary'      => $e->subsidiary->name ?? '—',
                         'hasSelf'         => $e->hasSelfAssessment,
                         'hasManager'      => $e->managerHasAssessed,
                         'assess_url'      => route('manager.assessments.edit', $e),
                       'report_url' => route('manager.assessments.report', $e),
                         'journey_url'     => route('manager.assessments.journey', $e),
                     ])) }},
                     get info() { return this.employees.find(e => e.id == this.selected) }
                 }">

                <h2 class="text-sm font-bold text-gray-700 mb-4">Select Employee</h2>

                <div class="mb-4">
                    <label class="block text-xs text-gray-500 mb-1 font-medium">Employee</label>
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
                        <div class="grid grid-cols-2 gap-x-8 gap-y-4 p-4 rounded-xl bg-gray-50/60 border border-gray-100 mb-4">
                            <div>
                                <p class="text-xs text-gray-400">Subsidiary</p>
                                <p class="font-bold text-gray-900 text-sm mt-0.5" x-text="info.subsidiary"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Department</p>
                                <p class="font-bold text-gray-900 text-sm mt-0.5" x-text="info.department"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Job Title</p>
                                <p class="font-bold text-gray-900 text-sm mt-0.5" x-text="info.title"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Job Grade</p>
                                <p class="font-bold text-gray-900 text-sm mt-0.5" x-text="info.grade"></p>
                            </div>
                        </div>

                        {{-- Status badges --}}
                        <div class="flex items-center gap-2 mb-4">
                            <template x-if="info.hasSelf">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    Self-assessed
                                </span>
                            </template>
                            <template x-if="!info.hasSelf">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                    ⏳ Awaiting self-assessment
                                </span>
                            </template>
                            <template x-if="info.hasManager">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    Manager assessed
                                </span>
                            </template>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            {{-- Only show Assess button if employee has self-assessed --}}
                            <template x-if="info.hasSelf">
                                <a :href="info.assess_url"
                                   class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    Assess Employee
                                </a>
                            </template>
                            <template x-if="!info.hasSelf">
                                <span class="inline-flex items-center gap-2 bg-gray-100 text-gray-400 text-sm font-semibold px-5 py-2.5 rounded-xl cursor-not-allowed">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    Awaiting Self-Assessment
                                </span>
                            </template>
                            <a :href="info.report_url"
                               class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Gap Report
                            </a>
                            <template x-if="info.hasManager">
                                <a :href="info.journey_url"
                                   class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                    Journey
                                </a>
                            </template>
                        </div>
                    </div>
                </template>

                @if($employees->isEmpty())
                    <p class="text-sm text-gray-400 text-center py-6">No employees assigned to you.</p>
                @endif
            </div>

            {{-- Full table --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/30">
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Job Grade</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Department</th>
                                <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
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
                                    <td class="px-8 py-5">
                                        <div class="flex flex-col gap-1">
                                            @if($employee->hasSelfAssessment)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700 w-fit">
                                                    ✓ Self-assessed
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 w-fit">
                                                    ⏳ Pending self-assessment
                                                </span>
                                            @endif
                                            @if($employee->managerHasAssessed)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 w-fit">
                                                    ✓ Manager assessed
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2 flex-wrap">
                                            @if($employee->hasSelfAssessment)
                                                <a href="{{ route('manager.assessments.edit', $employee) }}"
                                                   class="inline-flex items-center gap-1.5 bg-[#8B0000] hover:bg-[#5C0000] text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all active:scale-95">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                    Assess
                                                </a>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-400 text-xs font-semibold px-3 py-2 rounded-xl cursor-not-allowed">
                                                    Assess
                                                </span>
                                            @endif
                                            <a href="{{ route('manager.assessments.report', $employee) }}"
                                               class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold px-3 py-2 rounded-xl border border-gray-200 transition-all">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                Gap Report
                                            </a>
                                            @if($employee->managerHasAssessed)
                                                <a href="{{ route('manager.assessments.journey', $employee) }}"
                                                   class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold px-3 py-2 rounded-xl border border-gray-200 transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                                    Journey
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center text-gray-400 text-sm">No employees assigned to you.</td>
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