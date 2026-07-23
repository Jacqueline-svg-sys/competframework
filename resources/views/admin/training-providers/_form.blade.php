<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    {{-- Name & Type --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                Provider Name <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name', $provider->name) }}"
                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('name') border-red-400 @enderror"
                   placeholder="e.g. LMI Internal Training">
            @error('name')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                Type <span class="text-red-500">*</span>
            </label>
            <select name="type"
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('type') border-red-400 @enderror">
                <option value="">Select type...</option>
                @foreach($types as $label => $value)
                    <option value="{{ $value }}" {{ old('type', $provider->type) === $value ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('type')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Area of Expertise & Country --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Area of Expertise</label>
            <input type="text" name="area_of_expertise" value="{{ old('area_of_expertise', $provider->area_of_expertise) }}"
                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('area_of_expertise') border-red-400 @enderror"
                   placeholder="e.g. Leadership, Safety, Technical Skills">
            @error('area_of_expertise')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Country</label>
            <input type="text" name="country" value="{{ old('country', $provider->country) }}"
                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('country') border-red-400 @enderror"
                   placeholder="e.g. Ghana">
            @error('country')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Contact Person & Phone --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Contact Person</label>
            <input type="text" name="contact_person" value="{{ old('contact_person', $provider->contact_person) }}"
                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('contact_person') border-red-400 @enderror"
                   placeholder="e.g. John Smith">
            @error('contact_person')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $provider->phone) }}"
                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('phone') border-red-400 @enderror"
                   placeholder="e.g. +233 11 000 0000">
            @error('phone')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Email & Website --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $provider->email) }}"
                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('email') border-red-400 @enderror"
                   placeholder="e.g. contact@provider.com">
            @error('email')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Website</label>
            <input type="url" name="website" value="{{ old('website', $provider->website) }}"
                   class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('website') border-red-400 @enderror"
                   placeholder="e.g. https://provider.com">
            @error('website')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Status --}}
    <div class="flex items-center gap-3">
        <label class="relative inline-flex items-center cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1"
                   class="sr-only peer"
                   {{ old('is_active', $provider->is_active ?? true) ? 'checked' : '' }}>
            <div class="w-10 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#8B0000]/30 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#8B0000]"></div>
        </label>
        <span class="text-sm font-semibold text-gray-700">Active Provider</span>
        <span class="text-xs text-gray-400">(Inactive providers won't appear in training forms)</span>
    </div>

    {{-- Actions --}}
    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('admin.training-providers.index') }}"
           class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
            Cancel
        </a>
        <button type="submit"
                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M5 13l4 4L19 7"/>
            </svg>
            {{ $method === 'POST' ? 'Create Provider' : 'Save Changes' }}
        </button>
    </div>
</form>