<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Training\Training;
use App\Models\TrainingReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\TrainingReportExport;
use Maatwebsite\Excel\Facades\Excel;

class TrainingReportController extends Controller
{
    // ── Index ──────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $employees = Employee::with('department.company.subsidiary')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $baseQuery = TrainingReport::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($q) use ($search) {
                    $q->where('participant_name', 'like', "%{$search}%")
                      ->orWhere('subsidiary',      'like', "%{$search}%")
                      ->orWhere('department',       'like', "%{$search}%")
                      ->orWhereHas('training', fn($t) =>
                            $t->where('training_title', 'like', "%{$search}%")
                      );
                });
            });

        // ── Per-participant summary, for the overview cards ──
        // Not filtered by the selected employee itself, so the
        // overview always shows every participant who has a report.
        $employeeStats = (clone $baseQuery)
            ->with('signature')
            ->get()
            ->groupBy('participant_name')
            ->map(fn ($reports) => (object) [
                'total'  => $reports->count(),
                'signed' => $reports->filter(fn ($r) => $r->signature)->count(),
            ]);

        $selectedName = $request->filled('employee') ? $request->employee : null;

        $statsQuery = (clone $baseQuery)->when($selectedName, fn ($q) =>
            $q->where('participant_name', $selectedName)
        );

        $stats = [
            'total_reports'    => (clone $statsQuery)->count(),
            'signed'           => (clone $statsQuery)->whereHas('signature')->count(),
            'pending'          => (clone $statsQuery)->whereDoesntHave('signature')->count(),
            'unique_employees' => (clone $statsQuery)->distinct('participant_name')->count('participant_name'),
        ];

        $reports = null;

        if ($selectedName) {
            $reports = (clone $baseQuery)
                ->where('participant_name', $selectedName)
                ->with(['training', 'signature'])
                ->latest()
                ->paginate(20)
                ->withQueryString();
        }

        return view('admin.training-reports.index', compact(
            'reports', 'employees', 'stats', 'employeeStats', 'selectedName'
        ));
    }

    // ── Create ─────────────────────────────────────────────────────────────

    public function create()
    {
        $trainings = Training::orderBy('training_title')->get();
        $employees = Employee::with('department.company.subsidiary')
                        ->orderBy('last_name')
                        ->orderBy('first_name')
                        ->get();

        return view('admin.training-reports.create', compact('trainings', 'employees'));
    }

    // ── Store ──────────────────────────────────────────────────────────────

    /**
     * Create one TrainingReport per selected employee. Each report gets the
     * same training, lessons, actions, support requests, and signature —
     * only participant_name / subsidiary / department differ, and those are
     * derived from the employee record rather than typed in the form.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->storeRules());

        DB::transaction(function () use ($validated) {
            $employees = Employee::with('department.company.subsidiary')
                ->whereIn('id', $validated['employee_ids'])
                ->get();

            foreach ($employees as $employee) {
                $report = TrainingReport::create([
                    'training_id'      => $validated['training_id'],
                    'participant_name' => trim($employee->first_name . ' ' . $employee->last_name),
                    'subsidiary'       => $employee->department?->company?->subsidiary?->name,
                    'department'       => $employee->department?->name,
                ]);

                $this->syncReportChildren($report, $validated);
            }
        });

        $count = count($validated['employee_ids']);

        return redirect()
            ->route('admin.training-reports.index')
            ->with('success', $count > 1
                ? "Training reports submitted for {$count} employees."
                : 'Training report submitted successfully.');
    }

    // ── Export ─────────────────────────────────────────────────────────────

    public function export(Request $request)
    {
        $employee = $request->input('employee');

        $filename = $employee
            ? 'training-reports-' . str($employee)->slug() . '-' . now()->format('Y-m-d') . '.xlsx'
            : 'training-reports-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(
            new TrainingReportExport(
                search:   $request->input('search'),
                employee: $employee,
            ),
            $filename
        );
    }

    // ── Show ───────────────────────────────────────────────────────────────

    public function show(TrainingReport $trainingReport)
    {
        $trainingReport->load(['training', 'lessons', 'actions', 'supportRequests', 'signature']);

        return view('admin.training-reports.show', compact('trainingReport'));
    }

    // ── Edit ───────────────────────────────────────────────────────────────

    public function edit(TrainingReport $trainingReport)
    {
        $trainingReport->load(['training', 'lessons', 'actions', 'supportRequests', 'signature']);

        $trainings = Training::orderBy('training_title')->get();
        $employees = Employee::with('department.company.subsidiary')
                        ->orderBy('last_name')
                        ->orderBy('first_name')
                        ->get();

        return view('admin.training-reports.edit', compact('trainingReport', 'trainings', 'employees'));
    }

    // ── Update ─────────────────────────────────────────────────────────────

    /**
     * Editing always applies to a single, already-created report, so this
     * keeps the original participant_name / subsidiary / department fields
     * rather than the multi-employee flow used by store().
     */
    public function update(Request $request, TrainingReport $trainingReport)
    {
        $validated = $request->validate($this->updateRules());

        DB::transaction(function () use ($validated, $trainingReport) {
            $trainingReport->update([
                'training_id'      => $validated['training_id'],
                'participant_name' => $validated['participant_name'],
                'subsidiary'       => $validated['subsidiary'] ?? null,
                'department'       => $validated['department']  ?? null,
            ]);

            $trainingReport->lessons()->delete();
            $trainingReport->actions()->delete();
            $trainingReport->supportRequests()->delete();

            $this->syncReportChildren($trainingReport, $validated);

            if (blank($validated['signature_name'] ?? null) && blank($validated['signed_date'] ?? null)) {
                $trainingReport->signature()->delete();
            }
        });

        return redirect()
            ->route('admin.training-reports.index')
            ->with('success', 'Training report updated successfully.');
    }

    // ── Destroy ────────────────────────────────────────────────────────────

    public function destroy(TrainingReport $trainingReport)
    {
        $trainingReport->delete();

        return redirect()
            ->route('admin.training-reports.index')
            ->with('success', 'Training report deleted.');
    }

    // ── JSON Endpoints ─────────────────────────────────────────────────────

    public function trainingDetails(Training $training)
    {
        $training->load('provider');

        return response()->json([
            'training_program' => $training->training_title,
            'facilitator'      => $training->provider?->name ?? '',
            'training_date'    => $training->training_date?->format('Y-m-d'),
            'training_place'   => $training->training_place ?? '',
        ]);
    }

    public function employeeDetails(Employee $employee)
    {
        $employee->load('department.company.subsidiary');

        return response()->json([
            'participant_name' => $employee->first_name . ' ' . $employee->last_name,
            'subsidiary'       => $employee->department?->company?->subsidiary?->name ?? '',
            'department'       => $employee->department?->name ?? '',
        ]);
    }

    // ── Shared Helpers ─────────────────────────────────────────────────────

    /**
     * Create the lessons / actions / support / signature rows for a report
     * from already-validated data. Assumes any existing child rows have
     * already been cleared by the caller (update() clears them; store()
     * only ever calls this against a freshly created report).
     */
    private function syncReportChildren(TrainingReport $report, array $validated): void
    {
        foreach (($validated['lessons'] ?? []) as $i => $lesson) {
            if (filled($lesson)) {
                $report->lessons()->create(['sort_order' => $i + 1, 'lesson' => $lesson]);
            }
        }

        foreach (($validated['actions'] ?? []) as $i => $action) {
            if (filled($action)) {
                $report->actions()->create(['sort_order' => $i + 1, 'action' => $action]);
            }
        }

        foreach (($validated['support'] ?? []) as $i => $support) {
            if (filled($support)) {
                $report->supportRequests()->create(['sort_order' => $i + 1, 'support_needed' => $support]);
            }
        }

        if (filled($validated['signature_name'] ?? null) || filled($validated['signed_date'] ?? null)) {
            $report->signature()->updateOrCreate(
                ['training_report_id' => $report->id],
                [
                    'signature_name' => $validated['signature_name'] ?? null,
                    'signed_date'    => $validated['signed_date'] ?? null,
                ]
            );
        }
    }

    // ── Validation Rules ───────────────────────────────────────────────────

    /**
     * Store: one or more employees are selected; participant_name /
     * subsidiary / department are derived server-side per employee.
     */
    private function storeRules(): array
    {
        $rules = [
            'training_id'    => 'required|exists:trainings,id',
            'employee_ids'   => 'required|array|min:1',
            'employee_ids.*' => 'integer|exists:employees,id|distinct',
            'signature_name' => 'nullable|string|max:255',
            'signed_date'    => 'nullable|date',
        ];

        return $rules + $this->lessonsActionsSupportRules();
    }

    /**
     * Update: single existing report, edited directly.
     */
    private function updateRules(): array
    {
        $rules = [
            'training_id'      => 'required|exists:trainings,id',
            'participant_name' => 'required|string|max:255',
            'subsidiary'       => 'nullable|string|max:255',
            'department'       => 'nullable|string|max:255',
            'signature_name'   => 'nullable|string|max:255',
            'signed_date'      => 'nullable|date',
        ];

        return $rules + $this->lessonsActionsSupportRules();
    }

    /**
     * Shared lessons / actions / support validation for both create and edit.
     *
     * Admins are allowed to submit reports without filling in
     * lessons / actions / support; non-admins must fill at least
     * the first 3 entries of each, as before.
     */
    private function lessonsActionsSupportRules(): array
    {
        // TODO: adjust this check to match your app's actual admin/role logic
        $isAdmin = auth()->user()?->isAdmin() ?? false;

        if ($isAdmin) {
            return [
                'lessons'   => 'nullable|array|size:5',
                'lessons.*' => 'nullable|string|max:1000',

                'actions'   => 'nullable|array|size:5',
                'actions.*' => 'nullable|string|max:1000',

                'support'   => 'nullable|array|size:5',
                'support.*' => 'nullable|string|max:1000',
            ];
        }

        return [
            'lessons'   => 'required|array|size:5',
            'lessons.0' => 'required|string|max:1000',
            'lessons.1' => 'required|string|max:1000',
            'lessons.2' => 'required|string|max:1000',
            'lessons.*' => 'nullable|string|max:1000',

            'actions'   => 'required|array|size:5',
            'actions.0' => 'required|string|max:1000',
            'actions.1' => 'required|string|max:1000',
            'actions.2' => 'required|string|max:1000',
            'actions.*' => 'nullable|string|max:1000',

            'support'   => 'required|array|size:5',
            'support.0' => 'required|string|max:1000',
            'support.1' => 'required|string|max:1000',
            'support.2' => 'required|string|max:1000',
            'support.*' => 'nullable|string|max:1000',
        ];
    }
}