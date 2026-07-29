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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">End-Year Review</h1>
                    <p class="text-gray-500 mt-1">{{ $employee->full_name }} &middot; {{ $employee->job_title }}</p>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            @if (! $plan)
                <div class="glass-panel rounded-[2rem] px-8 py-16 border border-white/50 text-center">
                    <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-gray-900 font-bold text-lg">No Open End-Year Review Window</h3>
                    <p class="text-gray-500 text-sm mt-1">There isn't an End-Year Review currently open for you. This requires your Mid-Year Review to be complete and an open End-Year Appraisal phase.</p>
                </div>
            @else
                @php
                    $editable = $plan->isEndYearSelfEditable($employee);
                    $submitted = (bool) $plan->end_year_self_submitted_at;
                    $completed = (bool) $plan->end_year_supervisor_submitted_at;
                    $selfScore = $plan->endYearSelfOverallScore();
                    $supervisorScore = $plan->endYearSupervisorOverallScore();
                    $selfBand = $selfScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $selfScore) : null;
                    $supervisorBand = $supervisorScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $supervisorScore) : null;
                    $finalScore = $plan->endYearCalibrationFinalScore();
                    $finalBand = $finalScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $finalScore) : null;
                    $calibrated = $plan->isEndYearCalibrated();
                @endphp

                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50 flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <span class="text-xs text-gray-400 font-semibold uppercase tracking-widest">{{ $plan->cycle->name }} &middot; End-Year Appraisal</span>
                        <div class="mt-1">
                            @if ($calibrated)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">Calibrated</span>
                            @elseif ($completed)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700">Pending Calibration</span>
                            @elseif ($submitted)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-700">Submitted to Supervisor</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700">Self-Assessment In Progress</span>
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400 max-w-sm">Score how well you achieved each item (0–200%, where 100% = fully met). Targets are locked as finalized during Mid-Year Review &mdash; no amendments are permitted during End-Year.</p>
                        @if ($editable)
                            <p id="end-year-score-total" class="text-xs font-bold text-gray-600 mt-1"></p>
                        @endif
                    </div>
                </div>

                @if ($selfScore !== null || $supervisorScore !== null || $finalScore !== null)
                    <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @include('components.score-rating-block', ['label' => 'Employee Score', 'labelColor' => 'text-blue-400', 'score' => $selfScore, 'band' => $selfBand])
                        @include('components.score-rating-block', ['label' => 'Manager Score', 'labelColor' => 'text-gray-400', 'score' => $supervisorScore, 'band' => $supervisorBand])
                        @include('components.score-rating-block', ['label' => 'Final Calibration Score', 'labelColor' => 'text-[#7a1020]/60', 'score' => $finalScore, 'band' => $finalBand])
                    </div>
                @endif

                @include('employee.performance.partials.plan-attachments', ['plan' => $plan, 'readOnly' => ! $editable])

                <form id="end-year-form" method="POST" class="space-y-8">
                    @csrf

                    {{-- ── Core Values ── --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">LMI Core Values <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->core_values_weight }}%)</span></h2>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach ($plan->coreValues as $cv)
                                @include('employee.performance.partials.end-year-row', ['row' => $cv, 'index' => $loop->index, 'namePrefix' => 'core_values', 'title' => $cv->core_value, 'subtitle' => $cv->target, 'editable' => $editable, 'completed' => $completed])
                            @endforeach
                        </div>
                    </div>

                    {{-- ── Individual Performance Targets ── --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Individual Performance Targets <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->individual_targets_weight }}%)</span></h2>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach ($plan->targets as $target)
                                @include('employee.performance.partials.end-year-row', ['row' => $target, 'index' => $loop->index, 'namePrefix' => 'targets', 'title' => $target->key_performance_area, 'subtitle' => $target->objective, 'editable' => $editable, 'completed' => $completed])
                            @endforeach
                        </div>
                    </div>

                    {{-- ── Learning & Development ── --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Learning &amp; Development <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->ld_weight }}%)</span></h2>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach ($plan->ldObjectives as $ld)
                                @include('employee.performance.partials.end-year-row', ['row' => $ld, 'index' => $loop->index, 'namePrefix' => 'ld', 'title' => $ld->learning_need, 'subtitle' => $ld->development_activity, 'editable' => $editable, 'completed' => $completed])
                            @endforeach
                        </div>
                    </div>

                    @if ($editable)
                        <div class="flex items-center gap-3 pb-8">
                            <button type="submit" formaction="{{ route('employee.performance.end-year.draft') }}"
                                    class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 transition-all">
                                Save Draft
                            </button>
                            <button type="submit" formaction="{{ route('employee.performance.end-year.submit') }}"
                                    onclick="return confirm('Submit your End-Year self-assessment to your supervisor?')"
                                    class="inline-flex items-center gap-2 bg-[#7a1020] hover:bg-[#5C0000] text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-[#7a1020]/20 transition-all active:scale-95">
                                Submit for Review
                            </button>
                        </div>
                    @endif
                </form>
            @endif
        </div>
    </main>

    @if ($plan && $editable)
    <script>
    (function () {
        const inputs = document.querySelectorAll('[data-score-input]');
        const totalEl = document.getElementById('end-year-score-total');
        if (! totalEl) return;

        function updateTotal() {
            let total = 0;
            inputs.forEach(i => {
                const value = parseFloat(i.value) || 0;
                const weight = parseFloat(i.dataset.weight) || 0;
                total += i.dataset.ratio === 'true' ? (value * weight / 2) : (value * weight / 100);
            });
            totalEl.textContent = 'Projected score so far: ' + total.toFixed(1) + '%';
        }

        inputs.forEach(input => input.addEventListener('input', updateTotal));
        updateTotal();
    })();
    </script>
    @endif
</body>
</html>
