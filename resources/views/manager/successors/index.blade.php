<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#8B0000]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Succession Pipeline</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Nominated successors from your team for critical roles — view only.</p>
                </div>
            </section>

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">

                <div class="px-8 py-5 border-b border-gray-100 flex justify-between items-center">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                        {{ $successors->total() }} {{ Str::plural('successor', $successors->total()) }} total
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Successor</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Critical Role</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Target Role</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Readiness</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($successors as $successor)
                            <tr class="hover:bg-white/60 transition-colors group">
                                <td class="px-8 py-6">
                                    <span class="font-bold text-gray-900 tracking-tight">{{ $successor->employee?->full_name ?? '—' }}</span>
                                </td>
                                <td class="px-6 py-6">
                                    <span class="text-sm text-gray-500">{{ $successor->criticalRole?->job_title ?? '—' }}</span>
                                </td>
                                <td class="px-6 py-6">
                                    @if($successor->target_job_title || $successor->target_job_grade)
                                        <span class="text-sm text-gray-700 font-semibold">{{ $successor->target_job_title ?? '—' }}</span>
                                        @if($successor->target_job_grade)
                                            <span class="block text-xs text-gray-400 mt-0.5">Grade: {{ $successor->target_job_grade }}</span>
                                        @endif
                                    @else
                                        <span class="text-gray-300 text-xs">Not set</span>
                                    @endif
                                </td>
                                <td class="px-6 py-6 text-center">
                                    <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full {{ $successor->readiness ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-gray-50 text-gray-400 border-gray-100' }}">{{ $successor->readiness_label }}</span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <a href="{{ route('manager.successors.show', $successor) }}"
                                       class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100 inline-flex"
                                       title="View readiness assessment">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-[2rem] flex items-center justify-center mb-4 border-2 border-dashed border-gray-100">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        </div>
                                        <h3 class="text-gray-900 font-bold text-lg">No Successors Found</h3>
                                        <p class="text-gray-500 text-sm mt-1 max-w-xs mx-auto">None of your team are currently nominated as successors for a critical role.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($successors->hasPages())
                <div class="px-8 py-5 border-t border-gray-100">
                    {{ $successors->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
