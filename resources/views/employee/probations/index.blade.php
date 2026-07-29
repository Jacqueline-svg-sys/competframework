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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Probation</h1>
                    <p class="text-gray-500 mt-1">{{ $employee->full_name }} &middot; {{ $employee->job_title }}</p>
                </div>
            </section>

            {{-- ── Stats ── --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Active</p>
                    <p class="text-4xl font-bold text-amber-600 mt-2">{{ $stats['active'] }}</p>
                </div>
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pending Decision</p>
                    <p class="text-4xl font-bold text-blue-600 mt-2">{{ $stats['pending_decision'] }}</p>
                </div>
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Confirmed</p>
                    <p class="text-4xl font-bold text-emerald-600 mt-2">{{ $stats['confirmed'] }}</p>
                </div>
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Extended</p>
                    <p class="text-4xl font-bold text-amber-600 mt-2">{{ $stats['extended'] }}</p>
                </div>
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Terminated</p>
                    <p class="text-4xl font-bold text-red-600 mt-2">{{ $stats['terminated'] }}</p>
                </div>
            </div>

            @if ($probations->isEmpty())
                <div class="glass-panel rounded-[2rem] px-8 py-16 border border-white/50 text-center">
                    <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-gray-900 font-bold text-lg">No Probation Record on File</h3>
                    <p class="text-gray-500 text-sm mt-1">Nothing to show here yet.</p>
                </div>
            @else
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50 divide-y divide-gray-100">
                    @foreach ($probations as $probation)
                        <div class="flex items-center justify-between gap-4 px-6 py-5 hover:bg-gray-50/60 transition-colors">
                            <div>
                                <p class="font-bold text-gray-900">Probationary Period</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    @if ($probation->isActive() && ! $probation->isEmployeeSubmitted())
                                        Your feedback is needed
                                    @else
                                        Started {{ $probation->created_at->format('d M Y') }}
                                    @endif
                                </p>
                            </div>
                            <div class="flex-1 text-center">
                                <p class="text-sm font-semibold text-gray-700">{{ $probation->start_date?->format('d M Y') }} &ndash; {{ $probation->end_date?->format('d M Y') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold
                                    {{ $probation->isActive() ? 'bg-amber-100 text-amber-700' : ($probation->isPendingDecision() ? 'bg-blue-100 text-blue-700' : ($probation->decision === 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($probation->decision === 'extended' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700'))) }}">
                                    {{ $probation->statusLabel() }}
                                </span>
                                <a href="{{ route('employee.probations.show', $probation) }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[#8B0000] bg-[#8B0000]/5 border border-[#8B0000]/20 rounded-lg hover:bg-[#8B0000]/10">
                                    View
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
</body>
</html>
