<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Competency;
use App\Models\CompetencyAssessment;
use App\Models\CompetencyProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use Barryvdh\DomPDF\Facade\Pdf;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $data = $this->buildDashboardData();
        return view('manager.dashboard', $data);
    }

    public function exportPdf()
    {
        $data = $this->buildDashboardData();
        $pdf  = Pdf::loadView('manager.dashboard_pdf', $data)
                   ->setPaper('a4', 'portrait');

        return $pdf->download('manager-dashboard-' . now()->format('Y-m-d') . '.pdf');
    }

    public function home()
    {
        return view('manager.home', ['user' => Auth::user()]);
    }

    public function about()
    {
        return view('manager.about');
    }

    // ── Shared data builder ───────────────────────────────────────────────────

    protected function buildDashboardData(): array
    {
        $user = Auth::user();

        // ── Base data ─────────────────────────────────────────────────────────
        $employees = Employee::where('manager_id', $user->id)
            ->with('department')
            ->get();

        $employeeIds  = $employees->pluck('id');
        $teamCount    = $employees->count();

        $competencyCount = Competency::count();

        $assessments = CompetencyAssessment::whereIn('employee_id', $employeeIds)
            ->with('competency')
            ->get();

        $avgScore = $assessments->avg('assessment_score')
            ? round($assessments->avg('assessment_score'), 1)
            : null;

        $assessedCount   = $assessments->pluck('employee_id')->unique()->count();
        $unassessedCount = $teamCount - $assessedCount;

        // ── Load competency profiles keyed by job_grade ───────────────────────
        // CompetencyProfile stores: job_grade, competency_id, required_score
        // We build a lookup: $profiles[job_grade][competency_id] = required_score
        // FIX: cast job_grade to STRING on both sides to avoid int/string mismatch
        $allProfiles = CompetencyProfile::all();
        $profiles = $allProfiles
            ->groupBy(fn($row) => (string) $row->job_grade)
            ->map(fn($rows) => $rows->pluck('required_score', 'competency_id')
                ->map(fn($score) => (int) $score)
            );

        // ── Helper: get required score for an employee + competency ───────────
        $getRequired = function (Employee $emp, int $competencyId) use ($profiles): ?int {
            $val = $profiles[(string) $emp->job_grade][$competencyId] ?? null;
            return $val !== null ? (int) $val : null;
        };

        // ── Recent activity ───────────────────────────────────────────────────
        $recentActivity = CompetencyAssessment::whereIn('employee_id', $employeeIds)
            ->with(['employee', 'competency'])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        // ── Gap summary per employee ──────────────────────────────────────────
        $employeeGaps = $employees->map(function ($emp) use ($assessments, $getRequired) {
            $empAssessments = $assessments->where('employee_id', $emp->id);
            $assessed       = $empAssessments->count();
            $avg            = $assessed
                ? round($empAssessments->avg('assessment_score'), 1)
                : null;

            $gaps = $empAssessments->filter(function ($a) use ($emp, $getRequired) {
                $required = $getRequired($emp, $a->competency_id);
                return $required !== null && (int) $a->assessment_score < $required;
            })->count();

            return [
                'employee'   => $emp,
                'assessed'   => $assessed,
                'avg_score'  => $avg,
                'gap_count'  => $gaps,
               'report_url' => route('manager.assessments.report', $emp),
                'assess_url' => route('manager.assessments.edit', $emp),
            ];
        });

        $search = request('search');
        if ($search) {
            $employeeGaps = $employeeGaps->filter(function ($row) use ($search) {
                $name = strtolower($row['employee']->full_name ?? '');
                $dept = strtolower($row['employee']->department->name ?? '');
                $term = strtolower($search);
                return str_contains($name, $term) || str_contains($dept, $term);
            })->values();
        }

        // ── Completion rate ───────────────────────────────────────────────────
        $totalPossibleAssessments = $teamCount * $competencyCount;
        $distinctPairs = $assessments
            ->groupBy(fn($a) => $a->employee_id . '-' . $a->competency_id)
            ->count();
        $completionRate = $totalPossibleAssessments > 0
            ? min(100, round(($distinctPairs / $totalPossibleAssessments) * 100))
            : 0;

        // ── Overdue count ─────────────────────────────────────────────────────
        $overdueThreshold = now()->subDays(90);
        $overdueCount = $employees->filter(function ($emp) use ($assessments, $overdueThreshold) {
            $last = $assessments->where('employee_id', $emp->id)->sortByDesc('updated_at')->first();
            return is_null($last) || $last->updated_at->lt($overdueThreshold);
        })->count();

        // ── Score trend (last 6 months) ───────────────────────────────────────
        $sixMonthsAgo = now()->subMonths(6)->startOfMonth();
        $scoreTrend   = $assessments
            ->filter(fn($a) => $a->created_at->gte($sixMonthsAgo))
            ->groupBy(fn($a) => $a->created_at->format('Y-m'))
            ->sortKeys()
            ->map(fn($g) => [
                'label' => $g->first()->created_at->format('M'),
                'avg'   => round($g->avg('assessment_score'), 1),
            ])
            ->values();

        // ── Department comparison ─────────────────────────────────────────────
        $departmentComparison = $employees
            ->groupBy(fn($emp) => $emp->department->name ?? 'Unknown')
            ->map(function ($deptEmployees, $deptName) use ($assessments) {
                $ids             = $deptEmployees->pluck('id')->toArray();
                $deptAssessments = $assessments->whereIn('employee_id', $ids);
                $avg             = $deptAssessments->count()
                    ? round($deptAssessments->avg('assessment_score'), 1)
                    : null;
                return [
                    'department' => $deptName,
                    'count'      => $deptEmployees->count(),
                    'avg'        => $avg,
                ];
            })
            ->sortByDesc('avg')
            ->values();

        // ── Individual vs Team Average ────────────────────────────────────────
        $individualVsTeam = $employees->map(function ($emp) use ($assessments, $getRequired) {
            $empAssessments = $assessments->where('employee_id', $emp->id);
            $avg = $empAssessments->count()
                ? round($empAssessments->avg('assessment_score'), 1)
                : null;

            $status = 'No Data';
            if ($avg !== null) {
                $hasGap = $empAssessments->contains(function ($a) use ($emp, $getRequired) {
                    $required = $getRequired($emp, $a->competency_id);
                    return $required !== null && (int) $a->assessment_score < $required;
                });
                $status = $hasGap ? 'Needs Training' : 'On Track';
            }

            return [
                'name'      => $emp->full_name,
                'avg_score' => $avg,
                'emp_id'    => $emp->id,
                'status'    => $status,
            ];
        })->sortBy('avg_score')->values();

        // ── At-Risk Employees ─────────────────────────────────────────────────
        $atRiskEmployees = $employees->map(function ($emp) use ($assessments) {
            $scores = $assessments
                ->where('employee_id', $emp->id)
                ->sortBy('created_at')
                ->pluck('assessment_score')
                ->map(fn($s) => (int) $s)
                ->values();

            if ($scores->count() < 3) {
                return null;
            }

            $chunk   = (int) ceil($scores->count() / 3);
            $windows = $scores->chunk($chunk)->map(fn($c) => round($c->avg(), 2))->values();

            $declining = $windows->count() >= 3
                && $windows[1] < $windows[0]
                && $windows[2] < $windows[1];

            if (! $declining) {
                return null;
            }

            return [
                'name'          => $emp->full_name,
                'latest_score'  => $scores->last(),
                'trend'         => round($windows->last() - $windows->first(), 2),
                'recent_scores' => $scores->slice(-5)->values()->toArray(),
            ];
        })->filter()->values();

        // ── Training Gap Count + Weakest Competencies (per-grade required) ────
        // A gap = assessment_score < required_score for that employee's grade
        $trainingGapCount    = 0;
        $competencyGapTotals = [];

        foreach ($employees as $emp) {
            $empAssessments = $assessments->where('employee_id', $emp->id);
            foreach ($empAssessments as $a) {
                $required = $getRequired($emp, $a->competency_id);
                if ($required === null) continue;

                if ((int) $a->assessment_score < $required) {
                    $trainingGapCount++;

                    $cid  = $a->competency_id;
                    $name = $a->competency->sub_competency ?? $a->competency->name ?? 'Unknown';
                    if (!isset($competencyGapTotals[$cid])) {
                        $competencyGapTotals[$cid] = ['name' => $name, 'total' => 0, 'count' => 0];
                    }
                    $competencyGapTotals[$cid]['total'] += $a->assessment_score;
                    $competencyGapTotals[$cid]['count']++;
                }
            }
        }

        $weakestCompetencies = collect($competencyGapTotals)
            ->map(fn($c) => [
                'name' => $c['name'],
                'avg'  => round($c['total'] / $c['count'], 1),
            ])
            ->sortBy('avg')
            ->take(5)
            ->values();

        // ── trainingThreshold is now per-grade — pass a label for display ─────
        $trainingThreshold = 'Per grade profile';

        return compact(
            'user',
            'teamCount',
            'competencyCount',
            'avgScore',
            'assessedCount',
            'unassessedCount',
            'recentActivity',
            'employeeGaps',
            'completionRate',
            'overdueCount',
            'scoreTrend',
            'trainingThreshold',
            'departmentComparison',
            'individualVsTeam',
            'atRiskEmployees',
            'trainingGapCount',
            'weakestCompetencies',
            'totalPossibleAssessments',
        );
    }
}