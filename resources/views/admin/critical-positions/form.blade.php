@php $position = $position ?? null; @endphp

<div class="space-y-6">

    {{-- Position Title --}}
    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Job Title <span class="text-red-500">*</span></label>
        <input type="text" name="position_title" value="{{ old('position_title', $position?->position_title) }}"
               placeholder="e.g. Head of Operations"
               class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('position_title') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
        @error('position_title')
            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Department --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Department</label>
            <select name="department_id"
                    class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('department_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                <option value="">— Select Department —</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ old('department_id', $position?->department_id) == $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
            @error('department_id')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        {{-- Incumbent --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Current Incumbent</label>
            <select name="incumbent_id"
                    class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('incumbent_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                <option value="">— Vacant —</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" {{ old('incumbent_id', $position?->incumbent_id) == $employee->id ? 'selected' : '' }}>
                        {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
            @error('incumbent_id')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        {{-- Job Grade --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Job Grade</label>
            <input type="text" name="job_grade" value="{{ old('job_grade', $position?->job_grade) }}"
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('job_grade') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
            @error('job_grade')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        {{-- Criticality Score --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Criticality Score <span class="text-red-500">*</span></label>
            <input type="number" step="0.01" min="0" name="criticality_score" value="{{ old('criticality_score', $position?->criticality_score ?? 0) }}"
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('criticality_score') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
            @error('criticality_score')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        {{-- Risk Level --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Risk Level <span class="text-red-500">*</span></label>
            <select name="risk_level"
                    class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('risk_level') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                @foreach(['Low', 'Medium', 'High', 'Critical'] as $level)
                    <option value="{{ $level }}" {{ old('risk_level', $position?->risk_level ?? 'Medium') == $level ? 'selected' : '' }}>{{ $level }}</option>
                @endforeach
            </select>
            @error('risk_level')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Notes --}}
    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Notes</label>
        <textarea name="notes" rows="4"
                  placeholder="Context on why this position is critical..."
                  class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('notes') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('notes', $position?->notes) }}</textarea>
        @error('notes')
            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
        @enderror
    </div>

    {{-- Active Toggle --}}
    <div class="flex items-center gap-4">
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Status</label>
        <label class="relative inline-flex items-center cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                   {{ old('is_active', $position?->is_active ?? true) ? 'checked' : '' }}>
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:bg-[#8B0000] transition-all"></div>
            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:translate-x-5 shadow"></div>
        </label>
        <span class="text-sm text-gray-500 font-medium">Active</span>
    </div>

</div>
