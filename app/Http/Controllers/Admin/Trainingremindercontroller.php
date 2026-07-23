<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training\Training;
use App\Models\User;
use App\Notifications\TrainingReportReminderNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class TrainingReminderController extends Controller
{
    /**
     * Send a training report/evaluation reminder to selected participants.
     * Called from the training show page participants tab.
     */
    public function send(Request $request, Training $training): RedirectResponse
    {
        $validated = $request->validate([
            'type'       => 'required|in:report,evaluation,both',
            'recipient'  => 'required|in:all,managers,employees,selected',
            'user_ids'   => 'required_if:recipient,selected|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $users = $this->resolveRecipients($training, $validated);

        if ($users->isEmpty()) {
            return back()
                ->with('error', 'No recipients found. Make sure participants have linked user accounts.')
                ->with('tab', 'participants'); // keep participants tab active
        }

        Notification::send($users, new TrainingReportReminderNotification(
            training: $training,
            type: $validated['type']
        ));

        return back()
            ->with('success', "Reminder sent to {$users->count()} participant(s) for \"{$training->training_title}\".")
            ->with('tab', 'participants');
    }

    /**
     * Resolve which users to notify based on the recipient filter.
     */
    private function resolveRecipients(Training $training, array $validated)
    {
        if ($validated['recipient'] === 'selected') {
            return User::whereIn('id', $validated['user_ids'])->get();
        }

        // Query fresh rather than relying on $training->participants being
        // preloaded — avoids silently returning an empty/incomplete set if
        // the relation wasn't eager-loaded upstream.
        $participantUserIds = $training->participants()
            ->whereHas('employee')
            ->with('employee')
            ->get()
            ->map(fn ($p) => $p->employee?->user_id)
            ->filter()
            ->unique()
            ->values();

        $query = User::whereIn('id', $participantUserIds);

        return match ($validated['recipient']) {
            'managers'  => $query->where('role', 'manager')->get(),
            'employees' => $query->where('role', 'employee')->get(),
            default     => $query->get(), // 'all'
        };
    }
}