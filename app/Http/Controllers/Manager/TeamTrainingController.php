<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Training\TrainingParticipant;
use Illuminate\Http\Request;

class TeamTrainingController extends Controller
{
    public function index(Request $request)
    {
        $manager = auth()->user();

        $teamMembers = $manager->managedEmployees()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $teamIds = $teamMembers->pluck('id');

        $baseQuery = TrainingParticipant::query()
            ->whereIn('employee_id', $teamIds)
            ->when($request->filled('completion_status'), fn ($q) =>
                $q->where('completion_status', $request->completion_status)
            );

        // ── Per-employee summary (used for the drill-down cards) ──
        // Not filtered by employee itself, so the overview always
        // shows every team member regardless of who is selected.
        $employeeStats = TrainingParticipant::query()
            ->whereIn('employee_id', $teamIds)
            ->when($request->filled('completion_status'), fn ($q) =>
                $q->where('completion_status', $request->completion_status)
            )
            ->join('trainings', 'trainings.id', '=', 'training_participants.training_id')
            ->selectRaw('employee_id, COUNT(*) as total, SUM(trainings.hours) as hours, SUM(completion_status = "completed") as completed')
            ->groupBy('employee_id')
            ->get()
            ->keyBy('employee_id');

        $selectedEmployeeId = $request->filled('employee') ? (int) $request->employee : null;

        // Overall stat cards (respect the employee filter when present)
        $statsQuery = (clone $baseQuery)->when($selectedEmployeeId, fn ($q) =>
            $q->where('employee_id', $selectedEmployeeId)
        );

        $stats = [
            'total_trainings'  => (clone $statsQuery)->count(),
            'completed'        => (clone $statsQuery)->where('completion_status', 'completed')->count(),
            'ongoing'          => (clone $statsQuery)->where('completion_status', 'ongoing')->count(),
            'not_started'      => (clone $statsQuery)->where('completion_status', 'not_started')->count(),
            'total_hours'      => (clone $statsQuery)
                ->join('trainings', 'trainings.id', '=', 'training_participants.training_id')
                ->sum('trainings.hours'),
            'unique_employees' => (clone $statsQuery)->distinct('employee_id')->count('employee_id'),
        ];

        $participants = null;
        $selectedEmployee = null;

        if ($selectedEmployeeId) {
            $selectedEmployee = $teamMembers->firstWhere('id', $selectedEmployeeId);

            $participants = (clone $baseQuery)
                ->where('employee_id', $selectedEmployeeId)
                ->with(['training.category', 'training.provider', 'employee'])
                ->latest()
                ->paginate(20)
                ->withQueryString();
        }

        return view('manager.team-trainings.index', compact(
            'participants', 'teamMembers', 'stats', 'employeeStats', 'selectedEmployee'
        ));
    }
}