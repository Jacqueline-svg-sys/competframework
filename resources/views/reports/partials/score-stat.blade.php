{{-- PDF-safe vertical score/rating/description stat column. Props: label, score (float|null), band (PerformanceRatingBand|null), notReadyText (optional) --}}
<div class="stat-col">
    <p class="stat-title">{{ $label }}</p>
    @if ($score !== null)
        <p>Performance Score - {{ number_format($score, 1) }}%</p>
        <p>Rating - {{ $band->rating_value ?? '—' }}</p>
        <p>Description - {{ $band->label ?? '—' }}</p>
    @else
        <p>{{ $notReadyText ?? '—' }}</p>
    @endif
</div>
