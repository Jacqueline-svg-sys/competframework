@extends('employee.layouts.app')

@section('content')
    <div class="p-4 lg:p-8 space-y-6 max-w-4xl mx-auto">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold" style="color:#8B0000;">Training Report</h1>
            <a href="{{ route('employee.reports') }}" class="text-sm text-gray-500 hover:text-gray-700">
                &larr; Back to reports
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 rounded-xl p-4">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-50 border border-green-300 text-green-700 rounded-xl p-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- ══════════════════════════════
             HEADER — read-only, already filled
        ═══════════════════════════════ --}}
        <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
            <div class="grid grid-cols-2">
                <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">Description</div>
                <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">Details</div>
            </div>

            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Name:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">{{ $trainingReport->participant_name }}</div>
            </div>
            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Subsidiary &amp; Department:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">{{ $trainingReport->subsidiary }} — {{ $trainingReport->department }}</div>
            </div>
            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Training Program:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">{{ $trainingReport->training?->training_title }}</div>
            </div>
            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Facilitator:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">{{ $trainingReport->training?->provider?->name ?? '—' }}</div>
            </div>
            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Date &amp; Place:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">
                    {{ $trainingReport->training?->training_date?->format('d M Y') ?? '—' }}
                    @if($trainingReport->training?->training_place) — {{ $trainingReport->training->training_place }} @endif
                </div>
            </div>
        </div>

        @php
            $lessons = $trainingReport->lessons->keyBy('sort_order');
            $actions = $trainingReport->actions->keyBy('sort_order');
            $supports = $trainingReport->supportRequests->keyBy('sort_order');
            $hasBlankField = collect(range(1, 5))->some(fn ($i) => !$lessons->has($i))
                || collect(range(1, 5))->some(fn ($i) => !$actions->has($i))
                || collect(range(1, 5))->some(fn ($i) => !$supports->has($i));
        @endphp

        @if($hasBlankField)
            <div class="bg-amber-50 border border-amber-300 text-amber-800 rounded-xl p-4 text-sm flex items-center justify-between">
                <span>Some sections of this report are still blank.</span>
                <a href="{{ route('employee.reports.fill', $trainingReport) }}"
                   class="px-4 py-1.5 rounded-lg text-white text-xs font-semibold hover:opacity-90 transition"
                   style="background:#8B0000;">
                    Fill In My Report/Evaluation
                </a>
            </div>
        @endif

        <form method="POST" action="{{ route('employee.reports.fill.store', $trainingReport) }}">
            @csrf

        <div class="space-y-8">

            {{-- ══════════════════════════════
                 LESSONS — read-only display
            ═══════════════════════════════ --}}

            <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">
                    Key Lessons Learnt
                </div>
                @foreach(range(1, 5) as $i)
                    @php $existing = $lessons->get($i); @endphp
                    <div class="grid grid-cols-12 border-t border-gray-200">
                        <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                            {{ $i }}.
                        </div>
                        <div class="col-span-11 px-4 py-2 bg-white">
                            @if($existing)
                                <p class="text-sm py-1 text-gray-700">{{ $existing->lesson }}</p>
                            @else
                                <p class="text-sm py-1 text-gray-400 italic">Not yet filled</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ══════════════════════════════
                 ACTIONS — read-only display
            ═══════════════════════════════ --}}
            @php $romanLabels = ['', 'i', 'ii', 'iii', 'iv', 'v']; @endphp
            <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">
                    Actions to Undertake
                </div>
                @foreach(range(1, 5) as $i)
                    @php $existing = $actions->get($i); @endphp
                    <div class="grid grid-cols-12 border-t border-gray-200">
                        <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                            {{ $romanLabels[$i] }}.
                        </div>
                        <div class="col-span-11 px-4 py-2 bg-white">
                            @if($existing)
                                <p class="text-sm py-1 text-gray-700">{{ $existing->action }}</p>
                            @else
                                <p class="text-sm py-1 text-gray-400 italic">Not yet filled</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ══════════════════════════════
                 SUPPORT REQUIRED — read-only display
            ═══════════════════════════════ --}}
            <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">
                    Support Required from Line Manager
                </div>
                @foreach(range(1, 5) as $i)
                    @php $existing = $supports->get($i); @endphp
                    <div class="grid grid-cols-12 border-t border-gray-200">
                        <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                            {{ $romanLabels[$i] }}.
                        </div>
                        <div class="col-span-11 px-4 py-2 bg-white">
                            @if($existing)
                                <p class="text-sm py-1 text-gray-700">{{ $existing->support_needed }}</p>
                            @else
                                <p class="text-sm py-1 text-gray-400 italic">Not yet filled</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ══════════════════════════════
                 SIGNATURE — read-only
            ═══════════════════════════════ --}}
            <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">
                    Signature
                </div>
                <div class="grid grid-cols-2 border-t border-gray-200">
                    <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Name:</div>
                    <div class="px-4 py-3 bg-gray-50 text-sm">
                        {{ $trainingReport->signature?->signature_name ?? '—' }}
                    </div>
                </div>
                <div class="grid grid-cols-2 border-t border-gray-200">
                    <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Date Signed:</div>
                    <div class="px-4 py-3 bg-gray-50 text-sm">
                        {{ $trainingReport->signature?->signed_date?->format('d M Y') ?? '—' }}
                    </div>
                </div>
            </div>

        </div>

        {{-- ══════════════════════════════
     TRAINING EVALUATION — read-only if submitted, else prompt to fill
═══════════════════════════════ --}}
<div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
    <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">
        Training Evaluation
    </div>

    @if($trainingReport->evaluation)
        @php
            $evalFields = [
                'q1_objective_clarity'      => 'The objective of the training was clearly defined',
                'q2_topic_relevance'        => 'The topics covered were very relevant to me',
                'q3_content_organization'   => 'The contents were organized and easy to follow',
                'q4_usefulness'             => 'The training will be useful for my work',
                'q5_trainer_knowledge'      => 'The trainer was very knowledgeable about the topics',
                'q6_trainer_preparation'    => 'The trainer was very well prepared',
                'q7_time_sufficiency'       => 'The time allocated for the training was sufficient',
                'q8_room_comfort'           => 'The training room was well organized and comfortable',
                'q9_recommendation'         => 'I will recommend this training to other staff',
                'q10_implementation_pledge' => 'I pledge to apply what I learned in my day-to-day work',
            ];
        @endphp
        @foreach($evalFields as $field => $label)
            <div class="grid grid-cols-12 border-t border-gray-200">
                <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                    {{ $trainingReport->evaluation->{$field} }}
                </div>
                <div class="col-span-11 px-4 py-2 bg-white">
                    <p class="text-sm py-1 text-gray-700">{{ $label }}</p>
                </div>
            </div>
        @endforeach
        <div class="grid grid-cols-2 border-t border-gray-200">
            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Average Score:</div>
            <div class="px-4 py-3 bg-gray-50 text-sm">{{ $trainingReport->evaluation->average_score }}</div>
        </div>
    @else
     <div class="px-4 py-4 flex items-center justify-between">
    <p class="text-sm text-gray-400 italic">You haven't submitted your training evaluation yet.</p>
    <a href="{{ route('employee.evaluations.fill', $trainingReport) }}"
       class="px-4 py-1.5 rounded-lg text-white text-xs font-semibold hover:opacity-90 transition"
       style="background:#8B0000;">
        Fill Evaluation
    </a>
</div>
    @endif
</div>
        </form>

    </div>
@endsection