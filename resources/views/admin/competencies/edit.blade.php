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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Edit Competency</h1>
                    <p class="text-gray-500 mt-1">Modifying: <span class="text-[#8B0000] font-semibold">{{ $competency->sub_competency }}</span></p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.competencies.index') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-gray-800 transition-colors bg-white px-4 py-2 rounded-xl border border-gray-100 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back
                    </a>
                </div>
            </section>

            {{-- Flash & Error Summary --}}
            @if(session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl shadow-lg flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <p class="text-sm font-bold text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                    <ul class="text-sm text-red-600 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li class="font-medium">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.competencies.update', $competency) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">

                    {{-- Left Column --}}
                    <div class="xl:col-span-5 space-y-6">
                        <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 space-y-6">
                            <h4 class="text-lg font-bold text-gray-900 mb-2">Framework Configuration</h4>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Competency Type</label>
                                <select name="competency_type" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none" required>
                                    @foreach(['Core Competency', 'Functional Competency', 'Leadership Competency'] as $type)
                                        <option value="{{ $type }}" {{ old('competency_type', $competency->competency_type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Broad Competency</label>
                                <input type="text" name="broad_competency" value="{{ old('broad_competency', $competency->broad_competency) }}"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none" required>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Sub-Competency</label>
                                <input type="text" name="sub_competency" value="{{ old('sub_competency', $competency->sub_competency) }}"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none" required>
                            </div>

                            <div class="w-32">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Sort Order</label>
                                <input type="number" name="order" value="{{ old('order', $competency->order ?? 0) }}"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none" min="0">
                            </div>
                        </div>

                        <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Definition</label>
                            <textarea name="definition" rows="6" class="w-full bg-gray-50 border border-gray-200 rounded-3xl px-4 py-4 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none" required>{{ old('definition', $competency->definition) }}</textarea>
                        </div>
                    </div>

                    {{-- Right Column --}}
                    <div class="xl:col-span-7 space-y-6">
                        <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50">
                            <h4 class="text-lg font-bold text-gray-900 mb-6 text-right">Progressive Level Descriptors</h4>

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
                                <div class="relative">
                                    <div class="flex items-center justify-between mb-2 px-1">
                                        <label class="text-xs font-bold text-gray-600 uppercase tracking-wider">{{ $level['label'] }}</label>
                                        <span class="text-[10px] font-bold text-white bg-[#C41E1E] px-2 py-0.5 rounded-md shadow-sm">{{ $level['hint'] }}</span>
                                    </div>
                                    <textarea name="{{ $level['name'] }}" rows="3"
                                              class="w-full bg-white/50 border border-gray-100 rounded-2xl px-4 py-3 text-sm focus:bg-white focus:ring-4 focus:ring-[#8B0000]/5 focus:border-[#8B0000]/30 transition-all outline-none resize-none">{{ old($level['name'], $competency->{$level['name']}) }}</textarea>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Footer Actions --}}
                        <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
                            <button type="submit"
                                    class="w-full sm:flex-1 bg-[#8B0000] text-white font-bold py-4 rounded-3xl shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] active:scale-[0.98] transition-all">
                                Update Framework
                            </button>
                            <a href="{{ route('admin.competencies.index') }}"
                               class="w-full sm:w-auto px-10 py-4 bg-white border border-gray-200 text-gray-500 font-bold rounded-3xl hover:bg-gray-50 text-center transition-all">
                                Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </form>

            {{-- Separate Delete Form --}}
            <div class="pt-12 flex justify-center">
                <form action="{{ route('admin.competencies.destroy', $competency) }}" method="POST" onsubmit="return confirm('Danger: This will permanently remove this competency. Continue?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-bold text-red-400 hover:text-red-700 uppercase tracking-widest flex items-center gap-2 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/></svg>
                        Delete this competency from the database
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
