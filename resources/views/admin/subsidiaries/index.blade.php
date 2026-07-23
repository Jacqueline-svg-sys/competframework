<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">
            {{-- Header Section --}}
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Manage Subsidiaries</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Configure the core structural entities of your organization.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.subsidiaries.create') }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        New Subsidiary
                    </a>
                </div>
            </section>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-md animate-fade-in">
                    <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-md">
                    <p class="text-sm font-bold text-red-800 uppercase tracking-tight">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Subsidiary Table --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Subsidiary Name</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Entity Code</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Parent Entity</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Classification</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($subsidiaries as $subsidiary)
                            <tr class="hover:bg-white/60 transition-colors group">

                                {{-- Name + Icon --}}
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold
                                            {{ $subsidiary->is_group_wide
                                                ? 'bg-purple-600 text-white shadow-lg shadow-purple-600/20'
                                                : ($subsidiary->is_main
                                                    ? 'bg-[#8B0000] text-white shadow-lg shadow-[#8B0000]/20'
                                                    : 'bg-gray-100 text-gray-400') }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <span class="font-bold text-gray-900 tracking-tight">{{ $subsidiary->name }}</span>
                                    </div>
                                </td>

                                {{-- Entity Code --}}
                                <td class="px-6 py-6">
                                    <span class="text-xs font-black text-gray-400 tracking-widest bg-gray-100 px-2 py-1 rounded-md">
                                        {{ $subsidiary->code ?? 'NO-CODE' }}
                                    </span>
                                </td>

                                {{-- Parent Entity --}}
                                <td class="px-6 py-6">
                                    @if($subsidiary->parent)
                                        <div class="flex items-center gap-2 text-sm font-semibold text-gray-600">
                                            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                            </svg>
                                            {{ $subsidiary->parent->name }}
                                        </div>
                                    @else
                                        <span class="text-[10px] font-bold text-[#8B0000] uppercase tracking-tighter bg-[#8B0000]/5 px-2 py-1 rounded-lg">
                                            Top-Level Root
                                        </span>
                                    @endif
                                </td>

                                {{-- Classification --}}
                                <td class="px-6 py-6 text-center">
                                    @if($subsidiary->is_group_wide)
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border border-purple-200 bg-purple-50 text-purple-700 rounded-full">
                                            GroupWide
                                        </span>
                                    @elseif($subsidiary->is_main)
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border border-[#8B0000]/20 bg-[#8B0000]/5 text-[#8B0000] rounded-full">
                                            Main Head Office
                                        </span>
                                    @else
                                        <span class="inline-flex px-3 py-1 text-[10px] font-bold uppercase tracking-widest border border-gray-100 bg-gray-50 text-gray-400 rounded-full">
                                            Subsidiary
                                        </span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.subsidiaries.edit', $subsidiary) }}"
                                           class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </a>

                                        <form action="{{ route('admin.subsidiaries.destroy', $subsidiary) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Deleting this subsidiary may affect linked companies. Continue?')"
                                                    class="p-2 text-gray-400 hover:text-red-600 hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-[2rem] flex items-center justify-center mb-4 border-2 border-dashed border-gray-100">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <h3 class="text-gray-900 font-bold text-lg">No Entities Defined</h3>
                                        <p class="text-gray-500 text-sm mt-1">Subsidiaries are the roots of your organizational tree.</p>
                                        <a href="{{ route('admin.subsidiaries.create') }}" class="mt-6 text-[#8B0000] text-sm font-black uppercase tracking-widest hover:text-[#5C0000] transition-all">
                                            + Initialize First Subsidiary
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Structural Summary --}}
            <div class="px-4 py-2 flex items-center justify-between">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">Total Entities: {{ $subsidiaries->count() }}</p>
                <div class="flex gap-4">
                    {{-- Legend --}}
                    <div class="flex items-center gap-4">
                        <span class="flex items-center gap-1.5 text-[10px] font-bold text-purple-500 uppercase tracking-widest">
                            <span class="w-2 h-2 rounded-full bg-purple-500 inline-block"></span>
                            Group Wide
                        </span>
                        <span class="flex items-center gap-1.5 text-[10px] font-bold text-[#8B0000] uppercase tracking-widest">
                            <span class="w-2 h-2 rounded-full bg-[#8B0000] inline-block"></span>
                            Main Head Office
                        </span>
                        <span class="flex items-center gap-1.5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                            <span class="w-2 h-2 rounded-full bg-gray-300 inline-block"></span>
                            Subsidiary
                        </span>
                    </div>
                    <span class="flex items-center gap-1.5 text-[10px] font-bold text-gray-400 uppercase tracking-widest italic">
                        * Only one Main Head Office is permitted.
                    </span>
                </div>
            </div>
        </div>
    </main>
</body>
</html>