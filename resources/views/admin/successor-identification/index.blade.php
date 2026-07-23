<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Successor Identification</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">9-Box talent assessments for succession candidates.</p>
                </div>
                <a href="{{ route('admin.successor-identification.create') }}"
                   class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                    New Assessment
                </a>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in shadow-md">
                    <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">

                <div class="px-8 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <form method="GET" action="{{ route('admin.successor-identification.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
                        <div class="relative flex-1 sm:w-80">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/></svg>
                            <input type="text" name="search" value="{{ $search }}"
                                   placeholder="Search by employee name or job title…"
                                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 placeholder-gray-400 text-gray-700">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-[#8B0000] text-white text-xs font-bold rounded-xl hover:bg-[#5C0000] transition-all shadow-sm whitespace-nowrap">
                            Search
                        </button>
                        @if($search !== '')
                            <a href="{{ route('admin.successor-identification.index') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-500 text-xs font-bold rounded-xl hover:bg-gray-50 transition-all whitespace-nowrap">
                                Clear
                            </a>
                        @endif
                    </form>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest whitespace-nowrap">
                        {{ $identifications->total() }} {{ Str::plural('profile', $identifications->total()) }} total
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Status</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Job Title / Grade</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Performance</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Potential</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">9-Box Classification</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Readiness</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($identifications as $identification)
                                @php $box = $identification->nineBox(); @endphp
                                <tr class="hover:bg-white/60 transition-colors group">
                                    <td class="px-8 py-6">
                                        <span class="font-bold text-gray-900 tracking-tight">{{ $identification->employee?->full_name ?? '—' }}</span>
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full {{ $identification->isFinalized() ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-amber-50 text-amber-600 border-amber-100' }}">{{ $identification->isFinalized() ? 'Finalized' : 'Draft' }}</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="text-sm text-gray-500">{{ $identification->employee?->job_title ?? '—' }}</span>
                                        @if($identification->employee?->job_grade)
                                            <span class="block text-xs text-gray-400 mt-0.5">Grade: {{ $identification->employee->job_grade }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full {{ $identification->performance_rating ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-gray-50 text-gray-400 border-gray-100' }}">{{ $identification->performance_rating ?? 'Not Assessed' }}</span>
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full {{ $identification->potential_rating ? 'bg-indigo-50 text-indigo-600 border-indigo-100' : 'bg-gray-50 text-gray-400 border-gray-100' }}">{{ $identification->potential_rating ?? 'Not Assessed' }}</span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="text-sm font-semibold {{ $box ? 'text-[#8B0000]' : 'text-gray-300' }}">{{ $box['classification'] ?? 'Pending' }}</span>
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <span class="text-sm text-gray-700 font-semibold">{{ $identification->readiness_label }}</span>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.successor-identification.show', $identification) }}"
                                               class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                               title="View dashboard">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                            <a href="{{ route('admin.successor-identification.edit', $identification) }}"
                                               class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                               title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </a>
                                            @if($identification->employee)
                                                <a href="{{ route('admin.development-plans.employees.export.excel', $identification->employee) }}"
                                                   class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                                   title="Export development plan (Excel)">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                                                </a>
                                                <a href="{{ route('admin.development-plans.employees.export.pdf', $identification->employee) }}"
                                                   class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                                   title="Export development plan (PDF)">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                </a>
                                            @endif
                                            <form action="{{ route('admin.successor-identification.destroy', $identification) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Remove this successor identification profile?')"
                                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                                        title="Delete">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-8 py-24 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-[2rem] flex items-center justify-center mb-4 border-2 border-dashed border-gray-100">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </div>
                                            @if($search !== '')
                                                <h3 class="text-gray-900 font-bold text-lg">No Profiles Match "{{ $search }}"</h3>
                                                <p class="text-gray-500 text-sm mt-1 max-w-xs mx-auto">Try a different search term.</p>
                                                <a href="{{ route('admin.successor-identification.index') }}" class="mt-6 text-[#8B0000] text-sm font-black uppercase tracking-widest hover:text-[#5C0000] transition-all">
                                                    Clear Search
                                                </a>
                                            @else
                                                <h3 class="text-gray-900 font-bold text-lg">No Identification Profiles Yet</h3>
                                                <p class="text-gray-500 text-sm mt-1 max-w-xs mx-auto">Start by assessing your first succession candidate.</p>
                                                <a href="{{ route('admin.successor-identification.create') }}" class="mt-6 text-[#8B0000] text-sm font-black uppercase tracking-widest hover:text-[#5C0000] transition-all">
                                                    + New Assessment
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($identifications->hasPages())
                <div class="px-8 py-5 border-t border-gray-100">
                    {{ $identifications->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
