@extends('employee.layouts.app')

@section('title', 'My Assessment Results')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">

    {{-- Header --}}
    <div class="mb-6 flex items-start justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">My Competency Assessment</h1>
            <p class="text-sm text-gray-500 mt-1">
                {{ $employee->full_name }}
                @if($employee->job_title)
                    &bull; {{ $employee->job_title }}
                @endif
                @if($employee->job_grade)
                    &bull; Grade {{ $employee->job_grade }}
                @endif
            </p>
            @if($lastAssessed)
                <p class="text-xs text-gray-400 mt-1">
                    Last assessed on {{ $lastAssessed->assessed_at?->format('d M Y') }}
                    by {{ $lastAssessed->assessor?->name ?? 'Your Manager' }}
                </p>
            @endif
        </div>
        
{{-- Self Assessment Button --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('employee.assessments.journey') }}"
               class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:border-[#8B0000] hover:text-[#8B0000] text-gray-600 text-sm font-medium px-4 py-2 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M18.7 8l-5.1 5.2-3-3L5 15.1"/>
                </svg>
                View My Journey
            </a>
            <a href="{{ route('employee.assessments.self') }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                Submit / Edit Self Assessment
            </a>
        </div>

    {{-- Empty state --}}
    @if($assessments->isEmpty() && $selfAssessments->isEmpty())
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg p-5">
            <p class="font-medium">No assessment results yet.</p>
            <p class="text-sm mt-1">Your manager has not submitted an assessment for you yet. You can still submit your self-assessment above.</p>
        </div>

    @else

        {{-- Summary Cards --}}
        @php
            $assessed   = $gaps->filter(fn($g) => !is_null($g['assessment']));
            $meetingReq = $assessed->filter(fn($g) => !is_null($g['gap']) && $g['gap'] <= 0)->count();
            $hasGap     = $assessed->filter(fn($g) => !is_null($g['gap']) && $g['gap'] > 0)->count();
            $selfDone   = $gaps->filter(fn($g) => !is_null($g['self_score']))->count();
        @endphp

       <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-center">
                <p class="text-3xl font-bold text-blue-700">{{ $assessed->count() }}</p>
                <p class="text-sm text-blue-600 mt-1">Competencies Assessed</p>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                <p class="text-3xl font-bold text-green-700">{{ $meetingReq }}</p>
                <p class="text-sm text-green-600 mt-1">Meeting Requirements</p>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
                <p class="text-3xl font-bold text-red-700">{{ $hasGap }}</p>
                <p class="text-sm text-red-600 mt-1">With Development Gaps</p>
            </div>
            <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 text-center">
                <p class="text-3xl font-bold text-purple-700">{{ $selfDone }}</p>
                <p class="text-sm text-purple-600 mt-1">Self Assessed</p>
            </div>
        </div>

        {{-- Results grouped by competency type --}}
        @php $currentType = null; @endphp

        @foreach($gaps as $row)

            @if($row['competency']->competency_type !== $currentType)
                @php $currentType = $row['competency']->competency_type; @endphp
                @if(!$loop->first)</div></div>@endif
                <div class="mb-6 bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="bg-gray-50 px-5 py-3 border-b border-gray-200">
                        <h2 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">
                            {{ $currentType }}
                        </h2>
                    </div>
                    <div class="divide-y divide-gray-100">
            @endif

            <div class="px-5 py-4">

                {{-- Competency name + subtitle --}}
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 text-base">
                            {{ $row['competency']->sub_competency }}
                        </p>
                        @if($row['competency']->broad_competency ?? false)
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $row['competency']->broad_competency }}
                            </p>
                        @else
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $row['competency']->competency_type }}
                            </p>
                        @endif
                    </div>

                    {{-- Scores --}}
                    <div class="flex items-center gap-6 text-sm shrink-0">

                        {{-- Required --}}
                        <div class="text-center">
                            <p class="text-xs text-gray-400">Required</p>
                            @if($row['required'])
                                <p class="font-semibold text-gray-700">{{ $row['required'] }}</p>
                            @else
                                <p class="text-gray-300">—</p>
                            @endif
                        </div>

                        {{-- Self Score --}}
                        <div class="text-center">
                            <p class="text-xs text-gray-400">Self Score</p>
                            @if(is_null($row['self_score']))
                                <p class="text-gray-400 italic text-xs">Not rated</p>
                            @else
                                <p class="font-bold text-lg text-blue-600">{{ $row['self_score'] }}</p>
                            @endif
                        </div>

                        {{-- Manager Score --}}
                        <div class="text-center">
                            <p class="text-xs text-gray-400">Manager Score</p>
                            @if(is_null($row['assessment']))
                                <p class="text-gray-400 italic text-xs">Not assessed</p>
                            @else
                                <p class="font-bold text-lg {{ !is_null($row['gap']) && $row['gap'] <= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $row['actual'] }}
                                </p>
                            @endif
                        </div>

                        {{-- Gap --}}
                        <div class="text-center">
                            <p class="text-xs text-gray-400">Gap</p>
                            @if(is_null($row['assessment']))
                                <span class="text-gray-300">—</span>
                            @elseif(is_null($row['gap']))
                                <span class="text-gray-300">—</span>
                            @elseif($row['gap'] <= 0)
                                <span class="inline-block bg-green-100 text-green-700 text-xs font-semibold px-2 py-0.5 rounded-full">
                                    ✓ Met
                                </span>
                            @else
                                <span class="inline-block bg-red-100 text-red-700 text-xs font-semibold px-2 py-0.5 rounded-full">
                                    -{{ $row['gap'] }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Progress bar (manager score) --}}
                @if(!is_null($row['assessment']) && !is_null($row['required']) && $row['required'] > 0 && !is_null($row['actual']))
                    @php $pct = min(100, round(($row['actual'] / $row['required']) * 100)); @endphp
                    <div class="mt-3">
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="h-2 rounded-full {{ !is_null($row['gap']) && $row['gap'] <= 0 ? 'bg-green-500' : 'bg-red-400' }}"
                                 style="width: {{ $pct }}%"></div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">{{ $pct }}% of required level</p>
                    </div>
                @endif

                {{-- Self vs Manager comparison bar --}}
                @if(!is_null($row['self_score']) && !is_null($row['actual']))
                    <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                        <span class="w-2 h-2 rounded-full bg-blue-500 inline-block"></span> Self: {{ $row['self_score'] }}
                        <span class="w-2 h-2 rounded-full bg-green-500 inline-block ml-2"></span> Manager: {{ $row['actual'] }}
                        @if($row['self_score'] > $row['actual'])
                            <span class="ml-2 text-amber-600 font-medium">↑ You rated yourself higher</span>
                        @elseif($row['self_score'] < $row['actual'])
                            <span class="ml-2 text-green-600 font-medium">↓ Manager rated you higher</span>
                        @else
                            <span class="ml-2 text-gray-500 font-medium">✓ Scores aligned</span>
                        @endif
                    </div>
                @endif

                {{-- Recommended activity --}}
                @if($row['activity'])
                    <div class="mt-3 bg-amber-50 border border-amber-200 rounded-lg px-4 py-2.5 text-sm text-amber-800">
                        <span class="font-semibold">📌 Recommended Development:</span>
                        {{ $row['activity'] }}
                    </div>
                @endif

                {{-- Sub-competencies --}}
                @if(!empty($row['sub_competencies']) && count($row['sub_competencies']) > 0)
                    <div class="mt-4 border border-gray-100 rounded-lg overflow-hidden">
                        <div class="grid grid-cols-12 gap-2 bg-gray-50 border-b border-gray-100 px-4 py-2">
                            <div class="col-span-5 text-xs font-medium text-gray-500 uppercase tracking-wide">Sub-competency</div>
                            <div class="col-span-1 text-xs font-medium text-gray-500 uppercase tracking-wide text-center">Required</div>
                            <div class="col-span-4 text-xs font-medium text-gray-500 uppercase tracking-wide text-center">Assessment Score</div>
                            <div class="col-span-2 text-xs font-medium text-gray-500 uppercase tracking-wide text-left">Recommended Activity</div>
                        </div>

                        @php
                            $levelLabels = [
                                1 => 'Awareness',
                                2 => 'Basic',
                                3 => 'Skilled',
                                4 => 'Advanced (Recognized Strength)',
                                5 => 'Expert (Recognized Strength)',
                            ];
                        @endphp

                        @foreach($row['sub_competencies'] as $sub)
                            @php
                                $score      = $sub['score'] ?? null;
                                $subReq     = $sub['required'] ?? null;
                                $isStrength = !is_null($score) && !is_null($subReq) && $score >= $subReq;
                            @endphp
                            <div class="grid grid-cols-12 gap-2 px-4 py-4 border-b border-gray-50 last:border-b-0 hover:bg-gray-50 transition-colors">
                                <div class="col-span-5">
                                    <p class="font-medium text-gray-800 text-sm">{{ $sub['name'] }}</p>
                                    @if(!empty($sub['definition']))
                                        <p class="text-xs text-gray-400 mt-0.5 leading-relaxed">{{ $sub['definition'] }}</p>
                                    @endif
                                </div>
                                <div class="col-span-1 flex items-start justify-center pt-0.5">
                                    <span class="text-sm font-semibold text-gray-600">{{ $subReq ?? '—' }}</span>
                                </div>
                                <div class="col-span-4 flex flex-col items-center gap-1">
                                    @if(!is_null($score))
                                        <div class="flex items-center gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-semibold border
                                                    {{ $i == $score
                                                        ? ($isStrength ? 'bg-green-700 text-white border-green-700' : 'bg-red-800 text-white border-red-800')
                                                        : 'bg-white text-gray-400 border-gray-200' }}">
                                                    {{ $i }}
                                                </span>
                                            @endfor
                                        </div>
                                        <p class="text-xs font-semibold {{ $isStrength ? 'text-green-700' : 'text-red-800' }}">
                                            {{ $levelLabels[$score] ?? '' }}
                                        </p>
                                        @if(!empty($sub['level_definition']))
                                            <p class="text-xs text-gray-400 text-center leading-relaxed">
                                                {{ $sub['level_definition'] }}
                                            </p>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-300 italic">Not assessed</span>
                                    @endif
                                </div>
                                <div class="col-span-2 flex items-start pt-0.5">
                                    @if(!empty($sub['activity']))
                                        <span class="text-xs text-gray-500">{{ $sub['activity'] }}</span>
                                    @else
                                        <span class="text-xs text-gray-300 italic">—</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>

        @endforeach
        </div></div> {{-- close last competency type group --}}

    @endif
</div>
@endsection