<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <div class="max-w-4xl mx-auto w-full">

                {{-- Page Title --}}
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold uppercase tracking-widest" style="color:#8B0000;">
                        Post-Training Report
                    </h1>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.training-reports.edit', $trainingReport) }}"
                           class="px-5 py-2 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                           style="background:#8B0000;">
                            Edit
                        </a>
                        <a href="{{ route('admin.training-reports.index') }}"
                           class="px-5 py-2 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50">
                            Back to List
                        </a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="bg-green-50 border border-green-300 text-green-700 rounded-xl p-4 mb-6 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="space-y-8">

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 1 — HEADER
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                                 style="background:#8B0000;">Description</div>
                            <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                                 style="background:#8B0000;">Details</div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Name:
                            </div>
                            <div class="px-4 py-3 bg-white text-sm">
                                {{ $trainingReport->participant_name }}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Subsidiary &amp; Department:
                            </div>
                            <div class="px-4 py-3 bg-white text-sm">
                                {{ $trainingReport->subsidiary ?: '—' }} / {{ $trainingReport->department ?: '—' }}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Training Program:
                            </div>
                            <div class="px-4 py-3 bg-white text-sm">
                                {{ $trainingReport->training?->training_title ?? '—' }}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Facilitator:
                            </div>
                            <div class="px-4 py-3 bg-white text-sm">
                                {{ $trainingReport->training?->provider?->name ?? '—' }}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Date &amp; Place:
                            </div>
                            <div class="px-4 py-3 bg-white text-sm">
                                {{ $trainingReport->training?->training_date?->format('Y-m-d') ?? '—' }}
                                @if($trainingReport->training?->training_place)
                                    &mdash; {{ $trainingReport->training->training_place }}
                                @endif
                            </div>
                        </div>
                    </div>{{-- end Table 1 --}}

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 2 — KEY LESSONS LEARNT
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Key Lessons Learnt
                        </div>
                        @forelse($trainingReport->lessons as $lesson)
                        <div class="grid grid-cols-12 border-t border-gray-200">
                            <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $lesson->sort_order }}.
                            </div>
                            <div class="col-span-11 px-4 py-3 bg-white text-sm whitespace-pre-line">
                                {{ $lesson->lesson }}
                            </div>
                        </div>
                        @empty
                        <div class="px-4 py-3 bg-white text-sm text-gray-400 border-t border-gray-200">
                            No lessons recorded.
                        </div>
                        @endforelse
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 3 — ACTIONS TO UNDERTAKE
                    ═══════════════════════════════════════════════════════ --}}
                    @php $romanLabels = ['i', 'ii', 'iii', 'iv', 'v']; @endphp
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Actions to Undertake
                        </div>
                        @forelse($trainingReport->actions as $action)
                        <div class="grid grid-cols-12 border-t border-gray-200">
                            <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $romanLabels[$action->sort_order - 1] ?? $action->sort_order }}.
                            </div>
                            <div class="col-span-11 px-4 py-3 bg-white text-sm whitespace-pre-line">
                                {{ $action->action }}
                            </div>
                        </div>
                        @empty
                        <div class="px-4 py-3 bg-white text-sm text-gray-400 border-t border-gray-200">
                            No actions recorded.
                        </div>
                        @endforelse
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 4 — SUPPORT REQUIRED FROM LINE MANAGER
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Support Required from Line Manager
                        </div>
                        @forelse($trainingReport->supportRequests as $support)
                        <div class="grid grid-cols-12 border-t border-gray-200">
                            <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $romanLabels[$support->sort_order - 1] ?? $support->sort_order }}.
                            </div>
                            <div class="col-span-11 px-4 py-3 bg-white text-sm whitespace-pre-line">
                                {{ $support->support_needed }}
                            </div>
                        </div>
                        @empty
                        <div class="px-4 py-3 bg-white text-sm text-gray-400 border-t border-gray-200">
                            No support requests recorded.
                        </div>
                        @endforelse
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 5 — SIGNATURE
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Signature
                        </div>
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Name:
                            </div>
                            <div class="px-4 py-3 bg-white text-sm">
                                {{ $trainingReport->signature?->signature_name ?: '—' }}
                            </div>
                        </div>
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Date Signed:
                            </div>
                            <div class="px-4 py-3 bg-white text-sm">
                                {{ $trainingReport->signature?->signed_date?->format('Y-m-d') ?: '—' }}
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </main>

</body>
</html>