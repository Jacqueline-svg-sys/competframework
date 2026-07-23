<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">

        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-6">

            {{-- ── Page Header ─────────────────────────────────────────── --}}
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                        <a href="{{ route('admin.trainings.index', ['tab' => 'roi']) }}"
                           class="hover:text-[#8B0000] transition-colors">ROI</a>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="text-gray-600 font-medium">New ROI Record</span>
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Add ROI Record</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Select a subsidiary and period to auto-calculate ROI from all trainings in that window.</p>
                </div>
                <a href="{{ route('admin.trainings.index', ['tab' => 'roi']) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm self-start">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to ROI
                </a>
            </section>

            {{-- ── Validation Errors ───────────────────────────────────── --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-2xl px-6 py-4">
                    <p class="text-sm font-bold text-red-700 mb-2 uppercase tracking-tight">Please fix the following errors:</p>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm text-red-600 flex items-start gap-2">
                                <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ── Form ────────────────────────────────────────────────── --}}
            <form action="{{ route('admin.training-roi.store') }}" method="POST" x-data="roiForm()">
                @csrf

                {{-- Hidden computed fields submitted with form --}}
                <input type="hidden" name="total_training_cost" :value="totalInvestment">
                <input type="hidden" name="benefit_value"       :value="totalRevenue">
                <input type="hidden" name="roi_percentage"      :value="roiPercentage ?? ''">
                <input type="hidden" name="quarter"             :value="quarter">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- ══ LEFT COLUMN ══════════════════════════════════════ --}}
                    <div class="lg:col-span-1 space-y-5">

                        {{-- Organisation --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">

                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Organisation</h2>

                            {{-- Subsidiary --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                    Subsidiary <span class="text-red-500">*</span>
                                </label>
                                <select name="subsidiary_id" required
                                        @change="onSubsidiaryChange($event)"
                                        class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] @error('subsidiary_id') border-red-400 bg-red-50 @enderror">
                                    <option value="">— Select Subsidiary —</option>
                                    @foreach ($subsidiaries as $sub)
                                        <option value="{{ $sub->id }}"
                                                data-is-group="{{ $sub->is_group_wide ?? false ? 'true' : 'false' }}"
                                                {{ old('subsidiary_id') == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subsidiary_id')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Companies (auto-populated, read-only tags) --}}
                            <div x-show="selectedCompanies.length > 0" x-transition>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                    Companies Included
                                </label>
                                <div class="flex flex-wrap gap-1.5 p-3 bg-gray-50 border border-gray-200 rounded-xl min-h-[40px]">
                                    <template x-for="company in selectedCompanies" :key="company.id">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-[#8B0000]/10 text-[#8B0000]"
                                              x-text="company.name"></span>
                                    </template>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">
                                    <span x-text="isGroupWide ? 'All subsidiaries and companies (Group Wide)' : 'All companies under this subsidiary'"></span>
                                </p>
                            </div>

                            {{-- Hidden company_id inputs --}}
                            <template x-for="company in selectedCompanies" :key="company.id">
                                <input type="hidden" name="company_ids[]" :value="company.id">
                            </template>

                        </div>

                        {{-- Duration / Period --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">

                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Duration</h2>

                            {{-- Period Start --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                    Period Start <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="period_start"
                                       x-model="periodStart"
                                       @change="fetchTrainings()"
                                       value="{{ old('period_start') }}"
                                       class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                @error('period_start')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Period End --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                    Period End <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="period_end"
                                       x-model="periodEnd"
                                       @change="fetchTrainings()"
                                       value="{{ old('period_end') }}"
                                       class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                @error('period_end')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Quarter (auto) --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">Quarter (auto)</label>
                                <input type="text" readonly :value="quarterLabel"
                                       class="w-full px-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-500 font-semibold cursor-not-allowed">
                                <p class="text-xs text-gray-400 mt-1">Derived from period start date.</p>
                            </div>

                            {{-- Period days --}}
                            <div x-show="periodDays !== null" x-transition>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">Duration</label>
                                <div class="px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 font-semibold">
                                    <span x-text="periodDays"></span> days
                                </div>
                            </div>

                        </div>

                        {{-- ROI Summary --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-3">
                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Summary</h2>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">Total Investment</span>
                                <span class="font-bold text-gray-900">GHS <span x-text="fmt(totalInvestment)">0.00</span></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">Total Revenue</span>
                                <span class="font-bold text-emerald-600">GHS <span x-text="fmt(totalRevenue)">0.00</span></span>
                            </div>
                            <div class="border-t border-gray-100 pt-3 flex justify-between text-sm items-center">
                                <span class="text-gray-500 font-medium">ROI</span>
                                <span class="font-black text-lg"
                                      :class="roiPercentage === null ? 'text-gray-400' : (roiPositive ? 'text-emerald-600' : 'text-red-600')"
                                      x-text="roiLabel">—</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 font-medium">Trainings Found</span>
                                <span class="font-bold text-gray-900" x-text="matchedTrainings.length">0</span>
                            </div>
                        </div>

                    </div>

                    {{-- ══ RIGHT COLUMN ═════════════════════════════════════ --}}
                    <div class="lg:col-span-2 space-y-5">

                        {{-- Loading state --}}
                        <div x-show="loading" x-transition
                             class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10 flex flex-col items-center gap-3 text-gray-400">
                            <svg class="w-8 h-8 animate-spin text-[#8B0000]/40" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                            </svg>
                            <p class="text-sm font-semibold">Fetching trainings for this period…</p>
                        </div>

                        {{-- Matched Trainings Table --}}
                        <div x-show="!loading && matchedTrainings.length > 0" x-transition
                             class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                                <div>
                                    <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Trainings in Period</h2>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        <span x-text="matchedTrainings.length"></span> training(s) found —
                                        total cost auto-summed below.
                                    </p>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-black bg-[#8B0000]/10 text-[#8B0000]"
                                      x-text="isGroupWide ? 'Group Wide' : selectedSubsidiaryName"></span>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="border-b border-gray-100 bg-gray-50">
                                            <th class="text-left px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Training</th>
                                            <th class="text-left px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Company</th>
                                            <th class="text-left px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Date</th>
                                            <th class="text-right px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Cost</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        <template x-for="t in matchedTrainings" :key="t.id">
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-5 py-3 font-semibold text-gray-900 text-xs" x-text="t.title"></td>
                                                <td class="px-5 py-3 text-gray-500 text-xs" x-text="t.company ?? '—'"></td>
                                                <td class="px-5 py-3 text-gray-500 text-xs" x-text="t.date ?? '—'"></td>
                                                <td class="px-5 py-3 text-right font-semibold text-gray-800 text-xs">
                                                    GHS <span x-text="fmt(t.cost)"></span>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                    <tfoot class="border-t-2 border-gray-200 bg-gray-50">
                                        <tr>
                                            <td colspan="3" class="px-5 py-3 text-xs font-black uppercase tracking-widest text-gray-500">
                                                Total Investment
                                            </td>
                                            <td class="px-5 py-3 text-right font-black text-[#8B0000] text-sm">
                                                GHS <span x-text="fmt(totalInvestment)"></span>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        {{-- Empty state (period set but no trainings found) --}}
                        <div x-show="!loading && subsidiaryId && periodStart && periodEnd && matchedTrainings.length === 0"
                             x-transition
                             class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 flex flex-col items-center gap-3 text-gray-400">
                            <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1">
                                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-sm font-semibold">No trainings found for this subsidiary and period.</p>
                        </div>

                        {{-- Prompt state (incomplete selection) --}}
                        <div x-show="!loading && (!subsidiaryId || !periodStart || !periodEnd)"
                             x-transition
                             class="bg-white rounded-2xl border border-dashed border-gray-200 p-12 flex flex-col items-center gap-3 text-gray-400">
                            <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1">
                                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm font-semibold text-center">Select a subsidiary and period<br>to auto-load trainings.</p>
                        </div>

                        {{-- ROI Calculation --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                            <div class="px-6 py-4 border-b border-gray-100">
                                <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">ROI Calculation</h2>
                                <p class="text-xs text-gray-400 mt-0.5">Investment is auto-summed from matched trainings. Enter the revenue generated in this period.</p>
                            </div>

                            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-5">

                                {{-- Total Investment (readonly) --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Total Investment</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-400">GHS</span>
                                        <input type="text" readonly :value="fmt(totalInvestment)"
                                               class="w-full pl-10 pr-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 cursor-not-allowed">
                                    </div>
                                    <p class="text-xs text-gray-400 mt-1">Auto-summed from trainings above.</p>
                                </div>

                                {{-- Total Revenue --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                        Total Revenue <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-400">GHS</span>
                                        <input type="number" x-model.number="totalRevenue"
                                               min="0" step="0.01" placeholder="0.00" required
                                               class="w-full pl-10 pr-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] @error('benefit_value') border-red-400 bg-red-50 @enderror">
                                    </div>
                                    <p class="text-xs text-gray-400 mt-1">Revenue generated in this period.</p>
                                    @error('benefit_value')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- ROI % --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">ROI %</label>
                                    <input type="text" readonly :value="roiLabel"
                                           :class="roiPercentage === null
                                               ? 'text-gray-400'
                                               : (roiPositive ? 'text-emerald-600' : 'text-red-600')"
                                           class="w-full px-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm font-black cursor-not-allowed">
                                    <p class="text-xs text-gray-400 mt-1">(Revenue − Investment) ÷ Investment × 100</p>
                                </div>

                            </div>

                            {{-- Live stat strip --}}
                            <div class="grid grid-cols-3 divide-x divide-gray-100 border-t border-gray-100">
                                <div class="p-5">
                                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Investment</p>
                                    <p class="text-lg font-black text-gray-900">GHS <span x-text="fmt(totalInvestment)">0.00</span></p>
                                </div>
                                <div class="p-5">
                                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Revenue</p>
                                    <p class="text-lg font-black text-emerald-600">GHS <span x-text="fmt(totalRevenue)">0.00</span></p>
                                </div>
                                <div class="p-5 transition-colors"
                                     :class="roiPercentage === null ? '' : (roiPositive ? 'bg-[#8B0000]/5' : 'bg-red-50')">
                                    <p class="text-xs font-semibold uppercase tracking-widest mb-1 transition-colors"
                                       :class="roiPercentage === null ? 'text-gray-400' : (roiPositive ? 'text-[#8B0000]/70' : 'text-red-400')">ROI</p>
                                    <p class="text-lg font-black transition-colors"
                                       :class="roiPercentage === null ? 'text-gray-400' : (roiPositive ? 'text-[#8B0000]' : 'text-red-600')"
                                       x-text="roiLabel">—</p>
                                </div>
                            </div>

                        </div>

                        {{-- Benefit Details --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">

                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Benefit Details</h2>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                                {{-- Benefit Type --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                        Benefit Type <span class="text-red-500">*</span>
                                    </label>
                                    <select name="benefit_type" required
                                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] @error('benefit_type') border-red-400 bg-red-50 @enderror">
                                        <option value="">— Select Type —</option>
                                        @foreach ($benefitTypes as $type)
                                            <option value="{{ $type }}" {{ old('benefit_type') == $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('benefit_type')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Quarter (read-only) --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Quarter (auto)</label>
                                    <input type="text" readonly :value="quarterLabel"
                                           class="w-full px-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-500 font-semibold cursor-not-allowed">
                                    <p class="text-xs text-gray-400 mt-1">Derived from period start.</p>
                                </div>

                            </div>

                            {{-- Benefit Description --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">Benefit Description</label>
                                <textarea name="benefit_description" rows="3"
                                          placeholder="Describe how the benefit was measured or what improvement was observed..."
                                          class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] resize-none">{{ old('benefit_description') }}</textarea>
                            </div>

                            {{-- Notes --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">Notes / Remarks</label>
                                <textarea name="notes" rows="2"
                                          placeholder="Optional internal notes..."
                                          class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] resize-none">{{ old('notes') }}</textarea>
                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.trainings.index', ['tab' => 'roi']) }}"
                               class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                                Cancel
                            </a>
                            <button type="submit"
                                    :disabled="matchedTrainings.length === 0 || !totalRevenue"
                                    :class="(matchedTrainings.length === 0 || !totalRevenue)
                                        ? 'opacity-50 cursor-not-allowed bg-[#8B0000]'
                                        : 'bg-[#8B0000] hover:bg-[#5C0000] active:scale-95'"
                                    class="inline-flex items-center gap-2 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M5 13l4 4L19 7"/>
                                </svg>
                                Save ROI Record
                            </button>
                        </div>

                    </div>
                </div>

            </form>
        </div>
    </main>

</body>

<script>
function roiForm() {

    {{-- Build the subsidiary → companies map from PHP --}}
    const subsidiaryCompanyMap = {
        @foreach($subsidiaries as $sub)
            '{{ $sub->id }}': [
                @foreach($sub->companies as $c)
                    { id: '{{ $c->id }}', name: '{{ addslashes($c->name) }}' },
                @endforeach
            ],
        @endforeach
    };

    {{-- All companies flat list (used for group-wide) --}}
    const allCompanies = [
        @foreach($companies as $c)
            { id: '{{ $c->id }}', name: '{{ addslashes($c->name) }}' },
        @endforeach
    ];

    const quarterLabels = {
        1: 'Q1 (Jan–Mar)',
        2: 'Q2 (Apr–Jun)',
        3: 'Q3 (Jul–Sep)',
        4: 'Q4 (Oct–Dec)',
    };

    return {
        // State
        subsidiaryId:          '{{ old('subsidiary_id', '') }}',
        selectedSubsidiaryName: '',
        isGroupWide:           false,
        selectedCompanies:     [],
        periodStart:           '{{ old('period_start', '') }}',
        periodEnd:             '{{ old('period_end', '') }}',
        totalInvestment:       0,
        totalRevenue:          {{ old('benefit_value', 0) }},
        matchedTrainings:      [],
        loading:               false,

        // ── Computed ────────────────────────────────────────────────────

        get roiPercentage() {
            const cost    = parseFloat(this.totalInvestment) || 0;
            const revenue = parseFloat(this.totalRevenue)    || 0;
            if (cost <= 0) return null;
            return (((revenue - cost) / cost) * 100).toFixed(2);
        },

        get roiLabel() {
            const r = this.roiPercentage;
            if (r === null) return '—';
            return (parseFloat(r) >= 0 ? '+' : '') + r + '%';
        },

        get roiPositive() {
            return this.roiPercentage !== null && parseFloat(this.roiPercentage) >= 0;
        },

        get quarter() {
            if (!this.periodStart) return '';
            const month = new Date(this.periodStart).getMonth() + 1; // 1-12
            return Math.ceil(month / 3);
        },

        get quarterLabel() {
            return this.quarter ? (quarterLabels[this.quarter] ?? '—') : '—';
        },

        get periodDays() {
            if (!this.periodStart || !this.periodEnd) return null;
            const start = new Date(this.periodStart);
            const end   = new Date(this.periodEnd);
            const diff  = Math.round((end - start) / (1000 * 60 * 60 * 24));
            return diff >= 0 ? diff : null;
        },

        // ── Handlers ────────────────────────────────────────────────────

        onSubsidiaryChange(event) {
            const option = event.target.options[event.target.selectedIndex];
            this.subsidiaryId           = event.target.value;
            this.selectedSubsidiaryName = option.text.trim();
            this.isGroupWide            = option.dataset.isGroup === 'true';

            // Populate companies
            if (this.isGroupWide) {
                this.selectedCompanies = allCompanies;
            } else {
                this.selectedCompanies = subsidiaryCompanyMap[this.subsidiaryId] ?? [];
            }

            this.fetchTrainings();
        },

        fetchTrainings() {
            if (!this.subsidiaryId || !this.periodStart || !this.periodEnd) return;

            this.loading = true;
            this.matchedTrainings = [];
            this.totalInvestment  = 0;

            const params = new URLSearchParams({
                subsidiary_id: this.isGroupWide ? 'all' : this.subsidiaryId,
                period_start:  this.periodStart,
                period_end:    this.periodEnd,
            });

            fetch(`{{ route('admin.training-roi.trainings-for-period') }}?${params}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                this.matchedTrainings = data.trainings;
                this.totalInvestment  = data.total_cost;
                this.loading          = false;
            })
            .catch(() => {
                this.loading = false;
            });
        },

        fmt(val) {
            return parseFloat(val || 0).toFixed(2);
        },
    };
}
</script>

</html>