<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Training\TrainingParticipant;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $employee = Employee::where('user_id', auth()->id())->firstOrFail();

        $baseQuery = TrainingParticipant::query()
            ->where('employee_id', $employee->id)
            ->when($request->filled('completion_status'), fn ($q) =>
                $q->where('completion_status', $request->completion_status)
            );

        $stats = [
            'total'       => (clone $baseQuery)->count(),
            'completed'   => (clone $baseQuery)->where('completion_status', 'completed')->count(),
            'ongoing'     => (clone $baseQuery)->where('completion_status', 'ongoing')->count(),
            'not_started' => (clone $baseQuery)->where('completion_status', 'not_started')->count(),
            'total_hours' => (clone $baseQuery)
                ->join('trainings', 'trainings.id', '=', 'training_participants.training_id')
                ->sum('trainings.hours'),
        ];

        $participants = (clone $baseQuery)
            ->with(['training.category', 'training.provider'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('employee.trainings.index', compact('participants', 'stats', 'employee'));
    }

    public function updateCompletionStatus(Request $request, TrainingParticipant $participant)
    {
        // Ownership check — an employee may only update their own record.
        $employee = Employee::where('user_id', auth()->id())->firstOrFail();

        abort_unless($participant->employee_id === $employee->id, 403);

        $validated = $request->validate([
            'completion_status' => 'required|in:completed,ongoing,not_started',
        ]);

        $participant->update([
            'completion_status' => $validated['completion_status'],
        ]);

        return back()->with('success', 'Training status updated.');
    }
}