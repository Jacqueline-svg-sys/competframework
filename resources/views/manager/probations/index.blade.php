<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Probation</h1>
                    <p class="text-gray-500 mt-1">Direct reports currently in, or recently through, their probation period.</p>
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

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Start Date</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">End Date</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($probations as $probation)
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-8 py-5">
                                        <p class="font-bold text-gray-900 text-sm">{{ $probation->employee->full_name ?? 'Employee deleted' }}</p>
                                        <p class="text-xs text-gray-400">{{ $probation->employee->job_title ?? '—' }}</p>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-600">{{ $probation->start_date?->format('d M Y') }}</td>
                                    <td class="px-6 py-5 text-sm text-gray-600">{{ $probation->end_date?->format('d M Y') }}</td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold
                                            {{ $probation->isActive() ? 'bg-amber-100 text-amber-700' : ($probation->isPendingDecision() ? 'bg-blue-100 text-blue-700' : ($probation->decision === 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($probation->decision === 'extended' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700'))) }}">
                                            {{ $probation->statusLabel() }}
                                        </span>
                                        @if ($probation->isActive() && ! $probation->isManagerSubmitted())
                                            <p class="text-[11px] text-amber-600 mt-1 font-semibold">Evaluation due</p>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <a href="{{ route('manager.probations.show', $probation) }}"
                                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[#8B0000] bg-[#8B0000]/5 border border-[#8B0000]/20 rounded-lg hover:bg-[#8B0000]/10">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center text-sm text-gray-400">No probation records for your team.</td>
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
