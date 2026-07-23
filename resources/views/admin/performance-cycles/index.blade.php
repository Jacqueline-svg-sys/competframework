<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Performance Cycles</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Configure and run the performance management calendar.</p>
                </div>
                <a href="{{ route('admin.performance-cycles.create') }}"
                   class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                    New Cycle
                </a>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-md">
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-md">
                    <p class="text-sm font-bold text-red-800 uppercase tracking-tight">{{ session('error') }}</p>
                </div>
            @endif

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Cycle</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Period</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Weighting</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Phases</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($cycles as $cycle)
                                @php
                                    $totalWeight = $cycle->core_values_weight + $cycle->individual_targets_weight + $cycle->ld_weight;
                                    $openCount = $cycle->phases->where('status', 'open')->count();
                                    $closedCount = $cycle->phases->where('status', 'closed')->count();
                                    $statusColors = [
                                        'draft' => 'bg-gray-100 text-gray-600',
                                        'active' => 'bg-emerald-100 text-emerald-700',
                                        'archived' => 'bg-gray-200 text-gray-500',
                                    ];
                                @endphp
                                <tr class="hover:bg-white/60 transition-colors group">
                                    <td class="px-8 py-6">
                                        <a href="{{ route('admin.performance-cycles.edit', $cycle) }}" class="font-bold text-gray-900 tracking-tight hover:text-[#8B0000]">
                                            {{ $cycle->name }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="text-sm text-gray-700">{{ $cycle->start_date->format('d M Y') }} – {{ $cycle->end_date->format('d M Y') }}</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="text-sm font-semibold {{ $totalWeight === 100 ? 'text-emerald-600' : 'text-[#8B0000]' }}">{{ $totalWeight }}%</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="text-xs text-gray-500">{{ $openCount }} open · {{ $closedCount }} closed · {{ $cycle->phases_count }} total</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $statusColors[$cycle->status] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ \App\Models\PerformanceCycle::STATUSES[$cycle->status] ?? $cycle->status }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.performance-cycles.edit', $cycle) }}"
                                               class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                               title="Manage">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </a>
                                            <form action="{{ route('admin.performance-cycles.destroy', $cycle) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Delete this performance cycle, including all its phases and rating bands?')"
                                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                                        title="Delete">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-8 py-24 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-[2rem] flex items-center justify-center mb-4 border-2 border-dashed border-gray-100">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                            <h3 class="text-gray-900 font-bold text-lg">No Performance Cycles Yet</h3>
                                            <p class="text-gray-500 text-sm mt-1 max-w-xs mx-auto">Create your first cycle to start configuring the performance calendar.</p>
                                            <a href="{{ route('admin.performance-cycles.create') }}" class="mt-6 text-[#8B0000] text-sm font-black uppercase tracking-widest hover:text-[#5C0000] transition-all">
                                                + New Cycle
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($cycles->hasPages())
                    <div class="px-8 py-5 border-t border-gray-100">
                        {{ $cycles->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
