<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">
    @include('components.nav')
    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>
        @include('components.header')
        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <a href="{{ route('admin.competency-profiles.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Profile: {{ $jobGrade }}</h1>
                    <p class="text-gray-500 mt-1">Set the required proficiency score (1–5) for each competency.</p>
                </div>
            </section>

            <form action="{{ route('admin.competency-profiles.update', urlencode($jobGrade)) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                @php
                    $grouped = $competencies->groupBy('competency_type');
                @endphp

                @foreach($grouped as $type => $typeItems)
                    <div class="space-y-4">
                        <div class="flex items-center gap-4">
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border
                                {{ $type === 'Core Competency' ? 'bg-indigo-100 text-indigo-700 border-indigo-200' : 'bg-amber-100 text-amber-700 border-amber-200' }}">
                                {{ $type }}
                            </span>
                            <div class="flex-1 h-px bg-gray-200"></div>
                        </div>

                        <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-gray-50/30">
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest w-48">Broad Competency</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sub-Competency</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest w-56 text-center">Required Score (Profile)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($typeItems->sortBy('order') as $competency)
                                            @php
                                                $currentScore = ($existing[$competency->id] ?? null) ? (string)$existing[$competency->id] : 'N/A';

                                                // Per-competency descriptions pulled from the database columns
                                                $profilingDescriptions = [
                                                    'N/A' => [
                                                        'label'       => 'Not Applicable',
                                                        'description' => 'Not required to apply or demonstrate this competency. This competency is not applicable to this role/position.',
                                                    ],
                                                    '1' => [
                                                        'label'       => 'Awareness (LMI 1–4)',
                                                        'description' => $competency->awareness_lmi_1_4 ?? '',
                                                    ],
                                                    '2' => [
                                                        'label'       => 'Knowledge (LMI 5–6)',
                                                        'description' => $competency->knowledge_lmi_5_6 ?? '',
                                                    ],
                                                    '3' => [
                                                        'label'       => 'Skill (LMI 7–9)',
                                                        'description' => $competency->skill_lmi_7_9 ?? '',
                                                    ],
                                                    '4' => [
                                                        'label'       => 'Advanced (LMI 10–11)',
                                                        'description' => $competency->advanced_lmi_10_11 ?? '',
                                                    ],
                                                    '5' => [
                                                        'label'       => 'Expert (LMI 12–15)',
                                                        'description' => $competency->expert_lmi_12_15 ?? '',
                                                    ],
                                                ];
                                            @endphp
                                            <tr class="hover:bg-white/60 transition-colors"
                                                x-data="{
                                                    hovered: null,
                                                    selected: '{{ $currentScore }}',
                                                    descriptions: {{ Js::from($profilingDescriptions) }},
                                                    get active() { return this.hovered ?? this.selected ?? null; },
                                                    get activeLabel() { return this.active ? this.descriptions[this.active]?.label : null; },
                                                    get activeDesc() { return this.active ? this.descriptions[this.active]?.description : null; }
                                                }">
                                                <td class="px-6 py-4">
                                                    <span class="text-xs font-semibold text-gray-500">{{ $competency->broad_competency }}</span>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <p class="font-bold text-gray-900 text-sm">{{ $competency->sub_competency }}</p>
                                                    <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $competency->definition }}</p>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="flex flex-col items-center gap-2">

                                                        {{-- Score buttons --}}
                                                        <div class="flex items-center justify-center gap-1">
                                                            @foreach(['1','2','3','4','5'] as $score)
                                                                <label class="cursor-pointer"
                                                                       @mouseenter="hovered = '{{ $score }}'"
                                                                       @mouseleave="hovered = null">
                                                                    <input type="radio"
                                                                           name="scores[{{ $competency->id }}]"
                                                                           value="{{ $score }}"
                                                                           class="sr-only peer"
                                                                           @change="selected = '{{ $score }}'"
                                                                           {{ ($existing[$competency->id] ?? null) == $score ? 'checked' : '' }}>
                                                                    <span class="flex items-center justify-center w-9 h-9 rounded-xl text-xs font-bold border-2 transition-all
                                                                        peer-checked:bg-[#8B0000] peer-checked:text-white peer-checked:border-[#8B0000]
                                                                        border-gray-200 text-gray-400 hover:border-[#8B0000] hover:text-[#8B0000]">
                                                                        {{ $score }}
                                                                    </span>
                                                                </label>
                                                            @endforeach

                                                            {{-- N/A option --}}
                                                            <label class="cursor-pointer ml-1"
                                                                   @mouseenter="hovered = 'N/A'"
                                                                   @mouseleave="hovered = null">
                                                                <input type="radio"
                                                                       name="scores[{{ $competency->id }}]"
                                                                       value=""
                                                                       class="sr-only peer"
                                                                       @change="selected = 'N/A'"
                                                                       {{ !isset($existing[$competency->id]) ? 'checked' : '' }}>
                                                                <span class="flex items-center justify-center w-10 h-9 rounded-xl text-xs font-bold border-2 transition-all
                                                                    peer-checked:bg-gray-200 peer-checked:text-gray-600 peer-checked:border-gray-400
                                                                    border-gray-200 text-gray-300 hover:border-gray-400 hover:text-gray-500">
                                                                    N/A
                                                                </span>
                                                            </label>
                                                        </div>

                                                        {{-- Per-competency description --}}
                                                        <div x-show="active" x-transition class="w-full max-w-xs text-center">
                                                            <p class="text-[11px] font-bold text-[#8B0000]" x-text="activeLabel"></p>
                                                            <p class="text-[11px] text-gray-500 leading-relaxed mt-0.5" x-text="activeDesc"></p>
                                                        </div>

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

                <div class="flex items-center gap-3 pb-8">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Save Profile
                    </button>
                    <a href="{{ route('admin.competency-profiles.index') }}"
                       class="text-sm text-gray-500 hover:text-gray-700 font-medium px-4 py-2.5 rounded-xl hover:bg-gray-100 transition-all">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </main>
</body>
</html>