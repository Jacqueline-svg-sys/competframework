<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        @include('manager.components.header')

        <div class="p-4 lg:p-8 space-y-8">
            <div class="max-w-4xl mx-auto w-full">

                {{-- Page Title --}}
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Post-Training Report</h1>
                    <a href="{{ route('manager.training-reports.index') }}"
                       class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl shadow transition-all">
                        Back to List
                    </a>
                </div>

                <div class="space-y-6">

                    {{-- ══════════ TABLE 1 — HEADER ══════════ --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="grid grid-cols-2">
                            <div class="px-8 py-3 font-bold text-white text-xs uppercase tracking-widest" style="background:#8B0000;">Description</div>
                            <div class="px-8 py-3 font-bold text-white text-xs uppercase tracking-widest" style="background:#8B0000;">Details</div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-100">
                            <div class="px-8 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center">Name:</div>
                            <div class="px-8 py-4 bg-white text-sm">{{ $trainingReport->participant_name }}</div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-100">
                            <div class="px-8 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center">Subsidiary &amp; Department:</div>
                            <div class="px-8 py-4 bg-white text-sm">{{ $trainingReport->subsidiary ?: '—' }} / {{ $trainingReport->department ?: '—' }}</div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-100">
                            <div class="px-8 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center">Training Program:</div>
                            <div class="px-8 py-4 bg-white text-sm">{{ $trainingReport->training?->training_title ?? '—' }}</div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-100">
                            <div class="px-8 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center">Facilitator:</div>
                            <div class="px-8 py-4 bg-white text-sm">{{ $trainingReport->training?->provider?->name ?? '—' }}</div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-100">
                            <div class="px-8 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center">Date &amp; Place:</div>
                            <div class="px-8 py-4 bg-white text-sm">
                                {{ $trainingReport->training?->training_date?->format('Y-m-d') ?? '—' }}
                                @if($trainingReport->training?->training_place)
                                    &mdash; {{ $trainingReport->training->training_place }}
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- ══════════ TABLE 2 — KEY LESSONS LEARNT ══════════ --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-8 py-3 font-bold text-white text-xs uppercase tracking-widest" style="background:#8B0000;">
                            Key Lessons Learnt
                        </div>
                        @forelse($trainingReport->lessons as $lesson)
                        <div class="grid grid-cols-12 border-t border-gray-100">
                            <div class="col-span-1 px-4 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $lesson->sort_order }}.
                            </div>
                            <div class="col-span-11 px-8 py-4 bg-white text-sm whitespace-pre-line">
                                {{ $lesson->lesson }}
                            </div>
                        </div>
                        @empty
                        <div class="px-8 py-4 bg-white text-sm text-gray-400 border-t border-gray-100">
                            No lessons recorded.
                        </div>
                        @endforelse
                    </div>

                    {{-- ══════════ TABLE 3 — ACTIONS TO UNDERTAKE ══════════ --}}
                    @php $romanLabels = ['i', 'ii', 'iii', 'iv', 'v']; @endphp
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-8 py-3 font-bold text-white text-xs uppercase tracking-widest" style="background:#8B0000;">
                            Actions to Undertake
                        </div>
                        @forelse($trainingReport->actions as $action)
                        <div class="grid grid-cols-12 border-t border-gray-100">
                            <div class="col-span-1 px-4 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $romanLabels[$action->sort_order - 1] ?? $action->sort_order }}.
                            </div>
                            <div class="col-span-11 px-8 py-4 bg-white text-sm whitespace-pre-line">
                                {{ $action->action }}
                            </div>
                        </div>
                        @empty
                        <div class="px-8 py-4 bg-white text-sm text-gray-400 border-t border-gray-100">
                            No actions recorded.
                        </div>
                        @endforelse
                    </div>

                    {{-- ══════════ TABLE 4 — SUPPORT REQUIRED ══════════ --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-8 py-3 font-bold text-white text-xs uppercase tracking-widest" style="background:#8B0000;">
                            Support Required from Line Manager
                        </div>
                        @forelse($trainingReport->supportRequests as $support)
                        <div class="grid grid-cols-12 border-t border-gray-100">
                            <div class="col-span-1 px-4 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $romanLabels[$support->sort_order - 1] ?? $support->sort_order }}.
                            </div>
                            <div class="col-span-11 px-8 py-4 bg-white text-sm whitespace-pre-line">
                                {{ $support->support_needed }}
                            </div>
                        </div>
                        @empty
                        <div class="px-8 py-4 bg-white text-sm text-gray-400 border-t border-gray-100">
                            No support requests recorded.
                        </div>
                        @endforelse
                    </div>

                    {{-- ══════════ TABLE 5 — SIGNATURE ══════════ --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-8 py-3 font-bold text-white text-xs uppercase tracking-widest" style="background:#8B0000;">
                            Signature
                        </div>
                        <div class="grid grid-cols-2 border-t border-gray-100">
                            <div class="px-8 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center">Name:</div>
                            <div class="px-8 py-4 bg-white text-sm">{{ $trainingReport->signature?->signature_name ?: '—' }}</div>
                        </div>
                        <div class="grid grid-cols-2 border-t border-gray-100">
                            <div class="px-8 py-4 font-semibold text-sm bg-gray-500 text-white flex items-center">Date Signed:</div>
                            <div class="px-8 py-4 bg-white text-sm">{{ $trainingReport->signature?->signed_date?->format('Y-m-d') ?: '—' }}</div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </main>
</body>
</html>