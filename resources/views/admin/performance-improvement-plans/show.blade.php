<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <a href="{{ route('admin.performance-improvement-plans.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $pip->employee->full_name ?? 'Employee deleted' }}'s Improvement Plan</h1>
                    <p class="text-gray-500 mt-1">
                        {{ $pip->employee->job_title ?? '—' }}
                        @if ($pip->employee?->manager)
                            &middot; Reports to {{ $pip->employee->manager->name }}
                        @endif
                        @if ($pip->performancePlan?->cycle)
                            &middot; Triggered from {{ $pip->performancePlan->cycle->name }}
                        @endif
                    </p>
                </div>
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold {{ $pip->isActive() ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                    {{ $pip->isActive() ? 'Active' : 'Closed' }}
                </span>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                <p class="text-[10px] font-bold text-[#8B0000]/60 uppercase tracking-widest">Final Calibration Score</p>
                <p class="text-xl font-black text-gray-900 mt-1">{{ number_format($pip->final_score, 1) }}%</p>
                <p class="text-xs text-gray-400 mt-1">Below the 60% threshold — flagged automatically from End-Year Calibration.</p>
            </div>

            {{-- ── Flagged Areas of Improvement ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Areas of Improvement</h2>
                    <p class="text-xs text-gray-400 mt-1">Every Core Value, Target, and L&amp;D item that scored below 60% at the time this plan was generated.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                <th class="px-6 py-3 text-left">Section</th>
                                <th class="px-3 py-3 text-left">Item</th>
                                <th class="px-3 py-3 text-left">Detail</th>
                                <th class="w-20 py-3 pr-6 text-right">Score</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($pip->items as $item)
                                <tr>
                                    <td class="px-6 py-4 text-gray-600 align-top">{{ $item->sectionLabel() }}</td>
                                    <td class="px-3 py-4 font-bold text-gray-900 align-top">{{ $item->title }}</td>
                                    <td class="px-3 py-4 text-gray-500 align-top">{{ $item->detail }}</td>
                                    <td class="py-4 pr-6 text-right font-semibold text-[#8B0000] align-top">{{ number_format($item->score, 1) }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-400">No items recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ── Progress Notes ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Progress Notes</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse ($pip->notes as $note)
                        <div class="px-6 py-4">
                            <p class="text-sm text-gray-700">{{ $note->note }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $note->user?->name ?? 'Unknown' }} &middot; {{ $note->created_at->format('d M Y H:i') }}</p>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-gray-400">No progress notes yet.</div>
                    @endforelse
                </div>
                <form action="{{ route('admin.performance-improvement-plans.notes.store', $pip) }}" method="POST" class="p-6 border-t border-gray-100 bg-gray-50/50 space-y-3">
                    @csrf
                    <textarea name="note" rows="3" required placeholder="Add a progress note..."
                              class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none"></textarea>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#8B0000] rounded-lg hover:bg-[#5C0000]">Add Note</button>
                </form>
            </div>

            {{-- ── Close ── --}}
            @if ($pip->isActive())
                <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Close This Plan</h2>
                    <form action="{{ route('admin.performance-improvement-plans.close', $pip) }}" method="POST" class="space-y-4">
                        @csrf
                        <textarea name="closure_notes" rows="3" placeholder="Outcome / reason for closing (optional)"
                                  class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none"></textarea>
                        <button type="submit" onclick="return confirm('Close this Performance Improvement Plan?')"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Close Plan
                        </button>
                    </form>
                </div>
            @else
                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                    <p class="text-sm text-gray-700"><strong>Closed by</strong> {{ $pip->closedBy?->name ?? 'Unknown' }} on {{ $pip->closed_at?->format('d M Y') }}</p>
                    @if ($pip->closure_notes)
                        <p class="text-sm text-gray-600 mt-2">{{ $pip->closure_notes }}</p>
                    @endif
                </div>
            @endif
        </div>
    </main>
</body>
</html>
