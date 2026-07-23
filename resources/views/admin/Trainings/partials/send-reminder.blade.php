{{-- resources/views/admin/trainings/partials/send-reminder.blade.php --}}
<div
    x-data="{ open: false, recipient: 'all' }"
    class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
>
    {{-- Header / toggle --}}
    <button
        type="button"
        @click="open = !open"
        class="w-full flex items-center justify-between p-6 text-left"
    >
        <div class="flex items-center gap-3">
            <div class="p-2 bg-amber-50 border border-amber-100 rounded-xl">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xs font-black uppercase tracking-widest text-gray-500">Send Reminder</h2>
                <p class="mt-0.5 text-xs text-gray-400">Notify participants to submit their report or evaluation.</p>
            </div>
        </div>
        <svg
            class="w-4 h-4 text-gray-400 transition-transform"
            :class="open ? 'rotate-180' : ''"
            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open" x-collapse class="border-t border-gray-100">
        <form action="{{ route('admin.trainings.reminders.send', $training) }}" method="POST" class="p-6 space-y-5">
            @csrf

            {{-- Reminder type --}}
            <div>
                <label class="block mb-2 text-xs font-black uppercase tracking-widest text-gray-500">Remind about</label>
                <div class="flex flex-wrap gap-2">
                    @foreach(['both' => 'Report & Evaluation', 'report' => 'Report only', 'evaluation' => 'Evaluation only'] as $value => $label)
                        <label class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 cursor-pointer has-[:checked]:border-[#8B0000] has-[:checked]:bg-[#8B0000]/5 has-[:checked]:text-[#8B0000] transition-all">
                            <input type="radio" name="type" value="{{ $value }}" {{ $value === 'both' ? 'checked' : '' }} class="accent-[#8B0000]">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Recipient scope --}}
            <div>
                <label class="block mb-2 text-xs font-black uppercase tracking-widest text-gray-500">Send to</label>
                <div class="flex flex-wrap gap-2">
                    @foreach(['all' => 'All participants', 'managers' => 'Managers only', 'employees' => 'Employees only', 'selected' => 'Choose specific people'] as $value => $label)
                        <label class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 cursor-pointer has-[:checked]:border-[#8B0000] has-[:checked]:bg-[#8B0000]/5 has-[:checked]:text-[#8B0000] transition-all">
                            <input type="radio" name="recipient" value="{{ $value }}" x-model="recipient" {{ $value === 'all' ? 'checked' : '' }} class="accent-[#8B0000]">
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Specific-people picker --}}
            <div x-show="recipient === 'selected'" x-collapse>
                @if($training->participants->isEmpty())
                    <p class="text-xs text-gray-400 italic">No participants on this training yet.</p>
                @else
                    <div class="max-h-56 overflow-y-auto border border-gray-100 rounded-xl divide-y divide-gray-50">
                        @foreach($training->participants as $participant)
                            @php $userId = $participant->employee?->user_id; @endphp
                            @if($userId)
                                <label class="flex items-center gap-3 p-3 hover:bg-gray-50 cursor-pointer transition-all">
                                    <input type="checkbox" name="user_ids[]" value="{{ $userId }}" class="w-4 h-4 rounded accent-[#8B0000]">
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $participant->employee->full_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $participant->employee->job_title ?? '—' }}</p>
                                    </div>
                                </label>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Send Reminder
                </button>
            </div>
        </form>
    </div>
</div>