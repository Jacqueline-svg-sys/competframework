<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('employee.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#7a1020]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <div>
                    <a href="{{ route('employee.performance.history') }}" class="text-xs font-semibold text-[#7a1020] hover:underline">&larr; Back to Performance History</a>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mt-1">{{ $plan->cycle->name }}</h1>
                    <p class="text-gray-500 mt-1">{{ $employee->full_name }} &middot; {{ $employee->job_title }} &middot; <span class="italic">Reference only — read-only</span></p>
                </div>
            </section>

            @php
                $midYearDisplayScore = $midYearCalibrated ? $midYearFinalScore : ($midYearSupervisorScore ?? $midYearSelfScore);
                $midYearBand = $midYearDisplayScore !== null
                    ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $midYearDisplayScore)
                    : null;
                $endYearDisplayScore = $endYearCalibrated ? $endYearFinalScore : ($endYearSupervisorScore ?? $endYearSelfScore);
                $endYearBand = $endYearDisplayScore !== null
                    ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $endYearDisplayScore)
                    : null;
            @endphp

            @if ($midYearDisplayScore !== null || $endYearDisplayScore !== null)
                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest">Mid-Year Score{{ $midYearCalibrated ? ' (Calibrated)' : '' }}</p>
                        @if ($midYearDisplayScore !== null)
                            <div class="mt-1.5 space-y-0.5">
                                <p class="text-sm text-gray-900"><span class="font-semibold">Performance Score</span> - {{ number_format($midYearDisplayScore, 1) }}%{{ ! $midYearCalibrated && $midYearSupervisorScore === null && $midYearSelfScore !== null ? ' (self)' : '' }}</p>
                                <p class="text-sm text-gray-900"><span class="font-semibold">Rating</span> - {{ $midYearBand->rating_value ?? '—' }}</p>
                                <p class="text-sm text-gray-900"><span class="font-semibold">Description</span> - {{ $midYearBand->label ?? '—' }}</p>
                            </div>
                        @else
                            <p class="text-xl font-black text-gray-900 mt-1">Not completed</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-[#7a1020]/60 uppercase tracking-widest">End-Year Score{{ $endYearCalibrated ? ' (Calibrated)' : '' }}</p>
                        @if ($endYearDisplayScore !== null)
                            <div class="mt-1.5 space-y-0.5">
                                <p class="text-sm text-gray-900"><span class="font-semibold">Performance Score</span> - {{ number_format($endYearDisplayScore, 1) }}%{{ ! $endYearCalibrated && $endYearSupervisorScore === null && $endYearSelfScore !== null ? ' (self)' : '' }}</p>
                                <p class="text-sm text-gray-900"><span class="font-semibold">Rating</span> - {{ $endYearBand->rating_value ?? '—' }}</p>
                                <p class="text-sm text-gray-900"><span class="font-semibold">Description</span> - {{ $endYearBand->label ?? '—' }}</p>
                            </div>
                        @else
                            <p class="text-xl font-black text-gray-900 mt-1">Not completed</p>
                        @endif
                    </div>
                </div>
            @endif

            @include('employee.performance.partials.plan-attachments', ['plan' => $plan, 'readOnly' => true])

            {{-- ── Core Values ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">LMI Core Values <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->core_values_weight }}%)</span></h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($plan->coreValues as $cv)
                        @if ($endYearSupervisorScore !== null || $endYearSelfScore !== null)
                            @include('employee.performance.partials.end-year-row', ['row' => $cv, 'index' => $loop->index, 'namePrefix' => 'core_values', 'title' => $cv->core_value, 'subtitle' => $cv->target, 'editable' => false, 'completed' => (bool) $plan->end_year_supervisor_submitted_at])
                        @elseif ($midYearSupervisorScore !== null || $midYearSelfScore !== null)
                            @include('employee.performance.partials.mid-year-row', ['row' => $cv, 'index' => $loop->index, 'namePrefix' => 'core_values', 'title' => $cv->core_value, 'subtitle' => $cv->target, 'editable' => false, 'completed' => (bool) $plan->mid_year_supervisor_submitted_at])
                        @else
                            <div class="px-6 py-4 flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">{{ $cv->core_value }}</p>
                                    @if ($cv->target)<p class="text-xs text-gray-500 mt-1">{{ $cv->target }}</p>@endif
                                </div>
                                <span class="shrink-0 text-xs font-semibold text-gray-500">{{ $cv->weight }}%</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- ── Individual Performance Targets ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Individual Performance Targets <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->individual_targets_weight }}%)</span></h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse ($plan->targets as $target)
                        @if ($endYearSupervisorScore !== null || $endYearSelfScore !== null)
                            @include('employee.performance.partials.end-year-row', ['row' => $target, 'index' => $loop->index, 'namePrefix' => 'targets', 'title' => $target->key_performance_area, 'subtitle' => $target->objective, 'editable' => false, 'completed' => (bool) $plan->end_year_supervisor_submitted_at])
                        @elseif ($midYearSupervisorScore !== null || $midYearSelfScore !== null)
                            @include('employee.performance.partials.mid-year-row', ['row' => $target, 'index' => $loop->index, 'namePrefix' => 'targets', 'title' => $target->key_performance_area, 'subtitle' => $target->objective, 'editable' => false, 'completed' => (bool) $plan->mid_year_supervisor_submitted_at])
                        @else
                            <div class="px-6 py-4 flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">{{ $target->key_performance_area }}</p>
                                    @if ($target->objective)<p class="text-xs text-gray-500 mt-1">{{ $target->objective }}</p>@endif
                                </div>
                                <span class="shrink-0 text-xs font-semibold text-gray-500">{{ $target->weight }}%</span>
                            </div>
                        @endif
                    @empty
                        <p class="px-6 py-4 text-sm text-gray-400">No targets were recorded for this cycle.</p>
                    @endforelse
                </div>
            </div>

            {{-- ── Learning & Development ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Learning &amp; Development <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->ld_weight }}%)</span></h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse ($plan->ldObjectives as $ld)
                        @if ($endYearSupervisorScore !== null || $endYearSelfScore !== null)
                            @include('employee.performance.partials.end-year-row', ['row' => $ld, 'index' => $loop->index, 'namePrefix' => 'ld', 'title' => $ld->learning_need, 'subtitle' => $ld->development_activity, 'editable' => false, 'completed' => (bool) $plan->end_year_supervisor_submitted_at])
                        @elseif ($midYearSupervisorScore !== null || $midYearSelfScore !== null)
                            @include('employee.performance.partials.mid-year-row', ['row' => $ld, 'index' => $loop->index, 'namePrefix' => 'ld', 'title' => $ld->learning_need, 'subtitle' => $ld->development_activity, 'editable' => false, 'completed' => (bool) $plan->mid_year_supervisor_submitted_at])
                        @else
                            <div class="px-6 py-4 flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">{{ $ld->learning_need }}</p>
                                    @if ($ld->development_activity)<p class="text-xs text-gray-500 mt-1">{{ $ld->development_activity }}</p>@endif
                                </div>
                                <span class="shrink-0 text-xs font-semibold text-gray-500">{{ $ld->weight }}%</span>
                            </div>
                        @endif
                    @empty
                        <p class="px-6 py-4 text-sm text-gray-400">No Learning &amp; Development objectives were recorded for this cycle.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
</body>
</html>
