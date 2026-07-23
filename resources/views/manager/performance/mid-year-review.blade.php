<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            @php
                $assessable = $plan->isMidYearSupervisorEditable();
                $selfSubmitted = (bool) $plan->mid_year_self_submitted_at;
                $completed = (bool) $plan->mid_year_supervisor_submitted_at;
                $selfScore = $plan->midYearSelfOverallScore();
                $supervisorScore = $plan->midYearSupervisorOverallScore();
                $selfBand = $selfScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $selfScore) : null;
                $supervisorBand = $supervisorScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $supervisorScore) : null;
            @endphp

            <section class="flex items-center gap-4">
                <a href="{{ route('manager.performance.plans.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $plan->employee->full_name }}'s Mid-Year Review</h1>
                    <p class="text-gray-500 mt-1">{{ $plan->cycle->name }}</p>
                </div>
                @if ($completed)
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Completed</span>
                @elseif ($selfSubmitted)
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Awaiting Your Assessment</span>
                @else
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Awaiting Employee Self-Assessment</span>
                @endif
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

            @if ($selfScore !== null || $supervisorScore !== null)
                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @include('components.score-rating-block', ['label' => 'Self-Assessed Score', 'labelColor' => 'text-blue-400', 'score' => $selfScore, 'band' => $selfBand])
                    @include('components.score-rating-block', ['label' => 'Supervisor Score', 'labelColor' => 'text-[#8B0000]/60', 'score' => $supervisorScore, 'band' => $supervisorBand])
                </div>
            @endif

            @include('components.plan-attachments-list', ['plan' => $plan])

            {{-- ── Individual Performance Targets (read-only) ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Individual Performance Targets</h2>
                    <p class="text-xs text-gray-400 mt-1">Currently {{ $plan->targetsWeightTotal() }}% of {{ $plan->cycle->individual_targets_weight }}%.</p>
                </div>

                <div class="divide-y divide-gray-100">
                    @foreach ($plan->targets as $target)
                        @include('manager.performance.partials.mid-year-target-amend-row', ['target' => $target, 'index' => $loop->index])
                    @endforeach
                </div>
            </div>

            @if (! $selfSubmitted)
                <div class="glass-panel rounded-[2rem] px-8 py-16 border border-white/50 text-center">
                    <h3 class="text-gray-900 font-bold text-lg">Waiting on Employee Self-Assessment</h3>
                    <p class="text-gray-500 text-sm mt-1">Scoring opens once {{ $plan->employee->full_name }} submits their self-assessment.</p>
                </div>
            @else
                <form id="mid-year-assessment-form" method="POST" class="space-y-8">
                    @csrf

                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">LMI Core Values <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->core_values_weight }}%)</span></h2>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach ($plan->coreValues as $cv)
                                @include('manager.performance.partials.mid-year-assessment-row', ['row' => $cv, 'index' => $loop->index, 'namePrefix' => 'core_values', 'title' => $cv->core_value, 'subtitle' => $cv->target, 'editable' => $assessable])
                            @endforeach
                        </div>
                    </div>

                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Individual Performance Targets <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->individual_targets_weight }}%)</span></h2>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach ($plan->targets as $target)
                                @include('manager.performance.partials.mid-year-assessment-row', ['row' => $target, 'index' => $loop->index, 'namePrefix' => 'targets', 'title' => $target->key_performance_area, 'subtitle' => $target->objective, 'editable' => $assessable])
                            @endforeach
                        </div>
                    </div>

                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Learning &amp; Development <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->ld_weight }}%)</span></h2>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach ($plan->ldObjectives as $ld)
                                @include('manager.performance.partials.mid-year-assessment-row', ['row' => $ld, 'index' => $loop->index, 'namePrefix' => 'ld', 'title' => $ld->learning_need, 'subtitle' => $ld->development_activity, 'editable' => $assessable])
                            @endforeach
                        </div>
                    </div>

                    @if ($assessable)
                        <div class="flex items-center gap-3 pb-8">
                            <button type="submit" formaction="{{ route('manager.performance.plans.mid-year.assessment.draft', $plan) }}"
                                    class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 transition-all">
                                Save Draft
                            </button>
                            <button type="submit" formaction="{{ route('manager.performance.plans.mid-year.assessment.submit', $plan) }}"
                                    onclick="return confirm('Submit this Mid-Year assessment? This completes the Mid-Year review.')"
                                    class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                                Submit Assessment
                            </button>
                        </div>
                    @endif
                </form>
            @endif

        </div>
    </main>
</body>
</html>
