<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">
            {{-- Header --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Add New Competency</h1>
                    <p class="text-gray-500 mt-1">Define core and leadership requirements for the framework.</p>
                </div>
                <a href="{{ route('admin.competencies.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-[#8B0000] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to List
                </a>
            </section>

            {{-- Error Summary --}}
            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <h4 class="text-sm font-bold text-red-800 uppercase tracking-tight">Validation Errors</h4>
                    </div>
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.competencies.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">

                    {{-- Left Column: Basic Info --}}
                    <div class="xl:col-span-5 space-y-6">
                        <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 space-y-6">
                            <h4 class="text-lg font-bold text-gray-900 mb-2">Basic Information</h4>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Competency Type</label>
                                <select name="competency_type" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none" required>
                                    <option value="">-- Select Type --</option>
                                    @foreach(['Core Competency', 'Functional Competency', 'Leadership Competency'] as $type)
                                        <option value="{{ $type }}" {{ old('competency_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Broad Competency / Function</label>
                                <input type="text" name="broad_competency" value="{{ old('broad_competency') }}"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none"
                                       placeholder="e.g. Adaptive Learning" required>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Sub-Competency</label>
                                <input type="text" name="sub_competency" value="{{ old('sub_competency') }}"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none"
                                       placeholder="e.g. Learning Agility" required>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Order Index</label>
                                <input type="number" name="order" value="{{ old('order', 0) }}"
                                       class="w-32 bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none" required>
                            </div>
                        </div>

                        <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Overall Definition</label>
                            <textarea name="definition" rows="5" class="w-full bg-gray-50 border border-gray-200 rounded-3xl px-4 py-4 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none"
                                      placeholder="Provide a comprehensive description of this competency..." required>{{ old('definition') }}</textarea>
                        </div>
                    </div>

                    {{-- Right Column: Level Descriptors --}}
                    <div class="xl:col-span-7 space-y-6">
                        <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50">
                            <h4 class="text-lg font-bold text-gray-900 mb-6">Level Descriptors (LMI)</h4>

                            <div class="space-y-6">
                                @php
                                    $levels = [
                                        ['name' => 'awareness_lmi_1_4', 'label' => 'Awareness', 'hint' => 'LMI 1–4'],
                                        ['name' => 'knowledge_lmi_5_6', 'label' => 'Knowledge', 'hint' => 'LMI 5–6'],
                                        ['name' => 'skill_lmi_7_9', 'label' => 'Skill', 'hint' => 'LMI 7–9'],
                                        ['name' => 'advanced_lmi_10_11', 'label' => 'Advanced', 'hint' => 'LMI 10–11'],
                                        ['name' => 'expert_lmi_12_15', 'label' => 'Expert', 'hint' => 'LMI 12–15'],
                                    ];
                                @endphp

                                @foreach($levels as $level)
                                <div class="relative group">
                                    <div class="flex items-center justify-between mb-2 px-1">
                                        <label class="text-xs font-bold text-gray-700 uppercase tracking-wider">{{ $level['label'] }}</label>
                                        <span class="text-[10px] font-bold text-[#8B0000] bg-[#8B0000]/5 px-2 py-0.5 rounded-md">{{ $level['hint'] }}</span>
                                    </div>
                                    <textarea name="{{ $level['name'] }}" rows="3"
                                              class="w-full bg-white/50 border border-gray-100 rounded-2xl px-4 py-3 text-sm focus:bg-white focus:ring-4 focus:ring-[#8B0000]/5 focus:border-[#8B0000]/30 transition-all outline-none"
                                              placeholder="What does {{ strtolower($level['label']) }} look like?">{{ old($level['name']) }}</textarea>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Form Actions --}}
                        <div class="flex items-center gap-4 pt-4">
                            <button type="submit"
                                    class="flex-1 bg-[#8B0000] text-white font-bold py-4 rounded-3xl shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] active:scale-[0.98] transition-all">
                                Save Competency Framework
                            </button>
                            <a href="{{ route('admin.competencies.index') }}"
                               class="px-8 py-4 bg-white border border-gray-200 text-gray-500 font-bold rounded-3xl hover:bg-gray-50 transition-all">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
