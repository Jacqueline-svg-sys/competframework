<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('employee.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#7a1020]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <a href="{{ route('employee.performance-improvement-plans.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Performance Improvement Plan</h1>
                    <p class="text-gray-500 mt-1">Final Score: {{ number_format($pip->final_score, 1) }}% &middot; {{ $pip->items->count() }} area(s) of improvement flagged</p>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold {{ $pip->isActive() ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $pip->isActive() ? 'Active' : 'Closed' }}
                    </span>
                    @if ($pip->isClosed())
                        <p class="text-xs text-gray-400 mt-1">Approved by {{ $pip->approved_by_name ?? $pip->closedBy?->name ?? 'Unknown' }}</p>
                    @endif
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if ($employeePlans->count() > 1)
                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">All Your Improvement Plans</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($employeePlans as $plan)
                            <a href="{{ route('employee.performance-improvement-plans.show', $plan) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $plan->id === $pip->id ? 'bg-[#8B0000] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                {{ $plan->created_at->format('d M Y') }} &middot; {{ $plan->isActive() ? 'Active' : ($plan->isPendingApproval() ? 'Pending Approval' : 'Closed') }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ── Plan Dates (read-only) ── --}}
            <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Start Date</p>
                    <p class="text-sm text-gray-700">{{ $pip->start_date?->format('d M Y') ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">End Date</p>
                    <p class="text-sm text-gray-700">{{ $pip->end_date?->format('d M Y') ?? '—' }}</p>
                </div>
            </div>

            {{-- ── Areas of Improvement ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Areas of Improvement</h2>
                    <p class="text-xs text-gray-400 mt-1">These are the Core Value, Target, and L&amp;D items that scored below 60%.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full table-fixed text-sm border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                <th class="w-[16%] px-6 py-3 text-left">Section</th>
                                <th class="w-[18%] px-3 py-3 text-left">Item</th>
                                <th class="w-[25%] px-3 py-3 text-left">Detail</th>
                                <th class="w-[41%] px-3 py-3 pr-6 text-left">Assessment</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($pip->items as $item)
                                <tr>
                                    <td class="px-6 py-4 text-gray-600 align-top whitespace-normal break-words">{{ $item->sectionLabel() }}</td>
                                    <td class="px-3 py-4 font-bold text-gray-900 align-top whitespace-normal break-words">{{ $item->title }}</td>
                                    <td class="px-3 py-4 text-gray-500 align-top whitespace-normal break-words">{{ $item->detail }}</td>
                                    <td class="px-3 py-4 pr-6 align-top whitespace-normal break-words">
                                        @if ($item->assessment)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->assessment === 'met' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                                {{ $item->assessmentLabel() }}
                                            </span>
                                            @if ($item->assessment_comment)
                                                <p class="text-xs text-gray-500 mt-1.5">{{ $item->assessment_comment }}</p>
                                            @endif
                                        @else
                                            <span class="text-xs text-gray-400">Not yet assessed</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-400">No items recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ── Overall Comments — one per role, none can overwrite another's ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Overall Comments</h2>
                </div>

                @foreach (['adminNote' => 'admin', 'managerNote' => 'manager'] as $relation => $roleKey)
                    @php $roleNote = $pip->{$relation}; @endphp
                    <div class="px-6 py-4 border-b border-gray-100 last:border-b-0">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">{{ \App\Models\PerformanceImprovementPlanNote::ROLE_LABELS[$roleKey] }}</p>
                        @if ($roleNote)
                            <div class="flex items-center gap-2">
                                @if ($roleNote->status)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $roleNote->status === 'pass' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $roleNote->statusLabel() }}
                                    </span>
                                @endif
                                <p class="text-xs text-gray-400">{{ $roleNote->user?->name ?? 'Unknown' }} &middot; {{ $roleNote->updated_at->format('d M Y H:i') }}</p>
                            </div>
                            <p class="text-sm text-gray-700 mt-1.5">{{ $roleNote->note }}</p>
                        @else
                            <p class="text-sm text-gray-400">No comment yet.</p>
                        @endif
                    </div>
                @endforeach
            </div>

            @if (! $pip->isActive())
                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                    <p class="text-sm text-gray-700"><strong>Approved by</strong> {{ $pip->approved_by_name ?? $pip->closedBy?->name ?? 'Unknown' }} <strong>on</strong> {{ $pip->closed_at?->format('d M Y') }}</p>
                    @if ($pip->closure_notes)
                        <p class="text-sm text-gray-600 mt-2">{{ $pip->closure_notes }}</p>
                    @endif
                </div>
            @endif
        </div>
    </main>
</body>
</html>
