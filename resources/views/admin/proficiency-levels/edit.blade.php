<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            {{-- Page Header --}}
            <section class="flex items-center gap-4">
                <a href="{{ route('admin.proficiency-levels.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Edit Proficiency Level</h1>
                    <p class="text-gray-500 mt-1">Update the details for Score {{ $proficiencyLevel->score }}.</p>
                </div>
            </section>

            {{-- Form --}}
            <div class="glass-panel rounded-[2rem] p-8 shadow-xl border border-white/50 max-w-2xl">
                <form action="{{ route('admin.proficiency-levels.update', $proficiencyLevel) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Score --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Score</label>
                        <input type="text" name="score" value="{{ old('score', $proficiencyLevel->score) }}"
                               placeholder="e.g. N/A, 1, 2, 3, 4, 5"
                               class="w-full px-4 py-3 rounded-xl border @error('score') border-red-400 bg-red-50 @else border-gray-200 bg-white @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all">
                        @error('score')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Proficiency Level --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Proficiency Level</label>
                        <input type="text" name="proficiency_level" value="{{ old('proficiency_level', $proficiencyLevel->proficiency_level) }}"
                               placeholder="e.g. Awareness (Basic Knowledge)"
                               class="w-full px-4 py-3 rounded-xl border @error('proficiency_level') border-red-400 bg-red-50 @else border-gray-200 bg-white @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all">
                        @error('proficiency_level')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Description</label>
                        <textarea name="description" rows="5"
                                  placeholder="Describe what this proficiency level means..."
                                  class="w-full px-4 py-3 rounded-xl border @error('description') border-red-400 bg-red-50 @else border-gray-200 bg-white @enderror text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all resize-none">{{ old('description', $proficiencyLevel->description) }}</textarea>
                        @error('description')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Update Level
                        </button>
                        <a href="{{ route('admin.proficiency-levels.index') }}"
                           class="text-sm text-gray-500 hover:text-gray-700 font-medium px-4 py-2.5 rounded-xl hover:bg-gray-100 transition-all">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </main>
</body>
</html>