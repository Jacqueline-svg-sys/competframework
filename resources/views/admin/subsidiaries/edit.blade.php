<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 max-w-4xl mx-auto w-full space-y-8">
            {{-- Header Section --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit Subsidiary</h1>
                    <p class="text-gray-500 mt-1">Modifying: <span class="text-[#8B0000] font-bold">{{ $subsidiary->name }}</span></p>
                </div>
                <a href="{{ route('admin.subsidiaries.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#8B0000] transition-colors bg-white px-4 py-2 rounded-xl border border-gray-100 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to List
                </a>
            </section>

            {{-- Messages --}}
            @if ($errors->any() || session('success'))
                <div class="space-y-4">
                    @if ($errors->any())
                        <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                            <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="font-bold">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3">
                            <div class="w-6 h-6 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            </div>
                            <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <form action="{{ route('admin.subsidiaries.update', $subsidiary) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Identity Card --}}
                    <div class="md:col-span-2 glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-[#8B0000]/10 rounded-xl flex items-center justify-center text-[#8B0000]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900">Subsidiary Profile</h4>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Subsidiary Name *</label>
                            <input type="text" name="name" value="{{ old('name', $subsidiary->name) }}" required
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Entity Code</label>
                            <input type="text" name="code" value="{{ old('code', $subsidiary->code) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                    </div>

                    {{-- Tree Placement Card --}}
                    <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 flex flex-col justify-between">
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 mb-2">
                                <h4 class="text-lg font-bold text-gray-900">Hierarchy</h4>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Parent Entity</label>
                                <div class="relative">
                                    <select name="parent_id"
                                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-xs font-semibold focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none cursor-pointer">
                                        <option value="">— Independent Root —</option>
                                        @foreach($possibleParents as $parent)
                                        <option value="{{ $parent->id }}" {{ old('parent_id', $subsidiary->parent_id) == $parent->id ? 'selected' : '' }}>
                                            {{ $parent->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-100">
                                <label class="relative flex items-start cursor-pointer group">
                                    <input type="checkbox" name="is_main" value="1" {{ old('is_main', $subsidiary->is_main) ? 'checked' : '' }} class="peer hidden">
                                    <div class="w-5 h-5 border-2 border-gray-300 rounded-md mt-0.5 peer-checked:bg-[#8B0000] peer-checked:border-[#8B0000] transition-all flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white scale-0 peer-checked:scale-100 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="4"><path d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <div class="ml-3">
                                        <span class="block text-xs font-bold text-gray-700 uppercase tracking-tight">Main Head Office</span>
                                    </div>
                                </label>
                                <p class="text-[10px] text-gray-400 font-medium leading-tight mt-2">Setting this will override any existing main head office globally.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-8 py-4">

                </div>

                {{-- Action Bar --}}
                <div class="flex items-center justify-between pt-4">
                    <a href="{{ route('admin.subsidiaries.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-800 transition-all">
                        Cancel Changes
                    </a>
                    <button type="submit"
                            class="bg-[#8B0000] text-white font-bold px-12 py-4 rounded-3xl shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] active:scale-95 transition-all">
                        Update Entity
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
