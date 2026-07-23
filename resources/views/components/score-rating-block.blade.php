{{--
    Vertical score/rating/description stat block, shared across Employee,
    Manager, and Admin performance screens.

    Props:
    - label       (string) tile header, e.g. "Self-Assessed Score"
    - labelColor  (string) tailwind text color class for the header
    - score       (float|null) the raw weighted score, or null if not yet available
    - band        (PerformanceRatingBand|null) resolved via PerformanceRatingBand::bandFor()
    - notReadyText (string, optional) shown in place of the score when null
--}}
@php
    $notReadyText = $notReadyText ?? 'Not yet complete';
@endphp
<div>
    <p class="text-[10px] font-bold {{ $labelColor }} uppercase tracking-widest">{{ $label }}</p>
    @if ($score !== null)
        <div class="mt-1.5 space-y-0.5">
            <p class="text-sm text-gray-900"><span class="font-semibold">Performance Score</span> - {{ number_format($score, 1) }}%</p>
            <p class="text-sm text-gray-900"><span class="font-semibold">Rating</span> - {{ $band->rating_value ?? '—' }}</p>
            <p class="text-sm text-gray-900"><span class="font-semibold">Description</span> - {{ $band->label ?? '—' }}</p>
        </div>
    @else
        <p class="text-xl font-black text-gray-900 mt-1">{{ $notReadyText }}</p>
    @endif
</div>
