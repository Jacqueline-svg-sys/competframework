<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            {{-- Page Header --}}
            <section class="flex items-center gap-4">
                <a href="{{ route('admin.trainings.show', $training) }}"
                   class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit Training</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">
                        Update <span class="font-semibold">{{ $training->training_title }}</span>
                    </p>
                </div>
            </section>

            <div class="max-w-4xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <form action="{{ route('admin.trainings.update', $training) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Training Title --}}
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                            Training Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="training_title" value="{{ old('training_title', $training->training_title) }}"
                               class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('training_title') border-red-400 @enderror"
                               placeholder="e.g. Leadership Development Program">
                        @error('training_title')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                    {{-- Category & Provider --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Category</label>
                            <select name="training_category_id"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                                <option value="">Select category...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('training_category_id', $training->training_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Provider</label>
                            <select name="training_provider_id"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                                <option value="">Select provider...</option>
                                @foreach($providers as $prov)
                                    <option value="{{ $prov->id }}" {{ old('training_provider_id', $training->training_provider_id) == $prov->id ? 'selected' : '' }}>{{ $prov->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Type & Mode --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Type <span class="text-red-500">*</span></label>
                            <select name="type"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('type') border-red-400 @enderror">
                                <option value="">Select type...</option>
                               @foreach(['On-the-Job','Classroom Training','Mentorship','Coaching','Shadowing','Onboarding'] as $t)
                                    <option value="{{ $t }}" {{ old('type', $training->type) == $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                            @error('type')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Mode of Training <span class="text-red-500">*</span></label>
                            <select name="mode_of_training"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('mode_of_training') border-red-400 @enderror">
                                <option value="">Select mode...</option>
                                @foreach(['In-Person','Virtual (Teams)','E-Learning (Udemy)','Hybrid','Other'] as $m)
                                    <option value="{{ $m }}" {{ old('mode_of_training', $training->mode_of_training) == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                            @error('mode_of_training')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Training Place --}}
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Training Place</label>
                        <input type="text" name="training_place" value="{{ old('training_place', $training->training_place) }}"
                               class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('training_place') border-red-400 @enderror"
                               placeholder="e.g. Head Office Conference Room, Accra">
                        @error('training_place')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                    {{-- Sponsorship, Status & Bonding Period --}}
                    <div x-data="{ sponsorship: '{{ old('sponsorship', $training->sponsorship) }}' }" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Training Classification <span class="text-red-500">*</span></label>
                            <select name="sponsorship" x-model="sponsorship"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('sponsorship') border-red-400 @enderror">
                                <option value="">Select...</option>
                                <option value="Sponsored"     {{ old('sponsorship', $training->sponsorship) == 'Sponsored'     ? 'selected' : '' }}>Sponsored</option>
                                <option value="Non-Sponsored" {{ old('sponsorship', $training->sponsorship) == 'Non-Sponsored' ? 'selected' : '' }}>Regular</option>
                            </select>
                            @error('sponsorship')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Status <span class="text-red-500">*</span></label>
                            <select name="status"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('status') border-red-400 @enderror">
                                @foreach(['Upcoming','Ongoing','Completed'] as $s)
                                    <option value="{{ $s }}" {{ old('status', $training->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('status')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>

                        {{-- Bonding / Probation Period — shown only when Sponsored is selected --}}
                        <div x-show="sponsorship === 'Sponsored'" x-cloak x-transition class="md:col-span-2">
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                                Bonding Period <span class="text-red-500">*</span>
                            </label>
                            <select name="bond_period"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('bond_period') border-red-400 @enderror">
                                <option value="">Select bonding period...</option>
                                @foreach(\App\Models\Training\Training::BOND_PERIODS as $value => $label)
                                    <option value="{{ $value }}" {{ old('bond_period', $training->bond_period) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('bond_period')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                            <p class="mt-1.5 text-xs text-gray-400">The employee is bonded to the company for this period after a sponsored training.</p>
                        </div>
                    </div>

                    {{-- Dates --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Start Date</label>
                            <input type="date" name="training_date" value="{{ old('training_date', $training->training_date?->format('Y-m-d')) }}"
                                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">End Date</label>
                            <input type="date" name="end_date" value="{{ old('end_date', $training->end_date?->format('Y-m-d')) }}"
                                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Month</label>
                            <select name="month"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                                <option value="">Select month...</option>
                                @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $mo)
                                    <option value="{{ $mo }}" {{ old('month', $training->month) == $mo ? 'selected' : '' }}>{{ $mo }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Fiscal Year, Duration, Hours --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Fiscal Year</label>
                            <input type="text" name="fiscal_year" value="{{ old('fiscal_year', $training->fiscal_year) }}"
                                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                   placeholder="e.g. 2024/2025">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Duration</label>
                            <input type="text" name="duration" value="{{ old('duration', $training->duration) }}"
                                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                   placeholder="e.g. 2 Days">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Hours</label>
                            <input type="number" step="0.5" name="hours" value="{{ old('hours', $training->hours) }}"
                                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                   placeholder="e.g. 16">
                        </div>
                    </div>

                    {{-- ── Everything below shares ONE Alpine scope ─────────────────────── --}}
                    <script>
                    function costForm() {
                        return {
                            participants:    {{ old('no_of_participants', $training->no_of_participants ?? 0) }},
                            facilitatorCost: {{ old('facilitator_cost', $training->facilitator_cost ?? 0) }},
                            otherDirect:     {{ old('other_direct_cost', $training->other_direct_cost ?? 0) }},
                            venueCost:       {{ old('venue_cost', $training->venue_cost ?? 0) }},
                            travelCost:      {{ old('travel_cost', $training->travel_cost ?? 0) }},
                            foodWaterCost:   {{ old('food_water_cost', $training->food_water_cost ?? 0) }},
                            otherIndirect:   {{ old('other_indirect_cost', $training->other_indirect_cost ?? 0) }},
                            get totalDirect() {
                                return Number(this.facilitatorCost || 0) + Number(this.otherDirect || 0);
                            },
                            get totalIndirect() {
                                return Number(this.venueCost || 0) + Number(this.travelCost || 0)
                                     + Number(this.foodWaterCost || 0) + Number(this.otherIndirect || 0);
                            },
                            get totalCost() {
                                return Number(this.totalDirect) + Number(this.totalIndirect);
                            },
                            get costPerHead() {
                                var p = parseFloat(this.participants);
                                return p > 0 ? (this.totalCost / p).toFixed(2) : '0.00';
                            }
                        }
                    }
                    </script>

                    <div x-data="costForm()" class="space-y-6">

                        {{-- Budget Code --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Budget Code</label>
                            <input type="text" name="budget_code" value="{{ old('budget_code', $training->budget_code) }}"
                                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                   placeholder="e.g. HR-2024-001">
                        </div>

                        {{-- Direct Costs --}}
                        <div class="border border-gray-100 rounded-2xl p-6 space-y-4">
                            <p class="text-xs font-black uppercase tracking-widest text-gray-400">Direct Costs (GHS)</p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Facilitator Cost</label>
                                    <input type="number" step="0.01" name="facilitator_cost"
                                           x-model.number="facilitatorCost"
                                           class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                           placeholder="0.00">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Other Direct Cost</label>
                                    <input type="number" step="0.01" name="other_direct_cost"
                                           x-model.number="otherDirect"
                                           class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                           placeholder="0.00">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Total Direct Cost</label>
                                    <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-900">
                                        GHS <span x-text="totalDirect.toFixed(2)"></span>
                                    </div>
                                    <input type="hidden" name="total_direct_cost" :value="totalDirect">
                                </div>
                            </div>
                        </div>

                        {{-- Indirect Costs --}}
                        <div class="border border-gray-100 rounded-2xl p-6 space-y-4">
                            <p class="text-xs font-black uppercase tracking-widest text-gray-400">Indirect Costs (GHS)</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Venue Cost</label>
                                    <input type="number" step="0.01" name="venue_cost"
                                           x-model.number="venueCost"
                                           class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                           placeholder="0.00">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Travel Cost</label>
                                    <input type="number" step="0.01" name="travel_cost"
                                           x-model.number="travelCost"
                                           class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                           placeholder="0.00">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Food & Water Cost</label>
                                    <input type="number" step="0.01" name="food_water_cost"
                                           x-model.number="foodWaterCost"
                                           class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                           placeholder="0.00">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Other Indirect Cost</label>
                                    <input type="number" step="0.01" name="other_indirect_cost"
                                           x-model.number="otherIndirect"
                                           class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                           placeholder="0.00">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 mb-1.5">Total Indirect Cost</label>
                                <div class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-900 inline-block min-w-[200px]">
                                    GHS <span x-text="totalIndirect.toFixed(2)"></span>
                                </div>
                                <input type="hidden" name="total_indirect_cost" :value="totalIndirect">
                            </div>
                        </div>

                        {{-- Participants --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">No. of Participants</label>
                            <input type="number" min="0" name="no_of_participants"
                                   x-model="participants"
                                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all"
                                   placeholder="e.g. 20">
                        </div>

                        {{-- Cost Summary --}}
                        <div class="bg-[#8B0000]/5 border border-[#8B0000]/20 rounded-2xl p-6">
                            <p class="text-xs font-black uppercase tracking-widest text-[#8B0000] mb-4">Cost Summary</p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-white rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-1">Total Cost</p>
                                    <p class="text-2xl font-black text-gray-900">GHS <span x-text="totalCost.toFixed(2)"></span></p>
                                    <input type="hidden" name="total_cost" :value="totalCost">
                                </div>

                                <div class="bg-white rounded-xl p-4 border border-gray-100 border-l-4 border-l-[#8B0000]">
                                    <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-1">Cost Per Head</p>
                                    <p class="text-2xl font-black text-[#8B0000]">GHS <span x-text="costPerHead"></span></p>
                                    <input type="hidden" name="cost_per_head" :value="costPerHead">
                                </div>
                            </div>
                        </div>

                    </div>
                    {{-- ── End Alpine scope ── --}}

                    {{-- Purpose / Objectives --}}
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Purpose / Objectives</label>
                        <textarea name="purpose_objectives" rows="3"
                                  class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all resize-none"
                                  placeholder="Describe the goals of this training...">{{ old('purpose_objectives', $training->purpose_objectives) }}</textarea>
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Notes</label>
                        <textarea name="notes" rows="3"
                                  class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all resize-none"
                                  placeholder="Any additional remarks...">{{ old('notes', $training->notes) }}</textarea>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('admin.trainings.show', $training) }}"
                           class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                            Cancel
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7"/>
                            </svg>
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>

</body>
</html>