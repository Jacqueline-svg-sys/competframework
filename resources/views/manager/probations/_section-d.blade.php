{{-- ── Section D: Employee Feedback — view only, manager cannot edit ── --}}
<div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
        <div>
            <h2 class="text-lg font-bold text-gray-900">Section D — Employee Feedback</h2>
            <p class="text-xs text-gray-400 mt-1">Completed by the employee. View only.</p>
        </div>
        @if ($probation->isEmployeeSubmitted())
            <span class="text-xs text-gray-500">Submitted {{ $probation->employee_submitted_at?->format('d M Y') }}</span>
        @else
            <span class="text-xs text-amber-600 font-semibold">Waiting for employee to submit</span>
        @endif
    </div>
    @if ($probation->isEmployeeSubmitted())
        <div class="p-6 space-y-4 text-sm">
            <div>
                <p class="font-semibold text-gray-700">HR orientation</p>
                <p class="text-gray-500 mt-1">{{ $probation->hr_orientation_comment }}</p>
            </div>
            <div>
                <p class="font-semibold text-gray-700">Departmental orientation</p>
                <p class="text-gray-500 mt-1">{{ $probation->dept_orientation_comment }}</p>
            </div>
            <div>
                <p class="font-semibold text-gray-700">Job description</p>
                <p class="text-gray-500 mt-1">{{ $probation->job_description_differs_comment }}</p>
            </div>
            <div>
                <p class="font-semibold text-gray-700">Proficiency</p>
                <p class="text-gray-500 mt-1">{{ $probation->additional_support_comment }}</p>
            </div>
        </div>
    @else
        <div class="p-6 text-sm text-gray-400">No feedback submitted yet.</div>
    @endif
</div>
