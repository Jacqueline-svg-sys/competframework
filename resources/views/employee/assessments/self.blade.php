<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('employee.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#7a1020]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            {{-- Header --}}
            <section class="flex items-center gap-4">
                <a href="{{ route('employee.assessments') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Self Assessment: {{ $employee->full_name }}</h1>
                    <p class="text-gray-500 mt-1">{{ $employee->job_title }} &middot; Grade: {{ $employee->job_grade ?? 'Not set' }}</p>
                </div>
            </section>

            {{-- No profile warning --}}
            @if($profile->isEmpty())
                <div class="glass-panel rounded-2xl px-6 py-8 border border-amber-200 bg-amber-50 text-center">
                    <p class="text-amber-800 font-semibold text-sm">No competency profile found for grade "{{ $employee->job_grade }}".</p>
                    <p class="text-amber-600 text-xs mt-1">Please contact an administrator to set up the profile for this job grade.</p>
                </div>
            @endif

            {{-- Success --}}
            @if(session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl flex items-center gap-3">
                    <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Validation error banner --}}
            <div id="validation-error"
                 class="hidden rounded-2xl px-6 py-4 border border-red-200 bg-red-50 flex items-center gap-3">
                <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
                <p id="validation-error-text" class="text-red-700 text-sm font-medium"></p>
            </div>

            <form id="assessment-form" action="{{ route('employee.assessments.self.store') }}" method="POST" class="space-y-8">
                @csrf

                @php
                    $grouped = $competencies->groupBy('competency_type');
                @endphp

                @foreach($grouped as $type => $typeItems)
                    <div class="space-y-4">

                        {{-- Type badge + divider --}}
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
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sub-Competency</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-32">Required</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-64">Self Assessment Score</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($typeItems->sortBy('order') as $competency)
                                            @php
                                                $required = $profile[$competency->id]->required_score ?? null;
                                                $current  = $existing[$competency->id]->assessment_score ?? null;

                                                $profilingDescriptions = [
                                                    '0' => [
                                                        'description' => 'No proficiency in this sub-competency. Has not yet demonstrated any knowledge, understanding, or ability in this area.',
                                                    ],
                                                    '1' => [
                                                        'description' => $competency->awareness_lmi_1_4 ?? '',
                                                    ],
                                                    '2' => [
                                                        'description' => $competency->knowledge_lmi_5_6 ?? '',
                                                    ],
                                                    '3' => [
                                                        'description' => $competency->skill_lmi_7_9 ?? '',
                                                    ],
                                                    '4' => [
                                                        'description' => $competency->advanced_lmi_10_11 ?? '',
                                                    ],
                                                    '5' => [
                                                        'description' => $competency->expert_lmi_12_15 ?? '',
                                                    ],
                                                ];
                                            @endphp
                                            <tr class="hover:bg-white/60 transition-colors"
                                                x-data="{
                                                    hovered: null,
                                                    selected: {{ $current !== null ? "'" . $current . "'" : 'null' }},
                                                    descriptions: {{ Js::from($profilingDescriptions) }},
                                                    get active() { return this.hovered ?? this.selected ?? null; },
                                                    get activeDesc() { return this.active !== null ? this.descriptions[this.active]?.description : null; }
                                                }">
                                                <td class="px-6 py-4">
                                                    <p class="font-bold text-gray-900 text-sm">{{ $competency->sub_competency }}</p>
                                                    <p class="text-xs text-gray-400 mt-0.5 whitespace-normal">{{ $competency->definition }}</p>
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    @if($required)
                                                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-sm font-bold bg-indigo-100 text-indigo-700">
                                                            {{ $required }}
                                                        </span>
                                                    @else
                                                        <span class="text-gray-300 text-xs">—</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="flex flex-col items-center gap-2">
                                                        <div class="flex items-center justify-center gap-1">
                                                            @foreach(['0','1','2','3','4','5'] as $score)
                                                                <label class="cursor-pointer"
                                                                       @mouseenter="hovered = '{{ $score }}'"
                                                                       @mouseleave="hovered = null">
                                                                    <input type="radio"
                                                                           name="scores[{{ $competency->id }}]"
                                                                           value="{{ $score }}"
                                                                           class="sr-only peer"
                                                                           @change="selected = '{{ $score }}'"
                                                                           {{ (string) $current === $score ? 'checked' : '' }}>
                                                                    <span class="flex items-center justify-center w-9 h-9 rounded-xl text-xs font-bold border-2 transition-all
                                                                        peer-checked:bg-[#7a1020] peer-checked:text-white peer-checked:border-[#7a1020]
                                                                        border-gray-200 text-gray-400 hover:border-[#7a1020] hover:text-[#7a1020]">
                                                                        {{ $score }}
                                                                    </span>
                                                                </label>
                                                            @endforeach
                                                        </div>

                                                        <div x-show="active !== null" x-transition class="w-full max-w-xs text-center">
                                                            <p class="text-[11px] text-gray-500 leading-relaxed" x-text="activeDesc"></p>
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

                {{-- Actions --}}
                <div class="flex items-center gap-3 pb-8">
                    <button type="button"
                            onclick="submitAssessment()"
                            class="inline-flex items-center gap-2 bg-[#7a1020] hover:bg-[#5C0000] text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-[#7a1020]/20 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Save Self Assessment
                    </button>
                    <a href="{{ route('employee.assessments') }}"
                       class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 transition-all">
                        Cancel
                    </a>
                </div>

            </form>

            <script>
                function submitAssessment() {
                    const form   = document.getElementById('assessment-form');
                    const total  = {{ $competencies->count() }};
                    const scored = form.querySelectorAll('input[type="radio"]:checked').length;
                    const banner = document.getElementById('validation-error');
                    const text   = document.getElementById('validation-error-text');

                    if (scored < total) {
                        const missing = total - scored;
                        text.textContent = missing + ' competenc' + (missing === 1 ? 'y has' : 'ies have') +
                            ' not been scored yet. Please score all competencies before saving.';
                        banner.classList.remove('hidden');
                        banner.scrollIntoView({ behavior: 'smooth', block: 'center' });

                        const allRows = form.querySelectorAll('tbody tr');
                        for (const row of allRows) {
                            if (!row.querySelector('input[type="radio"]:checked')) {
                                setTimeout(() => row.scrollIntoView({ behavior: 'smooth', block: 'center' }), 400);
                                break;
                            }
                        }
                        return;
                    }

                    banner.classList.add('hidden');
                    form.submit();
                }
            </script>

        </div>
    </main>
</body>
</html>