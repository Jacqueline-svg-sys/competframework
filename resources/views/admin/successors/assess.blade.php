<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#8B0000]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Assess Readiness: {{ $successor->employee?->full_name }}</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">
                        Scoring against <strong>{{ $successor->target_job_grade }}</strong> (target for {{ $successor->criticalRole?->job_title }}).
                        This is a separate readiness check — it does not touch this employee's regular competency assessments.
                    </p>
                </div>
                <a href="{{ route('admin.successors.show', $successor) }}"
                   class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Cancel
                </a>
            </section>

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.successors.assess.store', $successor) }}" method="POST" class="space-y-8">
                @csrf

                @php $grouped = $competencies->groupBy('competency_type'); @endphp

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
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sub-Competency</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-32">Required</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-64">Readiness Score</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest w-64">L&amp;D Intervention</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-48">Target Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($typeItems as $competency)
                                            @php
                                                $required = $competency->required_score;
                                                $current = old("scores.$competency->competency_id", $existingScores[$competency->competency_id] ?? null);
                                                $currentIntervention = old("interventions.$competency->competency_id", $existingInterventions[$competency->competency_id] ?? null);
                                                $currentYear = old("target_year.$competency->competency_id", $existingTargetYears[$competency->competency_id] ?? null);
                                                $currentMonth = old("target_month.$competency->competency_id", $existingTargetMonths[$competency->competency_id] ?? null);

                                                $profilingDescriptions = [
                                                    '0' => ['description' => 'No proficiency in this sub-competency. Has not yet demonstrated any knowledge, understanding, or ability in this area.'],
                                                    '1' => ['description' => $competency->awareness_lmi_1_4 ?? ''],
                                                    '2' => ['description' => $competency->knowledge_lmi_5_6 ?? ''],
                                                    '3' => ['description' => $competency->skill_lmi_7_9 ?? ''],
                                                    '4' => ['description' => $competency->advanced_lmi_10_11 ?? ''],
                                                    '5' => ['description' => $competency->expert_lmi_12_15 ?? ''],
                                                ];
                                            @endphp
                                            <tr class="hover:bg-white/60 transition-colors"
                                                x-data="{
                                                    hovered: null,
                                                    selected: {{ $current !== null ? "'" . $current . "'" : 'null' }},
                                                    descriptions: {{ \Illuminate\Support\Js::from($profilingDescriptions) }},
                                                    get active() { return this.hovered ?? this.selected ?? null; },
                                                    get activeDesc() { return this.active !== null ? this.descriptions[this.active]?.description : null; }
                                                }">
                                                <td class="px-6 py-4">
                                                    <p class="font-bold text-gray-900 text-sm">{{ $competency->sub_competency }}</p>
                                                    <p class="text-xs text-gray-400 mt-0.5 whitespace-normal">{{ $competency->definition }}</p>
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    @if($required !== null)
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
                                                                           name="scores[{{ $competency->competency_id }}]"
                                                                           value="{{ $score }}"
                                                                           class="sr-only peer"
                                                                           @change="selected = '{{ $score }}'"
                                                                           {{ (string) $current === $score ? 'checked' : '' }}>
                                                                    <span class="flex items-center justify-center w-9 h-9 rounded-xl text-xs font-bold border-2 transition-all
                                                                        peer-checked:bg-[#8B0000] peer-checked:text-white peer-checked:border-[#8B0000]
                                                                        border-gray-200 text-gray-400 hover:border-[#8B0000] hover:text-[#8B0000]">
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

                                                {{-- L&D Intervention + AI button --}}
                                                <td class="px-6 py-4">
                                                    <div class="flex gap-2 items-center">
                                                        <input type="text"
                                                               name="interventions[{{ $competency->competency_id }}]"
                                                               id="intervention_{{ $competency->competency_id }}"
                                                               value="{{ $currentIntervention }}"
                                                               placeholder="Optional intervention..."
                                                               class="flex-1 px-3 py-2 rounded-xl border border-gray-200 bg-white text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all min-w-0"/>

                                                        <button type="button"
                                                                id="ai-btn-{{ $competency->competency_id }}"
                                                                onclick="aiSuggestIntervention({{ $competency->competency_id }})"
                                                                title="Get AI intervention suggestion"
                                                                class="shrink-0 inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#8B0000]/10 hover:bg-[#8B0000]/20 text-[#8B0000] transition-all">
                                                            <svg id="ai-icon-{{ $competency->competency_id }}" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </td>

                                                {{-- Target Date --}}
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-1.5 justify-center">
                                                        <select name="target_month[{{ $competency->competency_id }}]"
                                                                class="w-28 px-2 py-2 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all appearance-none">
                                                            <option value="">Month</option>
                                                            @foreach(\App\Models\SuccessorCompetencyScore::MONTHS as $num => $name)
                                                                <option value="{{ $num }}" {{ (int) $currentMonth === $num ? 'selected' : '' }}>{{ $name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="4"
                                                               name="target_year[{{ $competency->competency_id }}]"
                                                               value="{{ $currentYear }}"
                                                               placeholder="e.g. 2026"
                                                               class="w-20 px-2 py-2 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 text-center focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all"/>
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

                @if($competencies->isEmpty())
                    <div class="glass-panel rounded-2xl px-6 py-8 border border-amber-200 bg-amber-50 text-center">
                        <p class="text-amber-800 font-semibold text-sm">No competency profile found for job grade "{{ $successor->target_job_grade }}".</p>
                    </div>
                @endif

                {{-- Readiness (computed) / Notes --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50 p-6 space-y-5">
                    <div class="rounded-xl bg-[#8B0000]/5 border border-[#8B0000]/10 px-5 py-4">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Current Readiness (based on saved scores)</p>
                        @if($assessment['suggestedReadiness'])
                            <p class="text-lg font-black text-[#8B0000]">{{ \App\Models\Successor::READINESS_LABELS[$assessment['suggestedReadiness']] }}</p>
                        @else
                            <p class="text-lg font-black text-gray-400">Not Assessed</p>
                        @endif
                        <p class="text-xs text-gray-500 mt-1">{{ $assessment['reason'] }}</p>
                        <p class="text-[11px] text-gray-400 mt-2">This updates automatically from the scores below once saved — it isn't set manually.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Notes</label>
                        <textarea name="notes" rows="4"
                                  placeholder="Readiness gaps, strengths, development needs..."
                                  class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('notes') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('notes', $successor->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3 pb-8">
                    <button type="submit" onclick="return confirm('Submit this readiness assessment to the manager for approval? You won\'t be able to edit it until they reopen it.')"
                            class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        Submit for Approval
                    </button>
                    <a href="{{ route('admin.successors.show', $successor) }}"
                       class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </main>

    <script>
        const spinnerSVG = `<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>`;

        const boltSVG = `<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>`;

        async function aiSuggestIntervention(competencyId) {
            const btn = document.getElementById('ai-btn-' + competencyId);
            const interventionInput = document.getElementById('intervention_' + competencyId);
            const scoreInput = document.querySelector(`input[name="scores[${competencyId}]"]:checked`);
            const score = scoreInput ? scoreInput.value : null;

            btn.disabled = true;
            btn.querySelector('svg').outerHTML = spinnerSVG;

            try {
                const res = await fetch('{{ route('admin.successors.ai-suggest', $successor) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        competency_id: competencyId,
                        score: score,
                    }),
                });

                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message ?? 'AI request failed. Please try again.');
                }

                const data = await res.json();
                interventionInput.value = data.suggestion;

                interventionInput.classList.add('border-green-400', 'ring-2', 'ring-green-200');
                setTimeout(() => interventionInput.classList.remove('border-green-400', 'ring-2', 'ring-green-200'), 2000);

            } catch (e) {
                alert(e.message);
            } finally {
                btn.disabled = false;
                btn.querySelector('svg').outerHTML = boltSVG;
            }
        }
    </script>
</body>
</html>
