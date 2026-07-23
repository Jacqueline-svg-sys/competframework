<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use App\Models\Revenue;
use App\Models\Subsidiary;
use App\Models\Training\Training;
use App\Models\Training\TrainingParticipant;
use App\Models\TrainingPayment;
use App\Models\TrainingProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class TrainingDashboardController extends Controller
{
    // -------------------------------------------------------------------------
    // Quarter Map
    // -------------------------------------------------------------------------

    private const QUARTERS = [
        'Q1' => ['months' => ['January', 'February', 'March'],       'label' => 'Q1 (Jan – Mar)'],
        'Q2' => ['months' => ['April',   'May',       'June'],        'label' => 'Q2 (Apr – Jun)'],
        'Q3' => ['months' => ['July',    'August',    'September'],   'label' => 'Q3 (Jul – Sep)'],
        'Q4' => ['months' => ['October', 'November',  'December'],    'label' => 'Q4 (Oct – Dec)'],
    ];

    private const MONTH_QUARTER = [
        'January'   => 'Q1', 'February'  => 'Q1', 'March'     => 'Q1',
        'April'     => 'Q2', 'May'       => 'Q2', 'June'      => 'Q2',
        'July'      => 'Q3', 'August'    => 'Q3', 'September' => 'Q3',
        'October'   => 'Q4', 'November'  => 'Q4', 'December'  => 'Q4',
    ];

    // -------------------------------------------------------------------------
    // Index
    // -------------------------------------------------------------------------

    public function index(Request $request)
    {
        // ── Filters ─────────────────────────────────────────────────────────
        $selectedYear    = $request->input('fiscal_year');
        $selectedQuarter = $request->input('quarter'); // 'Q1'|'Q2'|'Q3'|'Q4'|null

        // Resolve which months to scope to
        $activeMonths = $this->resolveMonths($selectedQuarter);

        // ── Dropdown data ────────────────────────────────────────────────────
        $fiscalYears = Training::whereNotNull('fiscal_year')
            ->whereNull('deleted_at')
            ->distinct()
            ->orderByDesc('fiscal_year')
            ->pluck('fiscal_year');

        $subsidiaries = Subsidiary::orderBy('name')->get();
        $companies    = Company::orderBy('name')->get();
        $departments  = Department::orderBy('name')->get();

        // ── Base query scope ─────────────────────────────────────────────────
        $base = Training::whereNull('deleted_at')
            ->when($selectedYear,  fn ($q) => $q->where('fiscal_year', $selectedYear))
            ->when($activeMonths,  fn ($q) => $q->whereIn('month', $activeMonths));

        // ── Per-quarter breakdown (always build all 4) ───────────────────────
        $quarterBreakdown = $this->buildQuarterBreakdown($selectedYear, $selectedQuarter);

        // ── Summary KPIs (scoped to selected year + quarter) ─────────────────
        $trainings          = (clone $base)->get();
        $totalTrainings     = $trainings->count();
        $trainingIds        = $trainings->pluck('id');
        $totalParticipants  = TrainingParticipant::whereIn('training_id', $trainingIds)
                                ->distinct('employee_id')
                                ->count('employee_id');
        $totalHours         = $trainings->sum('hours');
        $trainingInvestment = $trainings->sum('total_cost');

        // ── ROI by quarter ───────────────────────────────────────────────────
        $roiByQuarter = $this->buildRoiByQuarter($selectedYear, $selectedQuarter);

        // ── Provider breakdown ───────────────────────────────────────────────
        $providerBreakdown = $this->buildProviderBreakdown($selectedYear, $activeMonths);

        // ── Classification breakdown (by type) ──────────────────────────────
        $classificationBreakdown = $this->buildClassificationBreakdown($selectedYear, $activeMonths);

        // ── Mode of training breakdown ───────────────────────────────────────
        $modeBreakdown = $this->buildModeBreakdown($selectedYear, $activeMonths);

        // ── Payments & Revenue ───────────────────────────────────────────────
        $paymentSummary = $this->buildPaymentSummary($selectedYear, $activeMonths);
        $revenueSummary = $this->buildRevenueSummary($selectedYear, $activeMonths);

        // ── Trainings list for selected quarter ──────────────────────────────
        $quarterTrainings = $selectedQuarter
            ? (clone $base)->with(['provider', 'category'])->orderBy('training_date')->get()
            : collect();

        return view('admin.training-dashboard.index', compact(
            'fiscalYears',
            'subsidiaries',
            'companies',
            'departments',
            'selectedYear',
            'selectedQuarter',
            // KPIs
            'totalTrainings',
            'totalParticipants',
            'totalHours',
            'trainingInvestment',
            // Breakdowns
            'quarterBreakdown',
            'roiByQuarter',
            'providerBreakdown',
            'classificationBreakdown',
            'modeBreakdown',
            'paymentSummary',
            'revenueSummary',
            // Quarter trainings table
            'quarterTrainings',
        ));
    }

    // -------------------------------------------------------------------------
    // Quarter Breakdown
    // -------------------------------------------------------------------------

    private function buildQuarterBreakdown(?string $selectedYear, ?string $selectedQuarter): Collection
    {
        return collect(self::QUARTERS)->map(function (array $def, string $qKey) use ($selectedYear) {
            $rows = Training::whereNull('deleted_at')
                ->whereIn('month', $def['months'])
                ->when($selectedYear, fn ($q) => $q->where('fiscal_year', $selectedYear))
                ->get();

            $trainingIds  = $rows->pluck('id');
            $participants = TrainingParticipant::whereIn('training_id', $trainingIds)
                ->distinct('employee_id')
                ->count('employee_id');

            return (object) [
                'quarter'      => $qKey,
                'label'        => $def['label'],
                'months'       => $def['months'],
                'trainings'    => $rows->count(),
                'participants' => $participants,
                'hours'        => (float) $rows->sum('hours'),
                'investment'   => (float) $rows->sum('total_cost'),
            ];
        })->values();
    }

    // -------------------------------------------------------------------------
    // ROI by Quarter
    // -------------------------------------------------------------------------

    private function buildRoiByQuarter(?string $selectedYear, ?string $selectedQuarter): Collection
    {
        return collect(self::QUARTERS)
            ->when($selectedQuarter, fn ($c) => $c->filter(fn ($v, $k) => $k === $selectedQuarter))
            ->map(function (array $def, string $qKey) use ($selectedYear) {

                $cost = (float) Training::whereNull('deleted_at')
                    ->whereIn('month', $def['months'])
                    ->when($selectedYear, fn ($q) => $q->where('fiscal_year', $selectedYear))
                    ->sum('total_cost');

                $revenue = (float) Revenue::whereIn('month', $def['months'])
                    ->when($selectedYear, fn ($q) => $q->where('fiscal_year', $selectedYear))
                    ->sum('revenue');

                $roi = $cost > 0 ? round((($revenue - $cost) / $cost) * 100, 2) : null;

                return (object) [
                    'quarter'        => $qKey,
                    'label'          => $def['label'],
                    'total_cost'     => $cost,
                    'total_revenue'  => $revenue,
                    'roi_percentage' => $roi,
                ];
            })->values();
    }

    // -------------------------------------------------------------------------
    // Provider Breakdown
    // -------------------------------------------------------------------------

    private function buildProviderBreakdown(?string $selectedYear, ?array $activeMonths): Collection
    {
        return Training::whereNull('deleted_at')
            ->whereNotNull('training_provider_id')
            ->when($selectedYear,  fn ($q) => $q->where('fiscal_year', $selectedYear))
            ->when($activeMonths,  fn ($q) => $q->whereIn('month', $activeMonths))
            ->with('provider')
            ->get()
            ->groupBy('training_provider_id')
            ->map(function (Collection $rows) {
                $first = $rows->first();
                return (object) [
                    'provider_id'     => $first->training_provider_id,
                    'provider_name'   => $first->provider?->name ?? 'Unknown',
                    'total_trainings' => $rows->count(),
                    'total_cost'      => (float) $rows->sum('total_cost'),
                    'total_hours'     => (float) $rows->sum('hours'),
                ];
            })
            ->sortByDesc('total_trainings')
            ->values();
    }

    // -------------------------------------------------------------------------
    // Classification (type) Breakdown
    // -------------------------------------------------------------------------

    private function buildClassificationBreakdown(?string $selectedYear, ?array $activeMonths): Collection
    {
        return Training::whereNull('deleted_at')
            ->when($selectedYear, fn ($q) => $q->where('fiscal_year', $selectedYear))
            ->when($activeMonths, fn ($q) => $q->whereIn('month', $activeMonths))
            ->get()
            ->groupBy('type')
            ->map(function (Collection $rows, string $type) {
                return (object) [
                    'type'            => $type ?: 'Unclassified',
                    'total_trainings' => $rows->count(),
                    'total_cost'      => (float) $rows->sum('total_cost'),
                    'total_hours'     => (float) $rows->sum('hours'),
                ];
            })
            ->sortByDesc('total_trainings')
            ->values();
    }

    // -------------------------------------------------------------------------
    // Mode of Training Breakdown
    // -------------------------------------------------------------------------

    private function buildModeBreakdown(?string $selectedYear, ?array $activeMonths): Collection
    {
        return Training::whereNull('deleted_at')
            ->when($selectedYear, fn ($q) => $q->where('fiscal_year', $selectedYear))
            ->when($activeMonths, fn ($q) => $q->whereIn('month', $activeMonths))
            ->get()
            ->groupBy('mode_of_training')
            ->map(function (Collection $rows, string $mode) {
                return (object) [
                    'mode'            => $mode ?: 'Unknown',
                    'total_trainings' => $rows->count(),
                    'total_cost'      => (float) $rows->sum('total_cost'),
                ];
            })
            ->sortByDesc('total_trainings')
            ->values();
    }

    // -------------------------------------------------------------------------
    // Payments Summary
    // -------------------------------------------------------------------------

    private function buildPaymentSummary(?string $selectedYear, ?array $activeMonths): object
    {
        $query = TrainingPayment::query()
            ->when($selectedYear, fn ($q) => $q->where('fiscal_year', $selectedYear))
            ->when($activeMonths, fn ($q) => $q->whereIn('month', $activeMonths));

        return (object) [
            'total_due'         => (float) (clone $query)->sum('amount_due'),
            'total_paid'        => (float) (clone $query)->sum('amount_paid'),
            'total_outstanding' => (float) (clone $query)->sum('outstanding'),
            'paid_count'        => (clone $query)->where('status', 'Paid')->count(),
            'partial_count'     => (clone $query)->where('status', 'Partial')->count(),
            'pending_count'     => (clone $query)->where('status', 'Pending')->count(),
        ];
    }

    // -------------------------------------------------------------------------
    // Revenue Summary
    // -------------------------------------------------------------------------

    private function buildRevenueSummary(?string $selectedYear, ?array $activeMonths): object
    {
        $query = Revenue::query()
            ->when($selectedYear, fn ($q) => $q->where('fiscal_year', $selectedYear))
            ->when($activeMonths, fn ($q) => $q->whereIn('month', $activeMonths));

        return (object) [
            'total_revenue' => (float) $query->sum('revenue'),
        ];
    }

    // -------------------------------------------------------------------------
    // Export – Excel
    // -------------------------------------------------------------------------

    public function export(Request $request)
    {
        $selectedYear    = $request->input('fiscal_year');
        $selectedQuarter = $request->input('quarter');
        $activeMonths    = $this->resolveMonths($selectedQuarter);

        $data = $this->collectExportData($selectedYear, $activeMonths, $selectedQuarter);

        $filename = 'training-dashboard'
            . ($selectedYear    ? "-{$selectedYear}"    : '')
            . ($selectedQuarter ? "-{$selectedQuarter}" : '')
            . '.xlsx';

        return $this->buildExcelExport($data, $filename);
    }

    private function buildExcelExport(array $data, string $filename)
    {
        if (! class_exists(\Maatwebsite\Excel\Facades\Excel::class)) {
            return back()->with('error', 'Excel export requires maatwebsite/excel.');
        }

        return Excel::download(
            new \App\Exports\TrainingDashboardExport($data),
            $filename
        );
    }

    // -------------------------------------------------------------------------
    // Export – PDF
    // -------------------------------------------------------------------------

    public function exportPdf(Request $request)
    {
        $selectedYear    = $request->input('fiscal_year');
        $selectedQuarter = $request->input('quarter');
        $activeMonths    = $this->resolveMonths($selectedQuarter);

        $data = $this->collectExportData($selectedYear, $activeMonths, $selectedQuarter);

        $label    = ($selectedYear ?? 'All Years') . ($selectedQuarter ? " – {$selectedQuarter}" : ' – Full Year');
        $filename = 'training-dashboard'
            . ($selectedYear    ? "-{$selectedYear}"    : '')
            . ($selectedQuarter ? "-{$selectedQuarter}" : '')
            . '.pdf';

        $pdf = Pdf::loadView('admin.training-dashboard.pdf', array_merge($data, [
            'reportLabel' => $label,
            'generatedAt' => now()->format('d M Y, h:i A'),
        ]))->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    // -------------------------------------------------------------------------
    // Shared Export Data Builder
    // -------------------------------------------------------------------------

    private function collectExportData(?string $selectedYear, ?array $activeMonths, ?string $selectedQuarter): array
{
    $trainings          = Training::whereNull('deleted_at')
        ->when($selectedYear,  fn ($q) => $q->where('fiscal_year', $selectedYear))
        ->when($activeMonths,  fn ($q) => $q->whereIn('month', $activeMonths))
        ->get();

    $trainingIds        = $trainings->pluck('id');
    $totalParticipants  = TrainingParticipant::whereIn('training_id', $trainingIds)
        ->distinct('employee_id')
        ->count('employee_id');

    return [
        'selectedYear'            => $selectedYear,
        'selectedQuarter'         => $selectedQuarter,
        'totalTrainings'          => $trainings->count(),
        'totalParticipants'       => $totalParticipants,
        'totalHours'              => $trainings->sum('hours'),
        'trainingInvestment'      => $trainings->sum('total_cost'),
        'quarterBreakdown'        => $this->buildQuarterBreakdown($selectedYear, $selectedQuarter),
        'roiByQuarter'            => $this->buildRoiByQuarter($selectedYear, $selectedQuarter),
        'providerBreakdown'       => $this->buildProviderBreakdown($selectedYear, $activeMonths),
        'classificationBreakdown' => $this->buildClassificationBreakdown($selectedYear, $activeMonths),
        'modeBreakdown'           => $this->buildModeBreakdown($selectedYear, $activeMonths),
        'paymentSummary'          => $this->buildPaymentSummary($selectedYear, $activeMonths),
        'revenueSummary'          => $this->buildRevenueSummary($selectedYear, $activeMonths),
    ];
}

    // -------------------------------------------------------------------------
    // Utility
    // -------------------------------------------------------------------------

    private function resolveMonths(?string $quarter): ?array
    {
        if (! $quarter || ! isset(self::QUARTERS[$quarter])) {
            return null;
        }

        return self::QUARTERS[$quarter]['months'];
    }
}