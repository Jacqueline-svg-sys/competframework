<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Subsidiary;
use App\Models\Training\Training;
use App\Models\Training\TrainingParticipant;
use Illuminate\Http\Request;

class TrainingParticipantController extends Controller
{
    // ── Store (add selected participants) ────────────────────────────
    public function store(Request $request, Training $training)
    {
        $request->validate([
            'employee_ids'   => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['exists:employees,id'],
        ]);

        $added = 0;

        foreach ($request->employee_ids as $employeeId) {
            if ($training->participants()->where('employee_id', $employeeId)->exists()) {
                continue;
            }

            $employee = Employee::with('company')->find($employeeId);

            TrainingParticipant::create([
                'training_id'        => $training->id,
                'employee_id'        => $employeeId,
                'company_id'         => $employee->company_id,
                'subsidiary_id'      => $employee->company?->subsidiary_id,
                'department_id'      => $employee->department_id,
                'attendance_status'  => 'Nominated',
                'completion_status'  => 'Not Started',
                'certificate_issued' => false,
            ]);

            $added++;
        }

        return redirect()
            ->route('admin.trainings.show', $training)
            ->with('success', "$added participant(s) added successfully.");
    }

    // ── Add All From Subsidiary ───────────────────────────────────────
    public function addAllFromSubsidiary(Request $request, Training $training)
    {
        // GroupWide is a virtual option (not a DB row), so we add it manually to the allowed list
        $request->validate([
            'subsidiary_id' => ['required'],
        ]);

        $isGroupWide = in_array($request->subsidiary_id, ['GroupWide', 'groupwide', 'group_wide', 'all'], true);

        if (! $isGroupWide) {
            $request->validate([
                'subsidiary_id' => ['exists:subsidiaries,id'],
            ]);
        }

        $existingIds = $training->participants()->pluck('employee_id')->toArray();

        // Subsidiary is derived through the employee's company, not a direct
        // employee.subsidiary_id column (which is unreliable/empty for most records).
        $employeesQuery = Employee::whereNotIn('id', $existingIds)->with('company');

        if (! $isGroupWide) {
            $employeesQuery->whereHas('company', function ($q) use ($request) {
                $q->where('subsidiary_id', $request->subsidiary_id);
            });
        }
        // GroupWide: no subsidiary filter — pulls every employee across every subsidiary

        $employees = $employeesQuery->get();

        if ($employees->isEmpty()) {
            return redirect()
                ->route('admin.trainings.show', $training)
                ->with('success', $isGroupWide
                    ? 'All employees group-wide are already added.'
                    : 'All employees from this subsidiary are already added.');
        }

        foreach ($employees as $employee) {
            TrainingParticipant::create([
                'training_id'        => $training->id,
                'employee_id'        => $employee->id,
                'company_id'         => $employee->company_id,
                'subsidiary_id'      => $employee->company?->subsidiary_id,
                'department_id'      => $employee->department_id,
                'attendance_status'  => 'Nominated',
                'completion_status'  => 'Not Started',
                'certificate_issued' => false,
            ]);
        }

        $scopeLabel = $isGroupWide ? 'group-wide' : 'from the subsidiary';

        return redirect()
            ->route('admin.trainings.show', $training)
            ->with('success', "{$employees->count()} employee(s) {$scopeLabel} added successfully.");
    }

    // ── Add All From User Category ────────────────────────────────────
    public function addAllFromUdemyGroup(Request $request, Training $training)
    {
        // All_Groups is a virtual option (not a DB value), so we add it manually to the allowed list
        $validGroups = array_merge(array_keys(Employee::USER_CATEGORIES), ['All_Groups']);

        $request->validate([
            'user_category' => ['required', 'in:' . implode(',', $validGroups)],
        ]);

        $existingIds = $training->participants()->pluck('employee_id')->toArray();

        $query = Employee::whereNotIn('id', $existingIds)->with('company');

        $group = $request->user_category;

        if ($group === 'All_Groups') {
            // Add all employees in active user categories
            $query->whereIn('user_category', Employee::USER_CATEGORY_ACTIVE);
        } elseif ($group === 'NA') {
            // NA includes employees with null user_category too
            $query->where(function ($q) {
                $q->where('user_category', 'NA')->orWhereNull('user_category');
            });
        } else {
            $query->where('user_category', $group);
        }

        $employees = $query->get();

        if ($employees->isEmpty()) {
            return redirect()
                ->route('admin.trainings.show', $training)
                ->with('success', 'All employees in this category are already added.');
        }

        foreach ($employees as $employee) {
            TrainingParticipant::create([
                'training_id'        => $training->id,
                'employee_id'        => $employee->id,
                'company_id'         => $employee->company_id,
                'subsidiary_id'      => $employee->company?->subsidiary_id,
                'department_id'      => $employee->department_id,
                'attendance_status'  => 'Nominated',
                'completion_status'  => 'Not Started',
                'certificate_issued' => false,
            ]);
        }

        $groupLabel = $group === 'All_Groups'
            ? 'All User Categories'
            : (Employee::USER_CATEGORIES[$group] ?? $group);

        return redirect()
            ->route('admin.trainings.show', $training)
            ->with('success', "{$employees->count()} employee(s) from {$groupLabel} added successfully.");
    }

    // ── Update ───────────────────────────────────────────────────────
    public function update(Request $request, Training $training, TrainingParticipant $participant)
    {
        $request->validate([
            'company_id'         => ['nullable', 'exists:companies,id'],
            'subsidiary_id'      => ['nullable', 'exists:subsidiaries,id'],
            'department_id'      => ['nullable', 'exists:departments,id'],
            'attendance_status'  => ['required', 'in:Nominated,Confirmed,Attended,Absent'],
            'completion_status'  => ['required', 'in:Not Started,In Progress,Completed,Failed'],
            'certificate_issued' => ['boolean'],
        ]);

        $participant->update([
            'company_id'         => $request->company_id,
            'subsidiary_id'      => $request->subsidiary_id,
            'department_id'      => $request->department_id,
            'attendance_status'  => $request->attendance_status,
            'completion_status'  => $request->completion_status,
            'certificate_issued' => $request->boolean('certificate_issued'),
        ]);

        return redirect()
            ->route('admin.trainings.show', $training)
            ->with('success', 'Participant updated successfully.');
    }

    // ── Destroy ──────────────────────────────────────────────────────
    public function destroy(Training $training, TrainingParticipant $participant)
    {
        $participant->delete();

        return redirect()
            ->route('admin.trainings.show', $training)
            ->with('success', 'Participant removed.');
    }

    public function bulkDestroy(Request $request, Training $training)
{
    $ids = $request->input('participant_ids', []);

    if (empty($ids)) {
        return back()->with('error', 'No participants selected.');
    }

    $training->participants()->whereIn('id', $ids)->delete();

    return back()->with('success', count($ids) . ' participant(s) removed.');
}

public function destroyAll(Training $training)
{
    $count = $training->participants()->count();
    $training->participants()->delete();

    return back()->with('success', "All {$count} participants removed.");
}
}