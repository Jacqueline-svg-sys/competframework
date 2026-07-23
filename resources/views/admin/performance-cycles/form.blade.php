@php
    // $cycle is null on create, populated on edit
    $cycle = $cycle ?? null;
    $weights = [
        'core_values_weight' => old('core_values_weight', $cycle->core_values_weight ?? \App\Models\PerformanceCycle::DEFAULT_WEIGHTS['core_values']),
        'individual_targets_weight' => old('individual_targets_weight', $cycle->individual_targets_weight ?? \App\Models\PerformanceCycle::DEFAULT_WEIGHTS['individual_targets']),
        'ld_weight' => old('ld_weight', $cycle->ld_weight ?? \App\Models\PerformanceCycle::DEFAULT_WEIGHTS['ld']),
    ];
@endphp

<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Cycle Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $cycle?->name) }}" required
                   placeholder="e.g. FY2027 Annual Performance Cycle"
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
            @error('name')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="start_date" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Opens On <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" id="start_date" value="{{ old('start_date', optional($cycle?->start_date)->format('Y-m-d')) }}" required
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('start_date') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
            @error('start_date')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="end_date" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Closes On <span class="text-red-500">*</span></label>
            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', optional($cycle?->end_date)->format('Y-m-d')) }}" required
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('end_date') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
            @error('end_date')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="description" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Description</label>
            <textarea name="description" id="description" rows="3"
                      placeholder="Optional notes about the scope or purpose of this cycle"
                      class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('description') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('description', $cycle?->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between mb-3">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Section Weighting</label>
            <span id="weight-total" class="text-sm font-black text-emerald-600">100%</span>
        </div>

        <div class="rounded-2xl border border-[#8B0000]/10 bg-[#8B0000]/5 px-5 py-3 mb-4 text-xs text-gray-600">
            Core Values, Individual Performance Targets, and Learning &amp; Development must sum to exactly 100%.
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label for="core_values_weight" class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">LMI Core Values (%)</label>
                <input type="number" name="core_values_weight" id="core_values_weight" min="0" max="100"
                       value="{{ $weights['core_values_weight'] }}" required data-weight-input
                       class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('core_values_weight') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                @error('core_values_weight')
                    <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="individual_targets_weight" class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Individual Targets (%)</label>
                <input type="number" name="individual_targets_weight" id="individual_targets_weight" min="0" max="100"
                       value="{{ $weights['individual_targets_weight'] }}" required data-weight-input
                       class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('individual_targets_weight') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                @error('individual_targets_weight')
                    <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="ld_weight" class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Learning &amp; Development (%)</label>
                <input type="number" name="ld_weight" id="ld_weight" min="0" max="100"
                       value="{{ $weights['ld_weight'] }}" required data-weight-input
                       class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('ld_weight') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                @error('ld_weight')
                    <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Individual Target Count</label>
        <div class="rounded-2xl border border-[#8B0000]/10 bg-[#8B0000]/5 px-5 py-3 mb-4 text-xs text-gray-600">
            Employees cannot submit their plan unless the number of Individual Performance Targets falls within this range. Leave blank for no limit.
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="min_targets" class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Minimum Targets</label>
                <input type="number" name="min_targets" id="min_targets" min="0"
                       value="{{ old('min_targets', $cycle?->min_targets) }}"
                       class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('min_targets') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                @error('min_targets')
                    <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="max_targets" class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Maximum Targets</label>
                <input type="number" name="max_targets" id="max_targets" min="0"
                       value="{{ old('max_targets', $cycle?->max_targets) }}"
                       class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('max_targets') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                @error('max_targets')
                    <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const inputs = document.querySelectorAll('[data-weight-input]');
    const totalEl = document.getElementById('weight-total');

    function updateTotal() {
        let total = 0;
        inputs.forEach(input => { total += parseInt(input.value, 10) || 0; });
        totalEl.textContent = total + '%';
        totalEl.className = total === 100 ? 'text-sm font-black text-emerald-600' : 'text-sm font-black text-[#8B0000]';
    }

    inputs.forEach(input => input.addEventListener('input', updateTotal));
    updateTotal();
})();
</script>
