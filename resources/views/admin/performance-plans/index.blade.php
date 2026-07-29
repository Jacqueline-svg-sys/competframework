<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            @php
                $statusColors = [
                    'draft' => 'bg-amber-100 text-amber-700',
                    'submitted' => 'bg-blue-100 text-blue-700',
                    'returned' => 'bg-red-100 text-red-700',
                    'approved' => 'bg-emerald-100 text-emerald-700',
                ];
            @endphp

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">All Performance Plans</h1>
                    <p class="mt-1 text-sm font-medium text-gray-500">Org-wide status across every cycle and employee.</p>
                </div>
                <a href="{{ route('admin.performance-cycles.index') }}"
                   class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Performance Cycles
                </a>
            </section>

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">

                {{-- Filters --}}
                <div class="px-8 py-5 border-b border-gray-100">
                    <form method="GET" action="{{ route('admin.performance-plans.index') }}" class="flex flex-wrap items-center gap-3">
                        <div class="relative flex-1 min-w-[220px]">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Search by employee name or job title..."
                                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 placeholder-gray-400 text-gray-700">
                        </div>

                        <select name="cycle_id" class="px-3 py-2 text-sm rounded-xl border border-gray-200 bg-white/70 text-gray-700 focus:outline-none focus:border-[#8B0000]/40">
                            <option value="">All Cycles</option>
                            @foreach ($cycles as $cycle)
                                <option value="{{ $cycle->id }}" {{ (string) request('cycle_id') === (string) $cycle->id ? 'selected' : '' }}>{{ $cycle->name }}</option>
                            @endforeach
                        </select>

                        <select name="status" class="px-3 py-2 text-sm rounded-xl border border-gray-200 bg-white/70 text-gray-700 focus:outline-none focus:border-[#8B0000]/40">
                            <option value="">All Statuses</option>
                            @foreach (\App\Models\PerformancePlan::STATUSES as $key => $label)
                                <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>

                        <select name="subsidiary_id" class="px-3 py-2 text-sm rounded-xl border border-gray-200 bg-white/70 text-gray-700 focus:outline-none focus:border-[#8B0000]/40">
                            <option value="">All Subsidiaries</option>
                            @foreach ($subsidiaries as $subsidiary)
                                <option value="{{ $subsidiary->id }}" {{ (string) request('subsidiary_id') === (string) $subsidiary->id ? 'selected' : '' }}>{{ $subsidiary->name }}</option>
                            @endforeach
                        </select>

                        <button type="submit"
                                class="px-4 py-2 bg-[#8B0000] text-white text-xs font-bold rounded-xl hover:bg-[#5C0000] transition-all shadow-sm whitespace-nowrap">
                            Filter
                        </button>
                        @if (request()->anyFilled(['search', 'cycle_id', 'status', 'subsidiary_id']))
                            <a href="{{ route('admin.performance-plans.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-700">Clear</a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Subsidiary</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Cycle</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Submitted</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Rating</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($plans as $plan)
                                @php
                                    $midYearRatingScore = $plan->isCalibrated() ? $plan->calibrationFinalScore() : $plan->midYearSupervisorOverallScore();
                                    $endYearRatingScore = $plan->isEndYearCalibrated() ? $plan->endYearCalibrationFinalScore() : $plan->endYearSupervisorOverallScore();
                                    $overallRatingScore = $endYearRatingScore ?? $midYearRatingScore;
                                    $overallRatingBand = $overallRatingScore !== null && $plan->cycle
                                        ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $overallRatingScore)
                                        : null;
                                @endphp
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-8 py-5">
                                        <p class="font-bold text-gray-900 text-sm">{{ $plan->employee->full_name ?? 'Employee deleted' }}</p>
                                        <p class="text-xs text-gray-400">{{ $plan->employee->job_title ?? '—' }}</p>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-600">{{ $plan->employee?->subsidiary?->name ?? '—' }}</td>
                                    <td class="px-6 py-5 text-sm text-gray-600">{{ $plan->cycle->name ?? 'Cycle deleted' }}</td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $statusColors[$plan->status] ?? 'bg-gray-100 text-gray-500' }}">
                                            {{ \App\Models\PerformancePlan::STATUSES[$plan->status] ?? $plan->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-500">{{ $plan->submitted_at?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-6 py-5">
                                        @if ($overallRatingBand)
                                            <div class="space-y-0.5 text-xs text-gray-600">
                                                <p><span class="font-semibold text-gray-900">Performance Score</span> - {{ number_format($overallRatingScore, 1) }}%</p>
                                                <p><span class="font-semibold text-gray-900">Rating</span> - {{ $overallRatingBand->rating_value }}</p>
                                                <p><span class="font-semibold text-gray-900">Description</span> - {{ $overallRatingBand->label }}</p>
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.performance-plans.show', $plan) }}"
                                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[#8B0000] bg-[#8B0000]/5 border border-[#8B0000]/20 rounded-lg hover:bg-[#8B0000]/10">
                                            View
                                        </a>
                                        @if ($plan->employee)
                                            <a href="{{ route('admin.performance-plans.employee.export', $plan->employee) }}"
                                               title="Export this employee's performance record"
                                               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                                                Export
                                            </a>
                                        @endif
                                        <form action="{{ route('admin.performance-plans.destroy', $plan) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Permanently delete this performance contract? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-8 py-16 text-center text-sm text-gray-400">No performance plans match these filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($plans->hasPages())
                    <div class="px-8 py-5 border-t border-gray-100">
                        {{ $plans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
