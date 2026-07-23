@php
    // $dimension is null on create, populated on edit
    $dimension = $dimension ?? null;
    $isEdit = $dimension !== null;
    $existingLevels = $isEdit ? $dimension->levels->keyBy('score') : collect();
@endphp

<div class="space-y-6">

    <div class="rounded-2xl border border-[#8B0000]/10 bg-[#8B0000]/5 px-5 py-4 text-sm text-gray-700">
        Total weight allocated to the other dimensions: <strong class="text-gray-900">{{ $totalOtherWeight }}%</strong>.
        You have <strong id="remaining-weight" class="text-[#8B0000]">{{ max(100 - $totalOtherWeight, 0) }}%</strong> left to assign here.
        All dimension weights must add up to <strong class="text-gray-900">100%</strong> in total.
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Dimension Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $dimension?->name) }}" required
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
            @error('name')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="code" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Code <span class="text-red-500">*</span></label>
            <input type="text" name="code" id="code" value="{{ old('code', $dimension?->code) }}" required
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('code') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
            @error('code')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="weight" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Weight (%) <span class="text-red-500">*</span></label>
            <input type="number" name="weight" id="weight" min="1" max="100"
                   data-other-weight="{{ $totalOtherWeight }}"
                   value="{{ old('weight', $dimension?->weight) }}" required
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('weight') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
            @error('weight')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="rating_scale_max" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Number of Levels <span class="text-red-500">*</span></label>
            <input type="number" name="rating_scale_max" id="rating_scale_max" min="1" max="255"
                   value="{{ old('rating_scale_max', $dimension?->rating_scale_max) }}" required
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('rating_scale_max') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
            @error('rating_scale_max')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="definition" class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Dimension Definition</label>
            <textarea name="definition" id="definition" rows="3"
                      placeholder="What does this dimension measure?"
                      class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('definition') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('definition', $dimension?->definition) }}</textarea>
            @error('definition')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_scarcity_dimension" value="1"
                       {{ old('is_scarcity_dimension', $dimension?->is_scarcity_dimension) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-gray-300 text-[#8B0000] focus:ring-[#8B0000]/40">
                <span class="text-xs font-semibold text-gray-700">Use this dimension to power the "Talent Scarcity" indicator on Critical Roles</span>
            </label>
            <p class="mt-1 text-[10px] text-gray-400 pl-7">Only one dimension can be flagged; selecting this will unflag any other dimension.</p>
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between mb-3">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Levels</label>
            <p class="text-xs text-gray-400">Rows are generated automatically from "Number of levels" above.</p>
        </div>

        <div id="levels-wrapper" class="space-y-3"></div>
        @error('levels')
            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
        @enderror
    </div>

</div>

<script>
(function () {
    const scaleInput = document.getElementById('rating_scale_max');
    const wrapper = document.getElementById('levels-wrapper');
    const weightInput = document.getElementById('weight');
    const remainingEl = document.getElementById('remaining-weight');

    // Existing level data, keyed by score, for edit + old() repopulation.
    const existingLevels = {!! json_encode(
        old('levels', $existingLevels->map(fn ($l) => ['score' => $l->score, 'name' => $l->name, 'definition' => $l->definition])->values())
    ) !!};

    function levelDataFor(score) {
        if (Array.isArray(existingLevels)) {
            return existingLevels.find(l => parseInt(l.score, 10) === score) || {};
        }
        return {};
    }

    function renderLevels() {
        const count = parseInt(scaleInput.value, 10) || 0;
        wrapper.innerHTML = '';

        for (let score = count; score >= 1; score--) {
            const data = levelDataFor(score);
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 md:grid-cols-12 gap-3 items-start rounded-xl border border-gray-200 bg-white/70 p-4';
            row.innerHTML = `
                <div class="md:col-span-1 flex items-center justify-center">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#8B0000]/10 text-[#8B0000] font-bold text-sm"
                          title="${(data.definition || '').replace(/"/g, '&quot;')}">
                        ${score}
                    </span>
                </div>
                <div class="md:col-span-4">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Level name</label>
                    <input type="text" name="levels[${score}][name]" value="${data.name ? data.name.replace(/"/g, '&quot;') : ''}"
                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700" required>
                </div>
                <div class="md:col-span-7">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">
                        Level definition <span class="text-gray-300 normal-case font-medium">(shown as a tooltip when this score is selected)</span>
                    </label>
                    <textarea name="levels[${score}][definition]" rows="2"
                              title="Shown on hover wherever this score can be chosen"
                              class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">${data.definition ? data.definition : ''}</textarea>
                </div>
                <input type="hidden" name="levels[${score}][score]" value="${score}">
            `;
            wrapper.appendChild(row);
        }
    }

    function updateRemaining() {
        if (!remainingEl) return;
        const other = parseInt(weightInput.dataset.otherWeight, 10) || 0;
        const mine = parseInt(weightInput.value, 10) || 0;
        remainingEl.textContent = Math.max(100 - other - mine, 0) + '%';
    }

    scaleInput.addEventListener('input', renderLevels);
    weightInput.addEventListener('input', updateRemaining);

    renderLevels();
    updateRemaining();
})();
</script>
