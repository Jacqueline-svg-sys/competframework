<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">
            <div class="max-w-6xl mx-auto w-full space-y-8">

                {{-- Page Title --}}
                <div class="flex items-center justify-between mb-2 flex-wrap gap-3">
                    <div>
                        <h1 class="text-2xl font-bold uppercase tracking-widest" style="color:#8B0000;">
                            Development Plans
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">Recommended activities from your team's competency assessments.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('manager.development-plans.export', request()->only('search', 'employee')) }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold border border-[#8B0000] text-[#8B0000] hover:bg-[#8B0000] hover:text-white transition"
                           title="Export to Excel">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            </svg>
                            Export Excel
                        </a>
                        <a href="{{ route('manager.assessments.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:opacity-90 transition"
                           style="background:#8B0000;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 4v16m8-8H4"/>
                            </svg>
                            Assess a Team Member
                        </a>
                    </div>
                </div>

                {{-- Flash message --}}
                @if (session('success'))
                    <div class="bg-green-50 border border-green-300 text-green-700 rounded-xl p-4 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Stat Cards --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Recommendations</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $stats['total_recommendations'] }}</p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Employees</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $stats['unique_employees'] }}</p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">With Target Date</p>
                        <p class="text-4xl font-bold text-emerald-600">{{ $stats['with_date'] }}</p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Pending Target Date</p>
                        <p class="text-4xl font-bold text-amber-600">{{ $stats['pending_date'] }}</p>
                    </div>
                </div>

                {{-- Filters --}}
                <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                    <form method="GET" action="{{ route('manager.development-plans.index') }}" class="flex flex-wrap gap-3">
                        @if ($selectedEmployeeId)
                            <input type="hidden" name="employee" value="{{ $selectedEmployeeId }}">
                        @endif

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search by name, subsidiary, department, or competency…"
                               class="flex-1 min-w-[220px] px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">

                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                style="background:#8B0000;">
                            Filter
                        </button>

                        @if (request('search'))
                            <a href="{{ route('manager.development-plans.index', $selectedEmployeeId ? ['employee' => $selectedEmployeeId] : []) }}"
                               class="px-5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                                Clear Search
                            </a>
                        @endif
                    </form>
                </div>

                @if (! $selectedEmployeeId)

                    {{-- Employee overview cards ── click a name to see their recommendations --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @forelse ($employees as $employee)
                            @php $memberStats = $employeeStats->get($employee->id); @endphp

                            @if ($memberStats)
                                <a href="{{ route('manager.development-plans.index', array_filter(['employee' => $employee->id, 'search' => request('search')])) }}"
                                   class="rounded-2xl bg-white p-7 border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md hover:-translate-y-0.5 transition-all">

                                    <div class="w-14 h-14 rounded-2xl bg-[#8B0000]/10 flex items-center justify-center shrink-0">
                                        <span class="text-[#8B0000] font-bold text-lg">
                                            {{ strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1)) }}
                                        </span>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-gray-900 text-base truncate">{{ $employee->full_name }}</p>
                                        <p class="text-xs text-gray-400 mt-0.5">{{ $employee->job_title ?? '—' }}</p>

                                        <div class="flex items-center gap-3 mt-3">
                                            <span class="text-xs font-bold text-gray-700">
                                                {{ $memberStats->total }} {{ Str::plural('recommendation', $memberStats->total) }}
                                            </span>
                                            <span class="text-xs text-gray-300">•</span>
                                            <span class="text-xs font-bold text-gray-700">
                                                {{ $memberStats->withDate }} with date
                                            </span>
                                        </div>
                                    </div>

                                    <svg class="w-5 h-5 text-gray-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            @endif
                        @empty
                        @endforelse

                        @if ($employeeStats->isEmpty())
                            <div class="col-span-full">
                                <div class="rounded-2xl bg-white p-16 text-center border border-gray-100 shadow-sm">
                                    <p class="text-sm text-gray-400">
                                        @if (request('search'))
                                            No recommendations match "{{ request('search') }}".
                                        @else
                                            No recommended activities recorded yet.
                                        @endif
                                    </p>
                                    <a href="{{ route('manager.assessments.index') }}"
                                       class="inline-block mt-3 text-[#8B0000] hover:text-[#5C0000] text-sm font-bold transition-colors uppercase tracking-wide">
                                        Go to Assessments
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>

                @else

                    {{-- Selected employee header --}}
                    <div class="flex items-center gap-3">
                        <a href="{{ route('manager.development-plans.index') }}"
                           class="w-9 h-9 rounded-xl bg-white border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition-all">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <div>
                            <p class="text-lg font-bold text-gray-900">{{ $selectedEmployee?->full_name ?? '—' }}</p>
                            <p class="text-xs text-gray-400">{{ $selectedEmployee?->job_title ?? '—' }}</p>
                        </div>
                    </div>

                    {{-- Recommendations table --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                                {{ $recommendations->total() }} {{ Str::plural('RECOMMENDATION', $recommendations->total()) }}
                            </p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-gray-50">
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">#</th>
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Competency</th>
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Recommended Activity</th>
                                        <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Target Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse ($recommendations as $assessment)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-4 py-3 text-gray-400 font-mono text-xs">
                                                {{ $recommendations->firstItem() + $loop->index }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600 text-xs">
                                                {{ $assessment->competency?->sub_competency ?? '—' }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-700 text-xs">
                                                {{ $assessment->recommended_activity }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <form action="{{ route('manager.development-plans.recommendations.update-target-date', $assessment) }}"
                                                      method="POST" class="flex items-center gap-1.5 justify-center">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="target_month"
                                                            class="w-28 px-2 py-1.5 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all appearance-none">
                                                        <option value="">Month</option>
                                                        @foreach(\App\Models\CompetencyAssessment::MONTHS as $num => $name)
                                                            <option value="{{ $num }}" {{ $assessment->target_month === $num ? 'selected' : '' }}>{{ $name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="4"
                                                           name="target_year"
                                                           value="{{ $assessment->target_year }}"
                                                           placeholder="e.g. 2026"
                                                           class="w-20 px-2 py-1.5 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 text-center focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all"/>
                                                    <button type="submit"
                                                            title="Save target date"
                                                            class="shrink-0 inline-flex items-center justify-center w-7 h-7 rounded-lg bg-[#8B0000]/10 hover:bg-[#8B0000]/20 text-[#8B0000] transition-all">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-20 text-center text-gray-400 text-sm">
                                                No recommended activities found for this employee.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($recommendations->hasPages())
                            <div class="px-4 py-4 border-t border-gray-100">
                                {{ $recommendations->links() }}
                            </div>
                        @endif
                    </div>

                @endif

            </div>
        </div>
    </main>

</body>
</html>
