<?php

namespace App\Http\Controllers\Admin;

use App\Exports\EmployeesExport;
use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Models\CompetencyAssessment;
use App\Models\CompetencyProfile;
use App\Models\Department;
use App\Models\Company;
use App\Models\Subsidiary;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies    = Company::orderBy('name')->get();
        $departments  = Department::with('company')->orderBy('name')->get();
        $jobGrades    = Employee::whereNotNull('job_grade')
                            ->select('job_grade', 'subsidiary_id', 'company_id', 'department_id')
                            ->distinct()
                            ->orderBy('job_grade')
                            ->get();

        $employees = Employee::with(['department', 'company', 'subsidiary'])
            ->when($request->filled('subsidiary_id'), fn($q) => $q->where('subsidiary_id', $request->subsidiary_id))
            ->when($request->filled('company_id'),    fn($q) => $q->where('company_id',    $request->company_id))
            ->when($request->filled('department_id'), fn($q) => $q->where('department_id', $request->department_id))
            ->when($request->filled('job_grade'),     fn($q) => $q->where('job_grade',     $request->job_grade))
            ->get();

        $totalEmployees = $employees->count();

        $competencyData = DB::table('competency_profiles as cp')
            ->join('competencies as c', 'cp.competency_id', '=', 'c.id')
            ->join('employees as e', 'cp.job_grade', '=', 'e.job_grade')
            ->leftJoin('competency_assessments as ca', function ($join) {
                $join->on('ca.employee_id', '=', 'e.id')
                     ->on('ca.competency_id', '=', 'cp.competency_id');
            })
            ->when($request->filled('subsidiary_id'), fn($q) => $q->where('e.subsidiary_id', $request->subsidiary_id))
            ->when($request->filled('company_id'),    fn($q) => $q->where('e.company_id',    $request->company_id))
            ->when($request->filled('department_id'), fn($q) => $q->where('e.department_id', $request->department_id))
            ->when($request->filled('job_grade'),     fn($q) => $q->where('e.job_grade',     $request->job_grade))
            ->select(
                'c.sub_competency as competency',
                DB::raw('ROUND(AVG(cp.required_score), 2) as required_score'),
                DB::raw('ROUND(AVG(ca.assessment_score), 2) as actual_score'),
                DB::raw('ROUND(AVG(cp.required_score) - AVG(ca.assessment_score), 2) as gap')
            )
            ->groupBy('c.sub_competency')
            ->orderBy('c.sub_competency')
            ->get();

        $deptData = DB::table('employees as e')
            ->leftJoin('departments as d', 'e.department_id', '=', 'd.id')
            ->leftJoin('competency_profiles as cp', 'cp.job_grade', '=', 'e.job_grade')
            ->leftJoin('competency_assessments as ca', 'ca.employee_id', '=', 'e.id')
            ->when($request->filled('subsidiary_id'), fn($q) => $q->where('e.subsidiary_id', $request->subsidiary_id))
            ->when($request->filled('company_id'),    fn($q) => $q->where('e.company_id',    $request->company_id))
            ->when($request->filled('department_id'), fn($q) => $q->where('e.department_id', $request->department_id))
            ->when($request->filled('job_grade'),     fn($q) => $q->where('e.job_grade',     $request->job_grade))
            ->select(
                'd.name as department',
                DB::raw('ROUND(AVG(cp.required_score), 2) as avg_required'),
                DB::raw('ROUND(AVG(ca.assessment_score), 2) as avg_actual'),
                DB::raw('ROUND(AVG(cp.required_score) - AVG(ca.assessment_score), 2) as avg_gap')
            )
            ->whereNotNull('d.name')
            ->groupBy('d.name')
            ->orderBy('d.name')
            ->get();

        return view('admin.dashboard', compact(
            'subsidiaries', 'companies', 'departments', 'jobGrades',
            'totalEmployees', 'employees', 'competencyData', 'deptData'
        ));
    }

    public function export(Request $request)
    {
        $filters  = $request->only(['subsidiary_id', 'company_id', 'department_id', 'job_grade']);
        $filename = 'competency_assessment_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new EmployeesExport($filters), $filename);
    }

    public function exportPdf(Request $request)
    {
        $user    = Auth::user();
        $filters = $request->only(['subsidiary_id', 'company_id', 'department_id', 'job_grade']);

        // ── Employees ─────────────────────────────────────────────────────────
        $employees = Employee::with(['department', 'company', 'subsidiary'])
            ->when(!empty($filters['subsidiary_id']), fn($q) => $q->where('subsidiary_id', $filters['subsidiary_id']))
            ->when(!empty($filters['company_id']),    fn($q) => $q->where('company_id',    $filters['company_id']))
            ->when(!empty($filters['department_id']), fn($q) => $q->where('department_id', $filters['department_id']))
            ->when(!empty($filters['job_grade']),     fn($q) => $q->where('job_grade',     $filters['job_grade']))
            ->get();

        $totalEmployees = $employees->count();

        // ── Competency gap data ────────────────────────────────────────────────
        $competencyData = DB::table('competency_profiles as cp')
            ->join('competencies as c', 'cp.competency_id', '=', 'c.id')
            ->join('employees as e', 'cp.job_grade', '=', 'e.job_grade')
            ->leftJoin('competency_assessments as ca', function ($join) {
                $join->on('ca.employee_id', '=', 'e.id')
                     ->on('ca.competency_id', '=', 'cp.competency_id');
            })
            ->when(!empty($filters['subsidiary_id']), fn($q) => $q->where('e.subsidiary_id', $filters['subsidiary_id']))
            ->when(!empty($filters['company_id']),    fn($q) => $q->where('e.company_id',    $filters['company_id']))
            ->when(!empty($filters['department_id']), fn($q) => $q->where('e.department_id', $filters['department_id']))
            ->when(!empty($filters['job_grade']),     fn($q) => $q->where('e.job_grade',     $filters['job_grade']))
            ->select(
                'c.sub_competency as competency',
                DB::raw('ROUND(AVG(cp.required_score), 2) as required_score'),
                DB::raw('ROUND(AVG(ca.assessment_score), 2) as actual_score'),
                DB::raw('ROUND(AVG(cp.required_score) - AVG(ca.assessment_score), 2) as gap')
            )
            ->groupBy('c.sub_competency')
            ->orderBy('c.sub_competency')
            ->get();

        // ── Department performance data ────────────────────────────────────────
        $deptData = DB::table('employees as e')
            ->leftJoin('departments as d', 'e.department_id', '=', 'd.id')
            ->leftJoin('competency_profiles as cp', 'cp.job_grade', '=', 'e.job_grade')
            ->leftJoin('competency_assessments as ca', 'ca.employee_id', '=', 'e.id')
            ->when(!empty($filters['subsidiary_id']), fn($q) => $q->where('e.subsidiary_id', $filters['subsidiary_id']))
            ->when(!empty($filters['company_id']),    fn($q) => $q->where('e.company_id',    $filters['company_id']))
            ->when(!empty($filters['department_id']), fn($q) => $q->where('e.department_id', $filters['department_id']))
            ->when(!empty($filters['job_grade']),     fn($q) => $q->where('e.job_grade',     $filters['job_grade']))
            ->select(
                'd.name as department',
                DB::raw('ROUND(AVG(cp.required_score), 2) as avg_required'),
                DB::raw('ROUND(AVG(ca.assessment_score), 2) as avg_actual'),
                DB::raw('ROUND(AVG(cp.required_score) - AVG(ca.assessment_score), 2) as avg_gap')
            )
            ->whereNotNull('d.name')
            ->groupBy('d.name')
            ->orderByDesc('avg_actual')
            ->get();

        // ── Derived KPI values ────────────────────────────────────────────────
        $totalAssessments    = CompetencyAssessment::whereIn('employee_id', $employees->pluck('id'))->count();
        $overallAvgScore     = $totalAssessments > 0
            ? round(
                CompetencyAssessment::whereIn('employee_id', $employees->pluck('id'))->avg('assessment_score'),
                1
              )
            : null;
        $competenciesWithGaps = $competencyData->filter(fn($r) => $r->gap !== null && $r->gap > 0)->count();
        $deptsBelowRequired   = $deptData->filter(fn($d) => $d->avg_gap !== null && $d->avg_gap > 0)->count();

        $topGapRow      = $competencyData->filter(fn($r) => $r->gap !== null)->sortByDesc('gap')->first();
        $largestGap     = $topGapRow ? $topGapRow->gap : null;
        $largestGapName = $topGapRow ? $topGapRow->competency : null;

        // ── Filter labels for display ─────────────────────────────────────────
        $filterLabels = [
            'subsidiary' => !empty($filters['subsidiary_id'])
                ? (Subsidiary::find($filters['subsidiary_id'])?->name ?? 'All')
                : 'All',
            'company' => !empty($filters['company_id'])
                ? (Company::find($filters['company_id'])?->name ?? 'All')
                : 'All',
            'department' => !empty($filters['department_id'])
                ? (Department::find($filters['department_id'])?->name ?? 'All')
                : 'All',
            'job_grade' => !empty($filters['job_grade']) ? $filters['job_grade'] : 'All',
        ];

        // ── Report period ─────────────────────────────────────────────────────
        $month       = now()->month;
        $year        = now()->year;
        $quarter     = ceil($month / 3);
        $qStartMonth = ($quarter - 1) * 3 + 1;
        $qEndMonth   = $quarter * 3;
        $reportPeriod = 'Q' . $quarter . ' ' . $year . ' ('
            . \Carbon\Carbon::create($year, $qStartMonth, 1)->format('F')
            . ' – '
            . \Carbon\Carbon::create($year, $qEndMonth, 1)->format('F Y') . ')';

        $data = compact(
            'user', 'filters', 'filterLabels', 'reportPeriod',
            'employees', 'totalEmployees',
            'competencyData', 'deptData',
            'totalAssessments', 'overallAvgScore',
            'competenciesWithGaps', 'deptsBelowRequired',
            'largestGap', 'largestGapName'
        );

        $pdf = Pdf::loadView('admin.dashboard_pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download('admin-dashboard-' . now()->format('Y-m-d') . '.pdf');
    }
}