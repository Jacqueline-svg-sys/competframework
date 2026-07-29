<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('employee.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#7a1020]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">
            <div class="max-w-6xl mx-auto w-full space-y-8">

                <div>
                    <h1 class="text-2xl font-bold uppercase tracking-widest" style="color:#7a1020;">
                        My Development Plan
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">Recommended activities from your competency assessments.</p>
                </div>

                <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                    <div class="px-4 py-3 border-b border-gray-100">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                            {{ $recommendations->total() }} {{ Str::plural('RECOMMENDATION', $recommendations->total()) }}
                        </p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 bg-gray-50">
                                    <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Competency</th>
                                    <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Recommended Activity</th>
                                    <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Target Date</th>
                                    <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Assessed</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse ($recommendations as $recommendation)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-4 py-3 text-gray-700 text-xs font-semibold">{{ $recommendation->competency?->sub_competency ?? '—' }}</td>
                                        <td class="px-4 py-3 text-gray-600 text-xs">{{ $recommendation->recommended_activity }}</td>
                                        <td class="px-4 py-3 text-center text-gray-500 text-xs">{{ $recommendation->target_date_label ?? '—' }}</td>
                                        <td class="px-4 py-3 text-center text-gray-400 text-xs">{{ $recommendation->assessed_at?->format('M j, Y') ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-16 text-center text-gray-400 text-sm">
                                            No competency assessment recommendations recorded for you yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($recommendations->hasPages())
                        <div class="px-4 py-4 border-t border-gray-100">
                            {{ $recommendations->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </main>
</body>
</html>
