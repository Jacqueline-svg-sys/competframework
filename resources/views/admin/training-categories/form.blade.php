@php $category = $trainingCategory ?? null; @endphp

<div class="space-y-6">

    {{-- Name --}}
    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Category Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $category?->name) }}"
               placeholder="e.g. Leadership Development"
               class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
        @error('name')
            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
        @enderror
    </div>

    {{-- Description --}}
    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Description</label>
        <textarea name="description" rows="4"
                  placeholder="Brief description of this training category..."
                  class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('description') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('description', $category?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
        @enderror
    </div>

    {{-- Active Toggle --}}
    <div class="flex items-center gap-4">
        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Status</label>
        <label class="relative inline-flex items-center cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                   {{ old('is_active', $category?->is_active ?? true) ? 'checked' : '' }}>
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:bg-[#8B0000] transition-all"></div>
            <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:translate-x-5 shadow"></div>
        </label>
        <span class="text-sm text-gray-500 font-medium">Active</span>
    </div>

</div>