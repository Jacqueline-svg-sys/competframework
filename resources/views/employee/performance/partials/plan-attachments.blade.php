{{-- Editable supporting-evidence list (CAL-04). Expects $plan; optional $readOnly locks it once submitted. --}}
@php($readOnly = $readOnly ?? false)
<div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50" x-data="{ adding: false }">
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
        <div>
            <h2 class="text-lg font-bold text-gray-900">Supporting Evidence</h2>
            <p class="text-xs text-gray-400 mt-1">Attach documents or files that support your self-assessment.</p>
        </div>
        @if (! $readOnly)
            <button type="button" @click="adding = ! adding" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                + Add Attachment
            </button>
        @endif
    </div>

    @if (! $readOnly)
        <form x-show="adding" x-cloak action="{{ route('employee.performance.plan.attachments.store', $plan) }}" method="POST" enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-12 gap-3 p-6 border-b border-gray-100 bg-gray-50/50">
            @csrf
            <div class="md:col-span-5">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">File</label>
                <input type="file" name="file" required class="w-full text-sm text-gray-700">
            </div>
            <div class="md:col-span-7">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Description (optional)</label>
                <input type="text" name="description" maxlength="255" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
            </div>
            <div class="md:col-span-12 flex items-center gap-3">
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#7a1020] rounded-lg hover:bg-[#5C0000]">Upload</button>
                <span class="text-[11px] text-gray-400">PDF, Word, Excel, or image &middot; up to 10MB</span>
            </div>
        </form>

        @if ($errors->has('file') || $errors->has('description'))
            <div class="px-6 pt-4 text-xs text-red-600">{{ $errors->first('file') ?: $errors->first('description') }}</div>
        @endif
    @endif

    <div class="divide-y divide-gray-100">
        @forelse ($plan->attachments as $attachment)
            <div class="px-6 py-4 flex items-center justify-between gap-4">
                <div>
                    <a href="{{ route('performance-plan-attachments.download', $attachment) }}" class="font-semibold text-sm text-[#7a1020] hover:underline">{{ $attachment->original_filename }}</a>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $attachment->humanSize() }} &middot; uploaded {{ $attachment->created_at->format('d M Y H:i') }}</p>
                    @if ($attachment->description)
                        <p class="text-xs text-gray-600 mt-1">{{ $attachment->description }}</p>
                    @endif
                </div>
                @if (! $readOnly)
                    <form action="{{ route('employee.performance.plan.attachments.destroy', $attachment) }}" method="POST" onsubmit="return confirm('Remove this attachment?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 text-[11px] font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">Remove</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="px-6 py-8 text-center text-sm text-gray-400">No supporting evidence uploaded yet.</div>
        @endforelse
    </div>
</div>
