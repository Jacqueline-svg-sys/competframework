<?php

namespace App\Http\Controllers\Admin;

use App\Exports\CriticalRolesExport;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CriticalityDimension;
use App\Models\CriticalRole;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Subsidiary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class CriticalRoleController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $roles = $this->applySearch(
            CriticalRole::with(['department', 'company', 'subsidiary', 'dimensionScores']),
            $search
        )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $scarcityDimensionId = CriticalityDimension::where('is_scarcity_dimension', true)->value('id');

        return view('admin.critical-roles.index', compact('roles', 'search', 'scarcityDimensionId'));
    }

    public function create()
    {
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $jobTitles = $this->jobTitleOptions();
        $dimensions = CriticalityDimension::with('levels')->orderBy('id')->get();
        $jobGrades = collect();

        return view('admin.critical-roles.create', compact('subsidiaries', 'jobTitles', 'dimensions', 'jobGrades'));
    }

    public function store(Request $request)
    {
        [$roleData, $scores] = $this->validateRole($request);

        $role = CriticalRole::create($roleData);
        $this->syncDimensionScores($role, $scores);

        return redirect()
            ->route('admin.critical-roles.index')
            ->with('success', 'Critical role created successfully.');
    }

    public function edit(CriticalRole $critical_role)
    {
        $critical_role->load('dimensionScores');

        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies = $critical_role->subsidiary_id
            ? Company::where('subsidiary_id', $critical_role->subsidiary_id)->orderBy('name')->get()
            : collect();
        $departments = $critical_role->company_id
            ? Department::where('company_id', $critical_role->company_id)->orderBy('name')->get()
            : collect();
        $jobTitlesQuery = Employee::whereNotNull('job_title')->where('job_title', '!=', '');

        if ($critical_role->department_id) {
            $jobTitlesQuery->where('department_id', $critical_role->department_id);
        } elseif ($critical_role->company_id) {
            $jobTitlesQuery->where('company_id', $critical_role->company_id);
        } elseif ($critical_role->subsidiary_id) {
            $jobTitlesQuery->where('subsidiary_id', $critical_role->subsidiary_id);
        }

        $jobTitles = $jobTitlesQuery->distinct()->orderBy('job_title')->pluck('job_title');
        $dimensions = CriticalityDimension::with('levels')->orderBy('id')->get();
        $existingScores = $critical_role->dimensionScores->pluck('score', 'criticality_dimension_id');
        $jobGrades = $this->jobGradesForTitle($critical_role);

        return view('admin.critical-roles.edit', [
            'role' => $critical_role,
            'subsidiaries' => $subsidiaries,
            'companies' => $companies,
            'departments' => $departments,
            'jobTitles' => $jobTitles,
            'jobGrades' => $jobGrades,
            'dimensions' => $dimensions,
            'existingScores' => $existingScores,
        ]);
    }

    public function update(Request $request, CriticalRole $critical_role)
    {
        [$roleData, $scores] = $this->validateRole($request, $critical_role->id);

        $critical_role->update($roleData);
        $this->syncDimensionScores($critical_role, $scores);

        return redirect()
            ->route('admin.critical-roles.index')
            ->with('success', 'Critical role updated successfully.');
    }

    public function destroy(CriticalRole $critical_role)
    {
        $critical_role->delete();

        return redirect()
            ->route('admin.critical-roles.index')
            ->with('success', 'Critical role deleted successfully.');
    }

    public function exportReport(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $roles = $this->applySearch(
            CriticalRole::with(['department', 'company', 'subsidiary', 'dimensionScores']),
            $search
        )
            ->orderByDesc('criticality_score')
            ->get();

        $scarcityDimensionId = CriticalityDimension::where('is_scarcity_dimension', true)->value('id');

        $pdf = Pdf::loadView('admin.critical-roles.report_pdf', compact('roles', 'search', 'scarcityDimensionId'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('critical_roles_report_' . now()->format('Y-m-d_His') . '.pdf');
    }

    public function exportReportExcel(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        return Excel::download(
            new CriticalRolesExport($search ?: null),
            'critical_roles_report_' . now()->format('Y-m-d_His') . '.xlsx'
        );
    }

    private function applySearch($query, string $search)
    {
        if ($search === '') {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('job_title', 'like', "%{$search}%")
                ->orWhere('job_grade', 'like', "%{$search}%")
                ->orWhereHas('department', fn ($q2) => $q2->where('name', 'like', "%{$search}%"))
                ->orWhereHas('company', fn ($q2) => $q2->where('name', 'like', "%{$search}%"))
                ->orWhereHas('subsidiary', fn ($q2) => $q2->where('name', 'like', "%{$search}%"));
        });
    }

    private function jobTitleOptions()
    {
        return Employee::whereNotNull('job_title')
            ->where('job_title', '!=', '')
            ->distinct()
            ->orderBy('job_title')
            ->pluck('job_title');
    }

    /**
     * Distinct job grades among employees holding this role's job title
     * (scoped to its org filters), so the edit form's Job Grade dropdown
     * still shows the saved value even if no employees currently match.
     */
    private function jobGradesForTitle(CriticalRole $role)
    {
        $query = Employee::where('job_title', $role->job_title)
            ->whereNotNull('job_grade')
            ->where('job_grade', '!=', '');

        if ($role->department_id) {
            $query->where('department_id', $role->department_id);
        } elseif ($role->company_id) {
            $query->where('company_id', $role->company_id);
        } elseif ($role->subsidiary_id) {
            $query->where('subsidiary_id', $role->subsidiary_id);
        }

        $jobGrades = $query->distinct()->orderBy('job_grade')->pluck('job_grade');

        if ($role->job_grade && ! $jobGrades->contains($role->job_grade)) {
            $jobGrades->push($role->job_grade);
        }

        return $jobGrades;
    }

    /**
     * @return array{0: array, 1: array<int, int>}
     */
    private function validateRole(Request $request, ?int $ignoreId = null): array
    {
        $dimensionIds = CriticalityDimension::pluck('id');
        $jobTitles = $this->jobTitleOptions();

        $rules = [
            'job_title' => ['required', 'string', 'max:255', Rule::in($jobTitles)],
            'subsidiary_id' => 'nullable|exists:subsidiaries,id',
            'company_id' => 'nullable|exists:companies,id',
            'department_id' => 'nullable|exists:departments,id',
            'job_grade' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'scores' => $dimensionIds->isEmpty() ? 'nullable|array' : 'required|array',
        ];

        foreach ($dimensionIds as $dimensionId) {
            $rules["scores.{$dimensionId}"] = 'required|integer|min:1|max:5';
        }

        $data = $request->validate($rules);
        $scores = $data['scores'] ?? [];

        $dimensions = CriticalityDimension::whereIn('id', $dimensionIds)->get()->keyBy('id');
        $weightedScore = 0;

        foreach ($scores as $dimensionId => $score) {
            $weight = (int) ($dimensions[$dimensionId]->weight ?? 0);
            $weightedScore += $score * ($weight / 100);
        }

        $roleData = collect($data)->except('scores')->toArray();
        $roleData['criticality_score'] = min(round($weightedScore, 2), 5);

        return [$roleData, $scores];
    }

    private function syncDimensionScores(CriticalRole $role, array $scores): void
    {
        foreach ($scores as $dimensionId => $score) {
            $role->dimensionScores()->updateOrCreate(
                ['criticality_dimension_id' => $dimensionId],
                ['score' => $score]
            );
        }
    }
}
