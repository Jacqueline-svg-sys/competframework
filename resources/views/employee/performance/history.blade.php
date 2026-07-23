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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Performance History</h1>
                    <p class="text-gray-500 mt-1">{{ $employee->full_name }} &middot; {{ $employee->job_title }}</p>
                </div>
            </section>

            <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                <p class="text-sm text-gray-500">A read-only record of every performance cycle you have had a plan in. To work on your <strong>current</strong> cycle, use Performance Contract, Mid-Year Review, or End-Year Review in the sidebar.</p>
            </div>

            @if ($plans->isEmpty())
                <div class="glass-panel rounded-[2rem] px-8 py-16 border border-white/50 text-center">
                    <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-gray-900 font-bold text-lg">No Performance History Yet</h3>
                    <p class="text-gray-500 text-sm mt-1">Once you have a performance plan on record, it will show up here.</p>
                </div>
            @else
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50 divide-y divide-gray-100">
                    @foreach ($plans as $plan)
                        <a href="{{ route('employee.performance.history.show', $plan) }}"
                           class="flex items-center justify-between gap-4 px-6 py-5 hover:bg-gray-50/60 transition-colors">
                            <div>
                                <p class="font-bold text-gray-900">{{ $plan->cycle->name }}</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Target Setting: {{ ucfirst($plan->status) }}
                                    @if ($plan->isCalibrated()) &middot; Mid-Year: Calibrated
                                    @elseif ($plan->mid_year_supervisor_submitted_at) &middot; Mid-Year: Complete
                                    @elseif ($plan->mid_year_self_submitted_at) &middot; Mid-Year: Submitted
                                    @endif
                                    @if ($plan->isEndYearCalibrated()) &middot; End-Year: Calibrated
                                    @elseif ($plan->end_year_supervisor_submitted_at) &middot; End-Year: Complete
                                    @elseif ($plan->end_year_self_submitted_at) &middot; End-Year: Submitted
                                    @endif
                                </p>
                            </div>
                            <svg class="w-5 h-5 text-gray-300 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
</body>
</html>
