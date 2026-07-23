{{-- Read-only supporting-evidence list (CAL-04). Expects $plan. --}}
<div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
    <div class="px-6 py-5 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-900">Supporting Evidence</h2>
        <p class="text-xs text-gray-400 mt-1">Attachments the employee has provided as supporting evidence.</p>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse ($plan->attachments as $attachment)
            <div class="px-6 py-4">
                <a href="{{ route('performance-plan-attachments.download', $attachment) }}" class="font-semibold text-sm text-[#8B0000] hover:underline">{{ $attachment->original_filename }}</a>
                <p class="text-xs text-gray-400 mt-0.5">{{ $attachment->humanSize() }} &middot; uploaded {{ $attachment->created_at->format('d M Y H:i') }}</p>
                @if ($attachment->description)
                    <p class="text-xs text-gray-600 mt-1">{{ $attachment->description }}</p>
                @endif
            </div>
        @empty
            <div class="px-6 py-8 text-center text-sm text-gray-400">No supporting evidence uploaded.</div>
        @endforelse
    </div>
</div>
