<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">
            {{-- Header --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Competencies</h1>
                    <p class="text-gray-500 mt-1">Manage core and leadership competency frameworks.</p>
                </div>
                <a href="{{ route('admin.competencies.create') }}"
                   class="inline-flex items-center justify-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Add Competency
                </a>
            </section>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in">
                    <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    </div>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if($competencies->isEmpty())
                <div class="glass-panel rounded-[2.5rem] py-20 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-3xl flex items-center justify-center mx-auto mb-4 text-gray-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-3-3v6M4.5 12a7.5 7.5 0 1115 0 7.5 7.5 0 01-15 0z"/></svg>
                    </div>
                    <p class="text-gray-500">No competencies found in the system.</p>
                    <a href="{{ route('admin.competencies.create') }}" class="text-[#8B0000] hover:underline font-semibold mt-2 inline-block">Add your first competency</a>
                </div>
            @else
                @php
                    $allCompetencies = \App\Models\Competency::orderBy('competency_type')
                        ->orderBy('broad_competency')
                        ->orderBy('order')
                        ->get();
                    $byType = $allCompetencies->groupBy('competency_type');

                    $typeColors = [
                        'Core Competency'       => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                        'Leadership Competency' => 'bg-amber-100 text-amber-700 border-amber-200',
                    ];
                @endphp

                @foreach($byType as $type => $typeItems)
                    <div class="space-y-6">
                        {{-- Type Section Divider --}}
                        <div class="flex items-center gap-4 pt-4">
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border {{ $typeColors[$type] ?? 'bg-gray-100' }}">
                                {{ $type }}
                            </span>
                            <div class="flex-1 h-px bg-gray-200"></div>
                            <span class="text-xs text-gray-400 font-medium uppercase tracking-tight">{{ $typeItems->count() }} Sub-Items</span>
                        </div>

                        @foreach($typeItems->groupBy('broad_competency') as $broad => $items)
                            <div class="space-y-3">
                                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-widest pl-2">{{ $broad }}</h3>

                                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50 transition-all duration-300">
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-left border-collapse">
                                            <thead>
                                                <tr class="bg-gray-50/30">
                                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest w-20">Order</th>
                                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sub-Competency</th>
                                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest hidden md:table-cell">Levels</th>
                                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100">
                                                @foreach($items as $competency)
                                                    <tr class="hover:bg-white/60 transition-colors group">
                                                        <td class="px-8 py-6">
                                                            <span class="text-xs font-bold text-gray-400 bg-gray-100 w-8 h-8 flex items-center justify-center rounded-lg">{{ $competency->order ?? '—' }}</span>
                                                        </td>
                                                        <td class="px-8 py-6">
                                                            <p class="font-bold text-gray-900 leading-tight">{{ $competency->sub_competency }}</p>
                                                            <p class="text-xs text-gray-500 line-clamp-1 mt-1 max-w-xs">{{ $competency->definition }}</p>
                                                        </td>
                                                        <td class="px-8 py-6 hidden md:table-cell">
                                                            <div class="flex gap-1">
                                                                @php
                                                                    $levels = [
                                                                        '1' => $competency->awareness_lmi_1_4,
                                                                        '2' => $competency->knowledge_lmi_5_6,
                                                                        '3' => $competency->skill_lmi_7_9,
                                                                        '4' => $competency->advanced_lmi_10_11,
                                                                        '5' => $competency->expert_lmi_12_15,
                                                                    ];
                                                                @endphp
                                                                @foreach($levels as $label => $val)
                                                                    <div title="{{ $label }}" class="w-6 h-6 rounded flex items-center justify-center text-[10px] font-bold {{ $val ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-300' }}">
                                                                        {{ $label }}
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </td>
                                                        <td class="px-8 py-6 text-right">
                                                            <div class="flex items-center justify-end gap-3">
                                                                <a href="{{ route('admin.competencies.edit', $competency) }}"
                                                                   class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                                </a>
                                                                <form action="{{ route('admin.competencies.destroy', $competency) }}" method="POST" class="inline" onsubmit="return confirm('Confirm deletion?')">
                                                                    @csrf @method('DELETE')
                                                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100">
                                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/></svg>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            @endif
        </div>
    </main>
</body>
</html>
