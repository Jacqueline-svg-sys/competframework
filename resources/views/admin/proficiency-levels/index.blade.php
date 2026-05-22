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
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Proficiency Levels</h1>
                    <p class="text-gray-500 mt-1">Competency scoring framework used across all roles and positions.</p>
                </div>
                <a href="{{ route('admin.proficiency-levels.create') }}"
                   class="inline-flex items-center justify-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Add Level
                </a>
            </section>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl flex items-center gap-3">
                    <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    </div>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Levels Table --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/30">
                                <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest w-24">Score</th>
                                <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest w-56">Proficiency Level</th>
                                <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Description</th>
                                <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($levels as $level)
                                @php
                                    $colors = [
                                        'N/A' => ['bg' => '#f1efe8', 'text' => '#5f5e5a'],
                                        '1'   => ['bg' => '#e6f1fb', 'text' => '#0c447c'],
                                        '2'   => ['bg' => '#eaf3de', 'text' => '#27500a'],
                                        '3'   => ['bg' => '#faeeda', 'text' => '#633806'],
                                        '4'   => ['bg' => '#faece7', 'text' => '#712b13'],
                                        '5'   => ['bg' => '#eeedfe', 'text' => '#3c3489'],
                                    ];
                                    $c = $colors[$level->score] ?? $colors['N/A'];
                                @endphp
                                <tr class="hover:bg-white/60 transition-colors group">
                                    <td class="px-6 py-5">
                                        <span class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold"
                                              style="background: {{ $c['bg'] }}; color: {{ $c['text'] }};">
                                            {{ $level->score }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <p class="font-bold text-gray-900 text-sm">{{ $level->proficiency_level }}</p>
                                    </td>
                                    <td class="px-6 py-5">
                                        <p class="text-sm text-gray-500 leading-relaxed line-clamp-2">{{ $level->description }}</p>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('admin.proficiency-levels.edit', $level) }}"
                                               class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </a>
                                            <form action="{{ route('admin.proficiency-levels.destroy', $level) }}" method="POST" class="inline" onsubmit="return confirm('Delete this proficiency level?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center text-gray-400 text-sm">
                                        No proficiency levels found.
                                        <a href="{{ route('admin.proficiency-levels.create') }}" class="text-[#8B0000] font-semibold hover:underline ml-1">Add the first one</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</body>
</html>