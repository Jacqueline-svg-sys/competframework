@extends('layouts.app')

@section('title', 'Proficiency Levels')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Proficiency Levels</h1>
        <p class="text-sm text-gray-500 mt-1">Competency scoring framework used across all roles and positions.</p>
    </div>
</div>

<div class="space-y-3">
    @foreach($levels as $level)
        @php
            $colors = [
                'N/A' => ['badge_bg' => '#f1efe8', 'badge_text' => '#5f5e5a', 'label' => '#888780'],
                '1'   => ['badge_bg' => '#e6f1fb', 'badge_text' => '#0c447c', 'label' => '#185fa5'],
                '2'   => ['badge_bg' => '#eaf3de', 'badge_text' => '#27500a', 'label' => '#3b6d11'],
                '3'   => ['badge_bg' => '#faeeda', 'badge_text' => '#633806', 'label' => '#854f0b'],
                '4'   => ['badge_bg' => '#faece7', 'badge_text' => '#712b13', 'label' => '#993c1d'],
                '5'   => ['badge_bg' => '#eeedfe', 'badge_text' => '#3c3489', 'label' => '#534ab7'],
            ];
            $c = $colors[$level->score] ?? $colors['N/A'];
        @endphp

        <div class="flex items-start gap-4 bg-white border border-gray-200 rounded-2xl px-5 py-4 hover:border-gray-300 transition-colors duration-150">

            {{-- Score badge --}}
            <div class="flex-shrink-0 w-11 h-11 rounded-full flex items-center justify-center text-sm font-semibold"
                 style="background: {{ $c['badge_bg'] }}; color: {{ $c['badge_text'] }};">
                {{ $level->score }}
            </div>

            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <p class="text-[11px] font-semibold tracking-widest uppercase mb-0.5"
                   style="color: {{ $c['label'] }};">
                    {{ $level->score === 'N/A' ? 'Not Applicable' : 'Score ' . $level->score }}
                </p>
                <p class="text-[15px] font-semibold text-gray-900 mb-1">
                    {{ $level->proficiency_level }}
                </p>
                <p class="text-sm text-gray-500 leading-relaxed">
                    {{ $level->description }}
                </p>
            </div>

        </div>
    @endforeach
</div>
@endsection