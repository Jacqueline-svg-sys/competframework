<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <a href="{{ route('manager.assessments.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Assess: {{ $employee->full_name }}</h1>
                    <p class="text-gray-500 mt-1">{{ $employee->job_title }} &middot; Grade: {{ $employee->job_grade ?? 'Not set' }}</p>
                </div>
            </section>

            @if($profile->isEmpty())
                <div class="glass-panel rounded-2xl px-6 py-8 border border-amber-200 bg-amber-50 text-center">
                    <p class="text-amber-800 font-semibold text-sm">No competency profile found for grade "{{ $employee->job_grade }}".</p>
                    <p class="text-amber-600 text-xs mt-1">Please contact an administrator to set up the profile for this job grade.</p>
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

            <form id="assessment-form" action="{{ route('manager.assessments.update', $employee) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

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
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-28">Required</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-28">Self Score</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-56">Manager Score</th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                                Recommended Activity
                                                <span class="ml-1 text-[#8B0000]/60 normal-case font-normal tracking-normal">— ⚡ AI assisted</span>
                                            </th>
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-48">Target Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($typeItems->sortBy('order') as $competency)
                                            @php
                                                $required  = $profile[$competency->id] ?? null;
                                                $selfScore = $selfAssessments[$competency->id]->assessment_score ?? null;
                                                $current   = $existing[$competency->id]->assessment_score ?? null;
                                                $activity  = $existing[$competency->id]->recommended_activity ?? '';
                                                $targetYear  = old("target_year.$competency->id", $existing[$competency->id]->target_year ?? null);
                                                $targetMonth = old("target_month.$competency->id", $existing[$competency->id]->target_month ?? null);

                                                $profilingDescriptions = [
                                                    '0' => ['description' => 'Employee has no proficiency in this sub-competency. Has not yet demonstrated any knowledge, understanding, or ability in this area and requires foundational development before meaningful application is possible.'],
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
                                                    descriptions: {{ Js::from($profilingDescriptions) }},
                                                    get active() { return this.hovered ?? this.selected ?? null; },
                                                    get activeDesc() { return this.active !== null ? this.descriptions[this.active]?.description : null; }
                                                }">

                                                {{-- Sub-Competency --}}
                                                <td class="px-6 py-4">
                                                    <p class="font-bold text-gray-900 text-sm">{{ $competency->sub_competency }}</p>
                                                    <p class="text-xs text-gray-400 mt-0.5 whitespace-normal">{{ $competency->definition }}</p>
                                                </td>

                                                {{-- Required --}}
                                                <td class="px-6 py-4 text-center">
                                                    @if($required)
                                                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-sm font-bold bg-indigo-100 text-indigo-700">
                                                            {{ $required->required_score }}
                                                        </span>
                                                    @else
                                                        <span class="text-gray-300 text-xs">—</span>
                                                    @endif
                                                </td>

                                                {{-- Self Score (read-only) --}}
                                                <td class="px-6 py-4 text-center">
                                                    @if(!is_null($selfScore))
                                                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-sm font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                                            {{ $selfScore }}
                                                        </span>
                                                    @else
                                                        <span class="text-gray-300 text-xs">—</span>
                                                    @endif
                                                </td>

                                                {{-- Manager Score bubbles --}}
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
                                                                           data-competency-score="{{ $competency->id }}"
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

                                                {{-- Recommended Activity + AI button --}}
                                                <td class="px-6 py-4">
                                                    <div class="flex gap-2 items-center">
                                                        <input type="text"
                                                               name="activities[{{ $competency->id }}]"
                                                               id="activity_{{ $competency->id }}"
                                                               value="{{ old('activities.' . $competency->id, $activity) }}"
                                                               placeholder="Optional activity..."
                                                               class="flex-1 px-3 py-2 rounded-xl border border-gray-200 bg-white text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all min-w-0"/>

                                                        <button type="button"
                                                                id="ai-btn-{{ $competency->id }}"
                                                                onclick="aiSuggest({{ $competency->id }})"
                                                                title="Get AI activity suggestion"
                                                                class="shrink-0 inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#8B0000]/10 hover:bg-[#8B0000]/20 text-[#8B0000] transition-all">
                                                            {{-- lightning bolt icon --}}
                                                            <svg id="ai-icon-{{ $competency->id }}" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </td>

                                                {{-- Target Date --}}
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-1.5 justify-center">
                                                        <select name="target_month[{{ $competency->id }}]"
                                                                class="w-28 px-2 py-2 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all appearance-none">
                                                            <option value="">Month</option>
                                                            @foreach(\App\Models\CompetencyAssessment::MONTHS as $num => $name)
                                                                <option value="{{ $num }}" {{ (int) $targetMonth === $num ? 'selected' : '' }}>{{ $name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="4"
                                                               name="target_year[{{ $competency->id }}]"
                                                               value="{{ $targetYear }}"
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

                <div class="flex items-center gap-3 pb-8">
                    <button type="button"
                            onclick="submitAssessment()"
                            class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Save Assessment
                    </button>
                   <a href="{{ route('manager.assessments.report', $employee) }}"
                       class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 transition-all">
                        View Gap Report
                    </a>
                </div>
            </form>
        </div>
    </main>

    <script>
        // ── Form validation ──────────────────────────────────────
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

        // ── AI Activity Suggestion ───────────────────────────────
        const spinnerSVG = `<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>`;

        const boltSVG = `<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>`;

        async function aiSuggest(competencyId) {
            const btn           = document.getElementById('ai-btn-' + competencyId);
            const icon          = document.getElementById('ai-icon-' + competencyId);
            const activityInput = document.getElementById('activity_' + competencyId);

            // Read the currently selected manager score for this competency
            const scoreInput  = document.querySelector(`input[data-competency-score="${competencyId}"]:checked`);
            const managerScore = scoreInput ? scoreInput.value : null;

            // Loading state
            btn.disabled   = true;
            icon.outerHTML = spinnerSVG;

            try {
                const res = await fetch('{{ route('manager.assessments.ai-suggest', $employee) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept':       'application/json',
                    },
                    body: JSON.stringify({
                        competency_id: competencyId,
                        manager_score: managerScore,
                    }),
                });

                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message ?? 'AI request failed. Please try again.');
                }

                const data         = await res.json();
                activityInput.value = data.suggestion;

                // Flash green to confirm
                activityInput.classList.add('border-green-400', 'ring-2', 'ring-green-200');
                setTimeout(() => activityInput.classList.remove('border-green-400', 'ring-2', 'ring-green-200'), 2000);

            } catch (e) {
                alert(e.message);
            } finally {
                btn.disabled = false;
                // Re-select the icon element after outerHTML swap
                document.getElementById('ai-btn-' + competencyId)
                    .querySelector('svg').outerHTML = boltSVG;
            }
        }
    </script>

</body>
</html>