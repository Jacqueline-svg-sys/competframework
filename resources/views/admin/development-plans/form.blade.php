@php $plan = $plan ?? null; @endphp

<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Employee --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Employee <span class="text-red-500">*</span></label>
            <select name="employee_id"
                    class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('employee_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                <option value="">— Select Employee —</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" {{ old('employee_id', $plan?->employee_id) == $employee->id ? 'selected' : '' }}>
                        {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
            @error('employee_id')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        {{-- Target Critical Role --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Target Role</label>
            <select name="critical_role_id"
                    class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('critical_role_id') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                <option value="">— None —</option>
                @foreach($roles as $r)
                    <option value="{{ $r->id }}" {{ old('critical_role_id', $plan?->critical_role_id) == $r->id ? 'selected' : '' }}>
                        {{ $r->job_title }}
                    </option>
                @endforeach
            </select>
            @error('critical_role_id')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Focus Area --}}
    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Focus Area <span class="text-red-500">*</span></label>
        <input type="text" name="focus_area" value="{{ old('focus_area', $plan?->focus_area) }}"
               placeholder="e.g. Strategic Leadership"
               class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('focus_area') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
        @error('focus_area')
            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
        @enderror
    </div>

    {{-- Development Actions --}}
    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Development Actions <span class="text-red-500">*</span></label>
        <textarea name="development_actions" rows="4"
                  placeholder="Courses, mentoring, stretch assignments..."
                  class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('development_actions') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('development_actions', $plan?->development_actions) }}</textarea>
        @error('development_actions')
            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- Target Date --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Target Date</label>
            <input type="date" name="target_date" value="{{ old('target_date', $plan?->target_date?->format('Y-m-d')) }}"
                   class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('target_date') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
            @error('target_date')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Status <span class="text-red-500">*</span></label>
            <select name="status"
                    class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('status') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 appearance-none">
                @foreach(['Not Started', 'In Progress', 'Completed', 'On Hold'] as $status)
                    <option value="{{ $status }}" {{ old('status', $plan?->status ?? 'Not Started') == $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Progress Notes --}}
    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Progress Notes</label>
        <textarea name="progress_notes" rows="3"
                  class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('progress_notes') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('progress_notes', $plan?->progress_notes) }}</textarea>
        @error('progress_notes')
            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
        @enderror
    </div>

</div>
