<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\TrainingReport;
use Illuminate\Http\Request;

class TrainingReportController extends Controller
{
    public function index(Request $request)
    {
        $manager = auth()->user();

        $teamMembers = $manager->managedEmployees()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        // Map participant_name -> employee, since TrainingReport has no employee_id FK.
        $nameToEmployee = $teamMembers->keyBy(fn ($e) => trim($e->first_name . ' ' . $e->last_name));
        $teamNames = $nameToEmployee->keys();

        $baseQuery = TrainingReport::query()
            ->whereIn('participant_name', $teamNames->isEmpty() ? [''] : $teamNames)
            ->when($request->filled('signature_status'), fn ($q) =>
                $request->signature_status === 'signed'
                    ? $q->whereHas('signature')
                    : $q->whereDoesntHave('signature')
            );

        // ── Per-employee summary, for the overview cards ──
        // Not filtered by the selected employee itself, so the
        // overview always shows every team member.
        $employeeStats = TrainingReport::query()
            ->whereIn('participant_name', $teamNames->isEmpty() ? [''] : $teamNames)
            ->when($request->filled('signature_status'), fn ($q) =>
                $request->signature_status === 'signed'
                    ? $q->whereHas('signature')
                    : $q->whereDoesntHave('signature')
            )
            ->withCount('signature as signed_count') // 0/1 per report, but withCount on a hasOne works as an existence flag
            ->get()
            ->groupBy('participant_name')
            ->map(fn ($reports) => (object) [
                'total'  => $reports->count(),
                'signed' => $reports->filter(fn ($r) => $r->signature()->exists())->count(),
            ]);

        $selectedEmployeeId = $request->filled('employee') ? (int) $request->employee : null;
        $selectedEmployee   = $selectedEmployeeId ? $teamMembers->firstWhere('id', $selectedEmployeeId) : null;

        $statsQuery = (clone $baseQuery)->when($selectedEmployee, fn ($q) =>
            $q->where('participant_name', trim($selectedEmployee->first_name . ' ' . $selectedEmployee->last_name))
        );

        $stats = [
            'total_reports'    => (clone $statsQuery)->count(),
            'signed'           => (clone $statsQuery)->whereHas('signature')->count(),
            'pending'          => (clone $statsQuery)->whereDoesntHave('signature')->count(),
            'unique_employees' => (clone $statsQuery)->distinct('participant_name')->count('participant_name'),
        ];

        $reports = null;

        if ($selectedEmployee) {
            $reports = (clone $baseQuery)
                ->where('participant_name', trim($selectedEmployee->first_name . ' ' . $selectedEmployee->last_name))
                ->with(['training', 'signature'])
                ->latest()
                ->paginate(20)
                ->withQueryString();
        }

        return view('manager.trainings-reports.index', compact(
            'reports', 'teamMembers', 'stats', 'employeeStats', 'selectedEmployee'
        ));
    }

    public function show(TrainingReport $trainingReport)
    {
        $teamNames = auth()->user()->managedEmployees()
            ->get()
            ->map(fn ($e) => trim($e->first_name . ' ' . $e->last_name));

        abort_unless($teamNames->contains($trainingReport->participant_name), 403);

        $trainingReport->load(['training', 'lessons', 'actions', 'supportRequests', 'signature']);

        return view('manager.trainings-reports.show', compact('trainingReport'));
    }
}