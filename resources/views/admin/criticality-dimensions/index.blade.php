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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Criticality Dimensions</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Define the weighted dimensions used to score role criticality.</p>
                </div>
                @if ($dimensions->total() < 6)
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.criticality-dimensions.create') }}"
                           class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                            Add Dimension
                        </a>
                    </div>
                @endif
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in shadow-md">
                    <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in shadow-md">
                    <div class="w-8 h-8 bg-red-100 text-red-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-red-800 uppercase tracking-tight">{{ session('error') }}</p>
                </div>
            @endif

            @php $isComplete = (int) $totalWeight === 100; @endphp
            <div class="glass-panel rounded-[2rem] border border-white/50 shadow-md p-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Total Weight Allocated</span>
                    <span class="text-sm font-black {{ $isComplete ? 'text-emerald-600' : 'text-[#8B0000]' }}">{{ $totalWeight }}% / 100%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                    <div class="h-2 rounded-full {{ $isComplete ? 'bg-emerald-500' : 'bg-[#8B0000]' }} transition-all"
                         style="width: {{ min($totalWeight, 100) }}%"></div>
                </div>
                @unless ($isComplete)
                    <p class="text-xs text-gray-400 mt-3">Weights must add up to exactly 100% across all dimensions before scoring can be considered complete.</p>
                @endunless
            </div>

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">

                <div class="px-8 py-5 border-b border-gray-100 flex justify-between items-center">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                        {{ $dimensions->total() }} of 6 {{ Str::plural('dimension', $dimensions->total()) }} used
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Name</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Code</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Weight</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Levels</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($dimensions as $dimension)
                                <tr class="hover:bg-white/60 transition-colors group">
                                    <td class="px-8 py-6">
                                        <span class="font-bold text-gray-900 tracking-tight" title="{{ $dimension->definition }}">
                                            {{ $dimension->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="text-sm text-gray-500">{{ $dimension->code }}</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="text-sm text-gray-700 font-semibold">{{ $dimension->weight }}%</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($dimension->levels as $level)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#8B0000]/5 text-[#8B0000] border border-[#8B0000]/10"
                                                      title="{{ $level->definition }}">
                                                    {{ $level->score }}: {{ $level->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.criticality-dimensions.edit', $dimension) }}"
                                               class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                               title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </a>
                                            <form action="{{ route('admin.criticality-dimensions.destroy', $dimension) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Delete this dimension and all its levels?')"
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
                                    <td colspan="5" class="px-8 py-24 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-[2rem] flex items-center justify-center mb-4 border-2 border-dashed border-gray-100">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v18m6-18v18M3 9h18M3 15h18"/></svg>
                                            </div>
                                            <h3 class="text-gray-900 font-bold text-lg">No Criticality Dimensions Yet</h3>
                                            <p class="text-gray-500 text-sm mt-1 max-w-xs mx-auto">Start by adding your first weighted dimension.</p>
                                            <a href="{{ route('admin.criticality-dimensions.create') }}" class="mt-6 text-[#8B0000] text-sm font-black uppercase tracking-widest hover:text-[#5C0000] transition-all">
                                                + Add Dimension
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($dimensions->hasPages())
                    <div class="px-8 py-5 border-t border-gray-100">
                        {{ $dimensions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
