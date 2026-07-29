<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ProbationExport;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Probation;
use App\Models\Subsidiary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ProbationController extends Controller
{
    public function index(Request $request)
    {
        $query = Probation::with(['employee.subsidiary', 'employee.department'])->latest();

        if ($request->filled('status')) {
            if ($request->status === 'closed') {
                $query->where('status', Probation::STATUS_CLOSED);
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('subsidiary_id')) {
            $query->whereHas('employee', fn ($q) => $q->where('subsidiary_id', $request->subsidiary_id));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%");
            });
        }

        $probations = $query->paginate(20)->withQueryString();

        $subsidiaries = Subsidiary::orderBy('name')->get(['id', 'name']);

        return view('admin.probations.index', compact('probations', 'subsidiaries'));
    }

    public function create()
    {
        $employees = Employee::orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_id', 'hire_date']);

        return view('admin.probations.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $probation = Probation::create([
            ...$validated,
            'status' => Probation::STATUS_ACTIVE,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.probations.show', $probation)
            ->with('success', 'Probation record created.');
    }

    public function show(Probation $probation)
    {
        $probation->load([
            'employee.subsidiary', 'employee.department', 'employee.manager',
            'managerSignedBy', 'decidedBy', 'createdBy', 'previousProbation', 'nextProbation',
        ]);

        $employeeProbations = Probation::where('employee_id', $probation->employee_id)
            ->latest()
            ->get();

        return view('admin.probations.show', compact('probation', 'employeeProbations'));
    }

    public function exportExcel(Probation $probation)
    {
        $probation->loadMissing(['employee.subsidiary', 'employee.department', 'employee.manager', 'decidedBy']);

        $fileName = Str::slug($probation->employee?->full_name ?? 'probation') . '_probation_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(new ProbationExport($probation), $fileName);
    }

    public function exportPdf(Probation $probation)
    {
        $probation->loadMissing(['employee.subsidiary', 'employee.department', 'employee.manager', 'decidedBy']);

        $pdf = Pdf::loadView('reports.probation-pdf', compact('probation'))->setPaper('a4', 'portrait');

        $fileName = Str::slug($probation->employee?->full_name ?? 'probation') . '_probation_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Deletes the cycle outright. If it was extended into a later cycle,
     * that cycle's previous_probation_id just nulls out (FK is nullOnDelete)
     * rather than being deleted itself — only this one record is removed.
     */
    public function destroy(Probation $probation)
    {
        $probation->delete();

        return redirect()
            ->route('admin.probations.index')
            ->with('success', 'Probation record deleted.');
    }

    /**
     * The single admin decision step (standing in for Business Head, HR,
     * and Group HR sign-off — this app has no separate logins for them).
     * PRB-03: the outcome is always the one the Decision Matrix derives
     * from total_score; admin cannot pick a different one. Admin's only
     * input here is a comment and the approver's name — never the
     * assessment results themselves (those stay exactly as the manager
     * and employee submitted them).
     */
    public function finalize(Request $request, Probation $probation)
    {
        abort_unless($probation->isPendingDecision(), 422, 'Both the manager evaluation and employee feedback must be submitted before a decision can be recorded.');

        $decision = Probation::computeDecision($probation->total_score ?? 0);

        $rules = [
            'approved_by_name' => 'required|string|max:255',
            'decision_notes' => 'nullable|string',
        ];

        if ($decision === Probation::DECISION_EXTENDED) {
            $rules['new_end_date'] = 'required|date|after:today';
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($probation, $decision, $validated) {
            $probation->update([
                'status' => Probation::STATUS_CLOSED,
                'decision' => $decision,
                'approved_by_name' => $validated['approved_by_name'],
                'decision_notes' => $validated['decision_notes'] ?? null,
                'decided_by' => Auth::id(),
                'decided_at' => now(),
            ]);

            if ($decision === Probation::DECISION_EXTENDED) {
                Probation::create([
                    'employee_id' => $probation->employee_id,
                    'previous_probation_id' => $probation->id,
                    'start_date' => $probation->end_date,
                    'end_date' => $validated['new_end_date'],
                    'status' => Probation::STATUS_ACTIVE,
                    'created_by' => Auth::id(),
                ]);
            }
        });

        return redirect()
            ->route('admin.probations.show', $probation)
            ->with('success', 'Decision recorded.'.($decision === Probation::DECISION_EXTENDED ? ' A new review cycle has been started.' : ''));
    }
}
