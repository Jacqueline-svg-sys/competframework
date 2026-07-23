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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">End-Year Calibration</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">{{ $cycle->name }} &middot; peer-group rating review</p>
                </div>
                <a href="{{ route('admin.performance-cycles.edit', $cycle) }}"
                   class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Back to Cycle
                </a>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            {{-- ── Filter bar ── --}}
            <form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <div class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[160px]">
                        <label class="block mb-1.5 text-xs font-black uppercase tracking-widest text-gray-400">Subsidiary</label>
                        <select name="subsidiary_id" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Subsidiaries</option>
                            @foreach ($subsidiaries as $subsidiary)
                                <option value="{{ $subsidiary->id }}" {{ (string) ($filters['subsidiary_id'] ?? '') === (string) $subsidiary->id ? 'selected' : '' }}>{{ $subsidiary->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1 min-w-[160px]">
                        <label class="block mb-1.5 text-xs font-black uppercase tracking-widest text-gray-400">Department</label>
                        <select name="department_id" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Departments</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ (string) ($filters['department_id'] ?? '') === (string) $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1 min-w-[160px]">
                        <label class="block mb-1.5 text-xs font-black uppercase tracking-widest text-gray-400">Job Grade</label>
                        <select name="job_grade" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Grades</option>
                            @foreach ($jobGrades as $grade)
                                <option value="{{ $grade }}" {{ (string) ($filters['job_grade'] ?? '') === (string) $grade ? 'selected' : '' }}>{{ $grade }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-5 py-2.5 bg-[#8B0000] text-white rounded-xl text-sm font-semibold hover:bg-[#5C0000] transition-all">Apply</button>
                        @if (array_filter($filters))
                            <a href="{{ route('admin.performance-cycles.end-year-calibration.index', $cycle) }}"
                               class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">Clear</a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Org</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Job Grade</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Rating</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($plans as $plan)
                                @php
                                    $finalScore = $plan->endYearCalibrationFinalScore();
                                    $band = $finalScore !== null ? \App\Models\PerformanceRatingBand::bandFor($cycle, $finalScore) : null;
                                @endphp
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-8 py-5">
                                        <p class="font-bold text-gray-900 text-sm">{{ $plan->employee->full_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $plan->employee->job_title }}</p>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-600">
                                        {{ $plan->employee->subsidiary?->name }}
                                        @if ($plan->employee->department)
                                            <span class="text-gray-400">&middot; {{ $plan->employee->department->name }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-600">{{ $plan->employee->job_grade ?? '—' }}</td>
                                    <td class="px-6 py-5">
                                        @if ($finalScore !== null)
                                            <div class="space-y-0.5 text-xs text-gray-600">
                                                <p><span class="font-semibold text-gray-900">Performance Score</span> - {{ number_format($finalScore, 1) }}%</p>
                                                <p><span class="font-semibold text-gray-900">Rating</span> - {{ $band->rating_value ?? '—' }}</p>
                                                <p><span class="font-semibold text-gray-900">Description</span> - {{ $band->label ?? '—' }}</p>
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5">
                                        @if ($plan->isEndYearCalibrated())
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">Calibrated</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700">Pending</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <a href="{{ route('admin.performance-cycles.end-year-calibration.show', [$cycle, $plan]) }}"
                                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[#8B0000] bg-[#8B0000]/5 border border-[#8B0000]/20 rounded-lg hover:bg-[#8B0000]/10">
                                            {{ $plan->isEndYearCalibrated() ? 'View' : 'Calibrate' }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-16 text-center text-sm text-gray-400">No End-Year assessments are pending calibration yet.</td>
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
