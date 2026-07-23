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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Critical Roles</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Roles identified as carrying elevated succession risk.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.critical-roles.report.export-excel', request()->only('search')) }}"
                       class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm hover:bg-gray-50 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                        Export (Excel)
                    </a>
                    <a href="{{ route('admin.critical-roles.report.export', request()->only('search')) }}"
                       class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm hover:bg-gray-50 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                        Pull Report (PDF)
                    </a>
                    <a href="{{ route('admin.critical-roles.create') }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        Add Role
                    </a>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in shadow-md">
                    <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            <form method="GET" action="{{ route('admin.critical-roles.index') }}" class="flex items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Search by job title, grade, department, company or subsidiary…"
                           class="w-full pl-11 pr-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
                </div>
                <button type="submit"
                        class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Search
                </button>
                @if($search !== '')
                    <a href="{{ route('admin.critical-roles.index') }}"
                       class="px-4 py-2.5 text-sm font-semibold text-gray-500 hover:text-gray-700 transition-all">
                        Clear
                    </a>
                @endif
            </form>

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">

                <div class="px-8 py-5 border-b border-gray-100 flex justify-between items-center">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                        {{ $roles->total() }} {{ Str::plural('role', $roles->total()) }} {{ $search !== '' ? 'matching "' . $search . '"' : 'total' }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Job Title</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Subsidiary / Company</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Department</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Weighted Score</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Criticality</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Talent Scarcity</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($roles as $role)
                            <tr class="hover:bg-white/60 transition-colors group">
                                <td class="px-8 py-6">
                                    <span class="font-bold text-gray-900 tracking-tight">{{ $role->job_title }}</span>
                                    @if($role->job_grade)
                                        <span class="block text-xs text-gray-400 mt-0.5">Grade: {{ $role->job_grade }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-6">
                                    <span class="text-sm text-gray-500">{{ $role->subsidiary?->name ?? '—' }}</span>
                                    @if($role->company)
                                        <span class="block text-xs text-gray-400 mt-0.5">{{ $role->company->name }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-6">
                                    <span class="text-sm text-gray-500">{{ $role->department?->name ?? '—' }}</span>
                                </td>
                                <td class="px-6 py-6 text-center">
                                    <span class="text-sm text-gray-700 font-semibold">{{ number_format($role->criticality_score, 2) }} / 5</span>
                                </td>
                                <td class="px-6 py-6 text-center">
                                    @if($role->risk_label === 'Not Scored')
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full bg-gray-50 text-gray-400 border-gray-100">Not Scored</span>
                                    @elseif($role->is_critical)
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full bg-[#8B0000] text-white border-[#8B0000]">Critical</span>
                                    @else
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full bg-emerald-50 text-emerald-600 border-emerald-100">Not Critical</span>
                                    @endif
                                </td>
                                <td class="px-6 py-6 text-center">
                                    @php $scarcity = $role->scarcityLabel($scarcityDimensionId); @endphp
                                    @if($scarcity === 'Scarce')
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full bg-amber-50 text-amber-700 border-amber-100">Scarce</span>
                                    @elseif($scarcity === 'Not Scarce')
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full bg-indigo-50 text-indigo-600 border-indigo-100">Not Scarce</span>
                                    @else
                                        <span class="text-gray-300 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.critical-roles.edit', $role) }}"
                                           class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                           title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>
                                        <form action="{{ route('admin.critical-roles.destroy', $role) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Delete role {{ $role->job_title }}?')"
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
                                <td colspan="7" class="px-8 py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-[2rem] flex items-center justify-center mb-4 border-2 border-dashed border-gray-100">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        </div>
                                        @if($search !== '')
                                            <h3 class="text-gray-900 font-bold text-lg">No Roles Match "{{ $search }}"</h3>
                                            <p class="text-gray-500 text-sm mt-1 max-w-xs mx-auto">Try a different search term.</p>
                                            <a href="{{ route('admin.critical-roles.index') }}" class="mt-6 text-[#8B0000] text-sm font-black uppercase tracking-widest hover:text-[#5C0000] transition-all">
                                                Clear Search
                                            </a>
                                        @else
                                            <h3 class="text-gray-900 font-bold text-lg">No Critical Roles Found</h3>
                                            <p class="text-gray-500 text-sm mt-1 max-w-xs mx-auto">Start by flagging your first critical role.</p>
                                            <a href="{{ route('admin.critical-roles.create') }}" class="mt-6 text-[#8B0000] text-sm font-black uppercase tracking-widest hover:text-[#5C0000] transition-all">
                                                + Add Role
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($roles->hasPages())
                <div class="px-8 py-5 border-t border-gray-100">
                    {{ $roles->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
