<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Revenue;
use App\Models\Subsidiary;
use App\Models\Training\Training;
use App\Models\TrainingBudget;
use App\Models\TrainingPayment;
use App\Models\TrainingRoi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TrainingRoiController extends Controller
{
    // -------------------------------------------------------------------------
    // Constants
    // -------------------------------------------------------------------------

    private const MONTH_ORDER = [
        'January'   => 1,  'February'  => 2,  'March'     => 3,
        'April'     => 4,  'May'       => 5,  'June'      => 6,
        'July'      => 7,  'August'    => 8,  'September' => 9,
        'October'   => 10, 'November'  => 11, 'December'  => 12,
    ];

    private const QUARTER_MAP = [
        'January'   => 1, 'February'  => 1, 'March'     => 1,
        'April'     => 2, 'May'       => 2, 'June'      => 2,
        'July'      => 3, 'August'    => 3, 'September' => 3,
        'October'   => 4, 'November'  => 4, 'December'  => 4,
    ];

    private const QUARTER_LABELS = [
        1 => 'Q1 (Jan–Mar)',
        2 => 'Q2 (Apr–Jun)',
        3 => 'Q3 (Jul–Sep)',
        4 => 'Q4 (Oct–Dec)',
    ];

    // -------------------------------------------------------------------------
    // CRUD Actions
    // -------------------------------------------------------------------------

    public function index(Request $request): View
    {
        return view('admin.training-roi.index', array_merge(
            $this->getIndexData($request),
            $this->buildRoiAnalytics($request),
        ));
    }

    public function create(): View
    {
        return view('admin.training-roi.create', $this->getFormData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRoi($request);
        $data = $this->enrichRoiData($data);
        $data['assessed_by'] = auth()->id();

        TrainingRoi::create($data);

        return $this->redirectToRoiTab('ROI record saved successfully.');
    }

    public function show(TrainingRoi $trainingRoi): View
    {
        $trainingRoi->load(['training', 'subsidiary', 'company', 'assessedBy']);

        return view('admin.training-roi.show', compact('trainingRoi'));
    }

    public function edit(TrainingRoi $trainingRoi): View
    {
        return view('admin.training-roi.edit', array_merge(
            $this->getFormData(),
            compact('trainingRoi'),
        ));
    }

    public function update(Request $request, TrainingRoi $trainingRoi): RedirectResponse
    {
        $data = $this->validateRoi($request);
        $data = $this->enrichRoiData($data);

        $trainingRoi->update($data);

        return $this->redirectToRoiTab('ROI record updated successfully.');
    }

    public function destroy(TrainingRoi $trainingRoi): RedirectResponse
    {
        $trainingRoi->delete();

        return $this->redirectToRoiTab('ROI record deleted.');
    }

    public function analytics(Request $request): View
    {
        return view('admin.training-roi.analytics', array_merge(
            $this->buildRoiAnalytics($request),
            [
                'subsidiaries' => Subsidiary::orderBy('name')->get(),
                'companies'    => Company::where('is_active', true)->orderBy('name')->get(),
                'fiscalYears'  => $this->getAllFiscalYears(),
                'benefitTypes' => TrainingRoi::$benefitTypes,
            ],
        ));
    }

    /**
     * JSON endpoint: return trainings (with cost) that fall within a date range,
     * optionally scoped to a single subsidiary. Used by the create/edit form JS.
     *
     * Match strategy (OR logic so nothing is missed):
     *   1. training_date falls within [period_start, period_end]
     *   2. training_date is null BUT fiscal_year + month fall within the period
     *
     * Subsidiary filter uses a direct JOIN instead of nested whereHas so that
     * trainings whose participants have no company, or whose company has no
     * subsidiary, are still included when "all" is selected.
     */
    public function trainingsForPeriod(Request $request): JsonResponse
    {
        $subsidiaryId = $request->get('subsidiary_id');
        $periodStart  = $request->get('period_start');
        $periodEnd    = $request->get('period_end');

        if (! $periodStart || ! $periodEnd) {
            return response()->json(['trainings' => [], 'total_cost' => 0]);
        }

        $startDate = Carbon::parse($periodStart);
        $endDate   = Carbon::parse($periodEnd);

        // All month names spanned by the selected period (for fiscal_year/month fallback)
        $monthNames = [];
        $cursor = $startDate->copy()->startOfMonth();
        while ($cursor->lte($endDate)) {
            $monthNames[] = $cursor->format('F');
            $cursor->addMonth();
        }

        $fiscalYears = array_map('strval', range($startDate->year, $endDate->year));

        // ── Base query: match by date OR by fiscal_year+month ──────────────────
        $query = Training::query()
            ->where(function ($q) use ($periodStart, $periodEnd, $monthNames, $fiscalYears) {
                $q->whereBetween('training_date', [$periodStart, $periodEnd])
                  ->orWhere(function ($inner) use ($monthNames, $fiscalYears) {
                      $inner->whereIn('month', $monthNames)
                            ->whereIn('fiscal_year', $fiscalYears);
                  });
            });

        if ($subsidiaryId && $subsidiaryId !== 'all') {
            $query->whereExists(function ($sub) use ($subsidiaryId) {
                $sub->select(DB::raw(1))
                    ->from('training_participants as tp')
                    ->join('companies as c', 'c.id', '=', 'tp.company_id')
                    ->whereColumn('tp.training_id', 'trainings.id')
                    ->where('c.subsidiary_id', $subsidiaryId);
            });
        }

        $trainings = $query
            ->with([
                'participants' => fn ($q) => $q->with('company:id,name,subsidiary_id')->limit(1),
            ])
            ->get();

        $mapped = $trainings->map(fn ($t) => [
            'id'      => $t->id,
            'title'   => $t->training_title,
            'company' => $t->participants->first()?->company?->name ?? '—',
            'date'    => $t->training_date?->format('d M Y')
                         ?? ($t->month && $t->fiscal_year ? "{$t->month} {$t->fiscal_year}" : '—'),
            'cost'    => (float) ($t->total_cost ?? 0),
        ]);

        return response()->json([
            'trainings'  => $mapped->values(),
            'total_cost' => $mapped->sum('cost'),
        ]);
    }

    // -------------------------------------------------------------------------
    // ROI Analytics Builder
    // -------------------------------------------------------------------------

    private function buildRoiAnalytics(Request $request): array
    {
        $dateRange  = $this->parseDateRange($request);
        $activeView = $request->get('view', 'entire_group');

        // Group-level (entire organisation)
        $roiByMonth   = $this->buildGroupRoiByMonth($dateRange);
        $roiByQuarter = $this->rollUpToQuarters($roiByMonth);

        $grandTotalCost    = $roiByMonth->sum('total_cost');
        $grandTotalRevenue = $roiByMonth->sum('total_revenue');
        $grandRoi          = $this->calcRoi($grandTotalCost, $grandTotalRevenue);

        // Subsidiary-level
        $roiBySubsidiaryMonth   = $this->buildSubsidiaryRoiByMonth($request, $dateRange);
        $roiBySubsidiaryQuarter = $this->rollUpSubsidiariesToQuarters($roiBySubsidiaryMonth);
        $subsidiaryTotals       = $this->rollUpSubsidiaryTotals($roiBySubsidiaryMonth);

        // Company-level
        $roiByCompanyMonth   = $this->buildCompanyRoiByMonth($request, $dateRange);
        $roiByCompanyQuarter = $this->rollUpCompaniesToQuarters($roiByCompanyMonth);
        $companyTotals       = $this->rollUpCompanyTotals($roiByCompanyMonth);

        // Summary KPI cards (filtered to the active view/selection)
        $filteredSummary = $this->buildFilteredSummary(
            $activeView,
            $request,
            $roiByMonth,
            $roiBySubsidiaryMonth,
            $roiByCompanyMonth,
        );

        return [
            // View state
            'activeView'             => $activeView,
            'months'                 => array_keys(self::MONTH_ORDER),
            'quarterLabels'          => self::QUARTER_LABELS,
            'fromDate'               => $dateRange['fromDate'],
            'toDate'                 => $dateRange['toDate'],
            'hasDateRange'           => $dateRange['hasDateRange'],

            // Group data
            'roiByMonth'             => $roiByMonth,
            'roiByQuarter'           => $roiByQuarter,
            'grandTotalCost'         => $grandTotalCost,
            'grandTotalRevenue'      => $grandTotalRevenue,
            'grandRoi'               => $grandRoi,

            // Subsidiary data
            'roiBySubsidiaryMonth'   => $roiBySubsidiaryMonth,
            'roiBySubsidiaryQuarter' => $roiBySubsidiaryQuarter,
            'subsidiaryTotals'       => $subsidiaryTotals,

            // Company data
            'roiByCompanyMonth'      => $roiByCompanyMonth,
            'roiByCompanyQuarter'    => $roiByCompanyQuarter,
            'companyTotals'          => $companyTotals,

            // Summary KPI cards
            'summaryTotalCost'       => $filteredSummary['total_cost'],
            'summaryTotalRevenue'    => $filteredSummary['total_revenue'],
            'summaryRoi'             => $filteredSummary['roi'],
            'summaryPositivePeriods' => $filteredSummary['positive_periods'],
            'summaryTotalPeriods'    => $filteredSummary['total_periods'],
            'summaryLabel'           => $filteredSummary['label'],

            // Shared
            'allTrainings'           => Training::orderBy('training_title')->get(),
        ];
    }

    // -------------------------------------------------------------------------
    // Filtered Summary Cards
    // -------------------------------------------------------------------------

    private function buildFilteredSummary(
        string $activeView,
        Request $request,
        Collection $groupByMonth,
        Collection $subByMonth,
        Collection $companyByMonth,
    ): array {
        $rows  = collect();
        $label = 'Entire Group';

        if ($activeView === 'subsidiary' && $request->filled('subsidiary_id')) {
            $rows  = $subByMonth->where('subsidiary_id', $request->subsidiary_id)->values();
            $label = $rows->first()?->subsidiary_name ?? 'Subsidiary';
        } elseif ($activeView === 'company' && $request->filled('company_id')) {
            $rows  = $companyByMonth->where('company_id', $request->company_id)->values();
            $label = $rows->first()?->company_name ?? 'Company';
        } else {
            $rows = $groupByMonth;
        }

        $totalCost    = $rows->sum('total_cost');
        $totalRevenue = $rows->sum('total_revenue');

        return [
            'total_cost'       => $totalCost,
            'total_revenue'    => $totalRevenue,
            'roi'              => $this->calcRoi($totalCost, $totalRevenue),
            'positive_periods' => $rows->whereNotNull('roi_percentage')->where('roi_percentage', '>=', 0)->count(),
            'total_periods'    => $rows->whereNotNull('roi_percentage')->count(),
            'label'            => $label,
        ];
    }

    // -------------------------------------------------------------------------
    // Group-Level ROI
    // -------------------------------------------------------------------------

    private function buildGroupRoiByMonth(array $dateRange): Collection
    {
        $costs    = $this->fetchGroupCostsByMonth($dateRange);
        $revenues = $this->fetchGroupRevenueByMonth($dateRange);

        return collect($costs->keys())
            ->merge($revenues->keys())
            ->unique()
            ->map(fn ($key) => $this->mergeGroupRow($key, $costs, $revenues))
            ->sortBy([['fiscal_year', 'asc'], ['month_order', 'asc']])
            ->values();
    }

    /**
     * Sum total_cost per (fiscal_year, month) across the whole group.
     * Trainings with a training_date are matched against the exact day range;
     * trainings without one fall back to fiscal_year+month bucket matching.
     */
    private function fetchGroupCostsByMonth(array $dateRange): Collection
    {
        $query = DB::table('trainings as t')
            ->select([
                't.fiscal_year',
                't.month',
                DB::raw('SUM(t.total_cost) as total_cost'),
                DB::raw('COUNT(t.id) as training_count'),
            ])
            ->whereNotNull('t.fiscal_year')
            ->whereNotNull('t.month')
            ->whereNull('t.deleted_at');

        $this->applyTrainingDateRange($query, $dateRange, 't.training_date', 't.fiscal_year', 't.month');

        return $query
            ->groupBy('t.fiscal_year', 't.month')
            ->get()
            ->keyBy(fn ($r) => "{$r->fiscal_year}|{$r->month}");
    }

    private function fetchGroupRevenueByMonth(array $dateRange): Collection
    {
        $query = DB::table('revenues')
            ->select([
                'fiscal_year',
                'month',
                DB::raw('SUM(revenue) as total_revenue'),
            ]);

        $this->applyRevenueDateRange($query, $dateRange, 'fiscal_year', 'month');

        return $query
            ->groupBy('fiscal_year', 'month')
            ->get()
            ->keyBy(fn ($r) => "{$r->fiscal_year}|{$r->month}");
    }

    private function mergeGroupRow(string $key, Collection $costs, Collection $revenues): object
    {
        [$fy, $month] = explode('|', $key);

        $cost = $costs->get($key);
        $rev  = $revenues->get($key);

        $totalCost    = $cost ? (float) $cost->total_cost    : 0.0;
        $totalRevenue = $rev  ? (float) $rev->total_revenue  : 0.0;
        $quarter      = self::QUARTER_MAP[$month] ?? null;

        return (object) [
            'fiscal_year'    => $fy,
            'month'          => $month,
            'month_order'    => self::MONTH_ORDER[$month] ?? 99,
            'quarter'        => $quarter,
            'quarter_label'  => $quarter ? (self::QUARTER_LABELS[$quarter] ?? null) : null,
            'total_cost'     => $totalCost,
            'total_revenue'  => $totalRevenue,
            'roi_percentage' => $this->calcRoi($totalCost, $totalRevenue),
            'training_count' => (int) ($cost?->training_count ?? 0),
        ];
    }

    // -------------------------------------------------------------------------
    // Subsidiary-Level ROI
    // -------------------------------------------------------------------------

    private function buildSubsidiaryRoiByMonth(Request $request, array $dateRange): Collection
    {
        $costs    = $this->fetchSubsidiaryCostsByMonth($request, $dateRange);
        $revenues = $this->fetchSubsidiaryRevenueByMonth($request, $dateRange);

        $costKeyed    = $costs->keyBy(fn ($r) => "{$r->subsidiary_id}|{$r->fiscal_year}|{$r->month}");
        $revenueKeyed = $revenues->keyBy(fn ($r) => "{$r->subsidiary_id}|{$r->fiscal_year}|{$r->month}");

        return collect($costKeyed->keys())
            ->merge($revenueKeyed->keys())
            ->unique()
            ->map(fn ($key) => $this->mergeSubsidiaryRow($key, $costKeyed, $revenueKeyed))
            ->sortBy([['subsidiary_name', 'asc'], ['fiscal_year', 'asc'], ['month_order', 'asc']])
            ->values();
    }

    /**
     * Cost per subsidiary/month, deduplicated on (training_id, subsidiary_id)
     * so a training with multiple participants from the same subsidiary
     * is counted only once.
     */
    private function fetchSubsidiaryCostsByMonth(Request $request, array $dateRange): Collection
    {
        $inner = DB::table('training_participants as tp')
            ->join('companies as c',     'c.id',  '=', 'tp.company_id')
            ->join('subsidiaries as s',  's.id',  '=', 'c.subsidiary_id')
            ->join('trainings as t',     't.id',  '=', 'tp.training_id')
            ->select([
                's.id   as subsidiary_id',
                's.name as subsidiary_name',
                't.fiscal_year',
                't.month',
                't.id   as training_id',
                't.total_cost',
            ])
            ->whereNotNull('t.fiscal_year')
            ->whereNotNull('t.month')
            ->whereNotNull('tp.company_id')
            ->whereNull('t.deleted_at');

        $this->applyTrainingDateRange($inner, $dateRange, 't.training_date', 't.fiscal_year', 't.month');

        if ($request->filled('subsidiary_id')) {
            $inner->where('s.id', $request->subsidiary_id);
        }

        return DB::table(DB::raw("({$inner->distinct()->toSql()}) as deduped"))
            ->mergeBindings($inner)
            ->select([
                'subsidiary_id',
                'subsidiary_name',
                'fiscal_year',
                'month',
                DB::raw('SUM(total_cost) as total_cost'),
                DB::raw('COUNT(DISTINCT training_id) as training_count'),
            ])
            ->groupBy('subsidiary_id', 'subsidiary_name', 'fiscal_year', 'month')
            ->get();
    }

    private function fetchSubsidiaryRevenueByMonth(Request $request, array $dateRange): Collection
    {
        $query = DB::table('revenues')
            ->join('subsidiaries as s', 's.id', '=', 'revenues.subsidiary_id')
            ->select([
                's.id   as subsidiary_id',
                's.name as subsidiary_name',
                'revenues.fiscal_year',
                'revenues.month',
                DB::raw('SUM(revenues.revenue) as total_revenue'),
            ]);

        $this->applyRevenueDateRange($query, $dateRange, 'revenues.fiscal_year', 'revenues.month');

        if ($request->filled('subsidiary_id')) {
            $query->where('s.id', $request->subsidiary_id);
        }

        return $query
            ->groupBy('s.id', 's.name', 'revenues.fiscal_year', 'revenues.month')
            ->get();
    }

    private function mergeSubsidiaryRow(string $key, Collection $costs, Collection $revenues): object
    {
        [$subId, $fy, $month] = explode('|', $key);

        $cost = $costs->get($key);
        $rev  = $revenues->get($key);

        $totalCost    = $cost ? (float) $cost->total_cost    : 0.0;
        $totalRevenue = $rev  ? (float) $rev->total_revenue  : 0.0;
        $quarter      = self::QUARTER_MAP[$month] ?? null;

        return (object) [
            'subsidiary_id'   => $subId,
            'subsidiary_name' => $cost?->subsidiary_name ?? $rev?->subsidiary_name ?? 'Unknown',
            'fiscal_year'     => $fy,
            'month'           => $month,
            'month_order'     => self::MONTH_ORDER[$month] ?? 99,
            'quarter'         => $quarter,
            'quarter_label'   => $quarter ? (self::QUARTER_LABELS[$quarter] ?? null) : null,
            'total_cost'      => $totalCost,
            'total_revenue'   => $totalRevenue,
            'roi_percentage'  => $this->calcRoi($totalCost, $totalRevenue),
            'training_count'  => (int) ($cost?->training_count ?? 0),
        ];
    }

    // -------------------------------------------------------------------------
    // Company-Level ROI
    // -------------------------------------------------------------------------

    private function buildCompanyRoiByMonth(Request $request, array $dateRange): Collection
    {
        $costs    = $this->fetchCompanyCostsByMonth($request, $dateRange);
        $revenues = $this->fetchCompanyRevenueByMonth($request, $dateRange);

        $costKeyed    = $costs->keyBy(fn ($r) => "{$r->company_id}|{$r->fiscal_year}|{$r->month}");
        $revenueKeyed = $revenues->keyBy(fn ($r) => "{$r->company_id}|{$r->fiscal_year}|{$r->month}");

        return collect($costKeyed->keys())
            ->merge($revenueKeyed->keys())
            ->unique()
            ->map(fn ($key) => $this->mergeCompanyRow($key, $costKeyed, $revenueKeyed))
            ->sortBy([['company_name', 'asc'], ['fiscal_year', 'asc'], ['month_order', 'asc']])
            ->values();
    }

    /**
     * Cost per company/month, deduplicated on (training_id, company_id)
     * so a training with multiple participants from the same company
     * is counted only once.
     */
    private function fetchCompanyCostsByMonth(Request $request, array $dateRange): Collection
    {
        $inner = DB::table('training_participants as tp')
            ->join('companies as c', 'c.id', '=', 'tp.company_id')
            ->join('trainings as t', 't.id', '=', 'tp.training_id')
            ->select([
                'c.id   as company_id',
                'c.name as company_name',
                't.fiscal_year',
                't.month',
                't.id   as training_id',
                't.total_cost',
            ])
            ->whereNotNull('t.fiscal_year')
            ->whereNotNull('t.month')
            ->whereNotNull('tp.company_id')
            ->whereNull('t.deleted_at');

        $this->applyTrainingDateRange($inner, $dateRange, 't.training_date', 't.fiscal_year', 't.month');

        if ($request->filled('company_id')) {
            $inner->where('c.id', $request->company_id);
        }

        return DB::table(DB::raw("({$inner->distinct()->toSql()}) as deduped"))
            ->mergeBindings($inner)
            ->select([
                'company_id',
                'company_name',
                'fiscal_year',
                'month',
                DB::raw('SUM(total_cost) as total_cost'),
                DB::raw('COUNT(DISTINCT training_id) as training_count'),
            ])
            ->groupBy('company_id', 'company_name', 'fiscal_year', 'month')
            ->get();
    }

    private function fetchCompanyRevenueByMonth(Request $request, array $dateRange): Collection
    {
        $query = DB::table('revenues')
            ->join('companies as c', 'c.id', '=', 'revenues.company_id')
            ->select([
                'c.id   as company_id',
                'c.name as company_name',
                'revenues.fiscal_year',
                'revenues.month',
                DB::raw('SUM(revenues.revenue) as total_revenue'),
            ])
            ->whereNotNull('revenues.company_id');

        $this->applyRevenueDateRange($query, $dateRange, 'revenues.fiscal_year', 'revenues.month');

        if ($request->filled('company_id')) {
            $query->where('c.id', $request->company_id);
        }

        return $query
            ->groupBy('c.id', 'c.name', 'revenues.fiscal_year', 'revenues.month')
            ->get();
    }

    private function mergeCompanyRow(string $key, Collection $costs, Collection $revenues): object
    {
        [$companyId, $fy, $month] = explode('|', $key);

        $cost = $costs->get($key);
        $rev  = $revenues->get($key);

        $totalCost    = $cost ? (float) $cost->total_cost    : 0.0;
        $totalRevenue = $rev  ? (float) $rev->total_revenue  : 0.0;
        $quarter      = self::QUARTER_MAP[$month] ?? null;

        return (object) [
            'company_id'     => $companyId,
            'company_name'   => $cost?->company_name ?? $rev?->company_name ?? 'Unknown',
            'fiscal_year'    => $fy,
            'month'          => $month,
            'month_order'    => self::MONTH_ORDER[$month] ?? 99,
            'quarter'        => $quarter,
            'quarter_label'  => $quarter ? (self::QUARTER_LABELS[$quarter] ?? null) : null,
            'total_cost'     => $totalCost,
            'total_revenue'  => $totalRevenue,
            'roi_percentage' => $this->calcRoi($totalCost, $totalRevenue),
            'training_count' => (int) ($cost?->training_count ?? 0),
        ];
    }

    // -------------------------------------------------------------------------
    // Roll-Up Helpers
    // -------------------------------------------------------------------------

    private function rollUpToQuarters(Collection $byMonth): Collection
    {
        return $byMonth
            ->groupBy(fn ($row) => "{$row->fiscal_year}|{$row->quarter}")
            ->map(function (Collection $rows, string $key) {
                [$fy, $quarter] = explode('|', $key);

                $totalCost    = $rows->sum('total_cost');
                $totalRevenue = $rows->sum('total_revenue');

                return (object) [
                    'fiscal_year'    => $fy,
                    'quarter'        => (int) $quarter,
                    'quarter_label'  => self::QUARTER_LABELS[(int) $quarter] ?? "Q{$quarter}",
                    'months'         => $rows->pluck('month')->implode(', '),
                    'total_cost'     => $totalCost,
                    'total_revenue'  => $totalRevenue,
                    'roi_percentage' => $this->calcRoi($totalCost, $totalRevenue),
                    'training_count' => $rows->sum('training_count'),
                ];
            })
            ->sortBy([['fiscal_year', 'asc'], ['quarter', 'asc']])
            ->values();
    }

    private function rollUpSubsidiariesToQuarters(Collection $byMonth): Collection
    {
        return $byMonth
            ->groupBy(fn ($row) => "{$row->subsidiary_id}|{$row->fiscal_year}|{$row->quarter}")
            ->map(function (Collection $rows, string $key) {
                [$subId, $fy, $quarter] = explode('|', $key);

                $totalCost    = $rows->sum('total_cost');
                $totalRevenue = $rows->sum('total_revenue');

                return (object) [
                    'subsidiary_id'   => $subId,
                    'subsidiary_name' => $rows->first()->subsidiary_name,
                    'fiscal_year'     => $fy,
                    'quarter'         => (int) $quarter,
                    'quarter_label'   => self::QUARTER_LABELS[(int) $quarter] ?? "Q{$quarter}",
                    'months'          => $rows->pluck('month')->implode(', '),
                    'total_cost'      => $totalCost,
                    'total_revenue'   => $totalRevenue,
                    'roi_percentage'  => $this->calcRoi($totalCost, $totalRevenue),
                    'training_count'  => $rows->sum('training_count'),
                ];
            })
            ->sortBy([['subsidiary_name', 'asc'], ['fiscal_year', 'asc'], ['quarter', 'asc']])
            ->values();
    }

    private function rollUpCompaniesToQuarters(Collection $byMonth): Collection
    {
        return $byMonth
            ->groupBy(fn ($row) => "{$row->company_id}|{$row->fiscal_year}|{$row->quarter}")
            ->map(function (Collection $rows, string $key) {
                [$companyId, $fy, $quarter] = explode('|', $key);

                $totalCost    = $rows->sum('total_cost');
                $totalRevenue = $rows->sum('total_revenue');

                return (object) [
                    'company_id'     => $companyId,
                    'company_name'   => $rows->first()->company_name,
                    'fiscal_year'    => $fy,
                    'quarter'        => (int) $quarter,
                    'quarter_label'  => self::QUARTER_LABELS[(int) $quarter] ?? "Q{$quarter}",
                    'months'         => $rows->pluck('month')->implode(', '),
                    'total_cost'     => $totalCost,
                    'total_revenue'  => $totalRevenue,
                    'roi_percentage' => $this->calcRoi($totalCost, $totalRevenue),
                    'training_count' => $rows->sum('training_count'),
                ];
            })
            ->sortBy([['company_name', 'asc'], ['fiscal_year', 'asc'], ['quarter', 'asc']])
            ->values();
    }

    private function rollUpSubsidiaryTotals(Collection $byMonth): Collection
    {
        return $byMonth
            ->groupBy('subsidiary_id')
            ->map(function (Collection $rows) {
                $totalCost    = $rows->sum('total_cost');
                $totalRevenue = $rows->sum('total_revenue');

                return (object) [
                    'subsidiary_id'   => $rows->first()->subsidiary_id,
                    'subsidiary_name' => $rows->first()->subsidiary_name,
                    'total_cost'      => $totalCost,
                    'total_revenue'   => $totalRevenue,
                    'roi_percentage'  => $this->calcRoi($totalCost, $totalRevenue),
                    'training_count'  => $rows->sum('training_count'),
                    'months_active'   => $rows->count(),
                ];
            })
            ->sortBy('subsidiary_name')
            ->values();
    }

    private function rollUpCompanyTotals(Collection $byMonth): Collection
    {
        return $byMonth
            ->groupBy('company_id')
            ->map(function (Collection $rows) {
                $totalCost    = $rows->sum('total_cost');
                $totalRevenue = $rows->sum('total_revenue');

                return (object) [
                    'company_id'     => $rows->first()->company_id,
                    'company_name'   => $rows->first()->company_name,
                    'total_cost'     => $totalCost,
                    'total_revenue'  => $totalRevenue,
                    'roi_percentage' => $this->calcRoi($totalCost, $totalRevenue),
                    'training_count' => $rows->sum('training_count'),
                    'months_active'  => $rows->count(),
                ];
            })
            ->sortBy('company_name')
            ->values();
    }

    // -------------------------------------------------------------------------
    // Index Tab Data
    // -------------------------------------------------------------------------

    private function getIndexData(Request $request): array
    {
        return [
            'trainings'          => $this->queryTrainings($request)->paginate(20)->withQueryString(),
            'budgets'            => $this->queryBudgets($request)->get(),
            'payments'           => $this->queryPayments($request)->paginate(20)->withQueryString(),
            'revenues'           => $this->queryRevenues($request)->paginate(20)->withQueryString(),
            'rois'               => $this->queryRois($request)->paginate(20)->withQueryString(),
            'subsidiaries'       => Subsidiary::orderBy('name')->get(),
            'companies'          => Company::where('is_active', true)->orderBy('name')->get(),
            'fiscalYears'        => $this->getAllFiscalYears(),
            'paymentFiscalYears' => TrainingPayment::distinct()->orderBy('fiscal_year')->pluck('fiscal_year'),
            'revenueFiscalYears' => Revenue::distinct()->orderBy('fiscal_year')->pluck('fiscal_year'),
            'benefitTypes'       => TrainingRoi::$benefitTypes,
        ];
    }

    private function queryTrainings(Request $request)
    {
        return Training::with('category')
            ->when($request->filled('status'),      fn ($q) => $q->where('status',         $request->status))
            ->when($request->filled('type'),        fn ($q) => $q->where('type',           $request->type))
            ->when($request->filled('sponsorship'), fn ($q) => $q->where('sponsorship',    $request->sponsorship))
            ->when($request->filled('search'),      fn ($q) => $q->where('training_title', 'like', "%{$request->search}%"))
            ->latest();
    }

    private function queryBudgets(Request $request)
    {
        return TrainingBudget::with(['subsidiary', 'company'])
            ->when($request->filled('fiscal_year'),       fn ($q) => $q->where('fiscal_year',   $request->fiscal_year))
            ->when($request->filled('budget_subsidiary'), fn ($q) => $q->where('subsidiary_id', $request->budget_subsidiary))
            ->when($request->filled('budget_company'),    fn ($q) => $q->where('company_id',    $request->budget_company))
            ->when($request->filled('budget_code'),       fn ($q) => $q->where('budget_code',   'like', "%{$request->budget_code}%"))
            ->latest();
    }

    private function queryPayments(Request $request)
    {
        return TrainingPayment::with(['subsidiary', 'company'])
            ->when($request->filled('payment_status'),      fn ($q) => $q->where('status',        $request->payment_status))
            ->when($request->filled('payment_subsidiary'),  fn ($q) => $q->where('subsidiary_id', $request->payment_subsidiary))
            ->when($request->filled('payment_company'),     fn ($q) => $q->where('company_id',    $request->payment_company))
            ->when($request->filled('payment_fiscal_year'), fn ($q) => $q->where('fiscal_year',   $request->payment_fiscal_year))
            ->when($request->filled('payment_month'),       fn ($q) => $q->where('month',         $request->payment_month))
            ->latest();
    }

    private function queryRevenues(Request $request)
    {
        return Revenue::with(['subsidiary', 'company', 'createdBy'])
            ->when($request->filled('revenue_subsidiary'),  fn ($q) => $q->where('subsidiary_id', $request->revenue_subsidiary))
            ->when($request->filled('revenue_company'),     fn ($q) => $q->where('company_id',    $request->revenue_company))
            ->when($request->filled('revenue_fiscal_year'), fn ($q) => $q->where('fiscal_year',   $request->revenue_fiscal_year))
            ->when($request->filled('revenue_month'),       fn ($q) => $q->where('month',         $request->revenue_month))
            ->latest();
    }

    private function queryRois(Request $request)
    {
        return TrainingRoi::with(['training', 'subsidiary', 'company', 'assessedBy'])
            ->when($request->filled('benefit_type'),  fn ($q) => $q->where('benefit_type',  $request->benefit_type))
            ->when($request->filled('subsidiary_id'), fn ($q) => $q->where('subsidiary_id', $request->subsidiary_id))
            ->when($request->filled('company_id'),    fn ($q) => $q->where('company_id',    $request->company_id))
            ->when($request->filled('training_id'),   fn ($q) => $q->where('training_id',   $request->training_id))
            ->when($request->filled('fiscal_year'),   fn ($q) => $q->where('fiscal_year',   $request->fiscal_year))
            ->when($request->filled('roi_month'),     fn ($q) => $q->where('month',         $request->roi_month))
            ->when($request->filled('roi_quarter'),   fn ($q) => $q->where('quarter',       $request->roi_quarter))
            ->latest();
    }

    // -------------------------------------------------------------------------
    // Utility Helpers
    // -------------------------------------------------------------------------

    /**
     * Parse and normalise the day-level date-range filter (from_date / to_date).
     *
     * A "year" quick-select is also supported as a fallback: if no explicit
     * from_date/to_date is present but a year was supplied (e.g. someone hit
     * the URL directly, or JS didn't run), the whole calendar year — Jan 1
     * through Dec 31 — is used as the range. When the UI's Alpine handler
     * fires normally it already fills from_date/to_date itself, so this only
     * kicks in as a fallback.
     *
     * Also derives the list of distinct month names and fiscal years spanned
     * by the range, since revenue data is only tracked at month granularity
     * and needs a month/year bucket match rather than an exact day match.
     */
    private function parseDateRange(Request $request): array
    {
        $fromDateRaw = $request->get('from_date');
        $toDateRaw   = $request->get('to_date');
        $year        = $request->get('year');

        if (! $fromDateRaw && ! $toDateRaw && $year) {
            $fromDateRaw = "{$year}-01-01";
            $toDateRaw   = "{$year}-12-31";
        }

        $hasDateRange = (bool) ($fromDateRaw && $toDateRaw);

        $fromDate    = null;
        $toDate      = null;
        $monthNames  = [];
        $fiscalYears = [];

        if ($hasDateRange) {
            $fromDate = Carbon::parse($fromDateRaw)->startOfDay();
            $toDate   = Carbon::parse($toDateRaw)->endOfDay();

            // Guard against an inverted range (from after to).
            if ($fromDate->gt($toDate)) {
                [$fromDate, $toDate] = [$toDate->copy()->startOfDay(), $fromDate->copy()->endOfDay()];
            }

            $cursor = $fromDate->copy()->startOfMonth();
            while ($cursor->lte($toDate)) {
                $monthNames[]  = $cursor->format('F');
                $fiscalYears[] = (string) $cursor->year;
                $cursor->addMonth();
            }

            $monthNames  = array_values(array_unique($monthNames));
            $fiscalYears = array_values(array_unique($fiscalYears));
        }

        return [
            'fromDate'     => $fromDate,
            'toDate'       => $toDate,
            'hasDateRange' => $hasDateRange,
            'monthNames'   => $monthNames,
            'fiscalYears'  => $fiscalYears,
        ];
    }

    /**
     * Restrict a trainings-based query to the date range using exact-day
     * matching against $dateCol where it's set, falling back to the
     * fiscal_year/month bucket match for trainings with no exact date.
     * No-op when hasDateRange is false.
     */
    private function applyTrainingDateRange($query, array $dateRange, string $dateCol, string $yearCol, string $monthCol): void
    {
        if (! $dateRange['hasDateRange']) {
            return;
        }

        $query->where(function ($q) use ($dateRange, $dateCol, $yearCol, $monthCol) {
            $q->whereBetween($dateCol, [$dateRange['fromDate'], $dateRange['toDate']])
              ->orWhere(function ($inner) use ($dateRange, $dateCol, $yearCol, $monthCol) {
                  $inner->whereNull($dateCol)
                        ->whereIn($monthCol, $dateRange['monthNames'])
                        ->whereIn($yearCol, $dateRange['fiscalYears']);
              });
        });
    }

    /**
     * Restrict a revenue-based query to the months/years spanned by the
     * selected date range (revenue has no day-level field).
     * No-op when hasDateRange is false.
     */
    private function applyRevenueDateRange($query, array $dateRange, string $yearCol, string $monthCol): void
    {
        if (! $dateRange['hasDateRange']) {
            return;
        }

        $query->whereIn($monthCol, $dateRange['monthNames'])
              ->whereIn($yearCol, $dateRange['fiscalYears']);
    }

    /**
     * Calculate ROI percentage: ((revenue - cost) / cost) × 100.
     * Returns null when cost is zero to avoid division-by-zero.
     */
    private function calcRoi(float $cost, float $revenue): ?float
    {
        if ($cost <= 0) {
            return null;
        }

        return round((($revenue - $cost) / $cost) * 100, 2);
    }

    /**
     * Derive quarter, roi_percentage, and month from validated data.
     * Centralises the logic shared by store() and update().
     */
    private function enrichRoiData(array $data): array
    {
        if (empty($data['month']) && ! empty($data['period_start'])) {
            $data['month'] = Carbon::parse($data['period_start'])->format('F');
        }

        $data['quarter'] = isset($data['month'])
            ? (self::QUARTER_MAP[$data['month']] ?? null)
            : null;

        $data['roi_percentage'] = $this->calcRoi(
            (float) $data['total_training_cost'],
            (float) $data['benefit_value'],
        );

        return $data;
    }

    private function getFormData(): array
    {
        return [
            'trainings'     => Training::orderBy('training_title')->get(),
            'subsidiaries'  => Subsidiary::orderBy('name')->with('companies')->get(),
            'companies'     => Company::where('is_active', true)->orderBy('name')->get(),
            'benefitTypes'  => TrainingRoi::$benefitTypes,
            'months'        => array_keys(self::MONTH_ORDER),
            'quarterLabels' => self::QUARTER_LABELS,
            'assessors'     => User::orderBy('name')->get(),
        ];
    }

    private function getAllFiscalYears(): Collection
    {
        return Training::distinct()->orderBy('fiscal_year')->pluck('fiscal_year')
            ->merge(Revenue::distinct()->orderBy('fiscal_year')->pluck('fiscal_year'))
            ->unique()
            ->sort()
            ->values();
    }

    private function validateRoi(Request $request): array
    {
        return $request->validate([
            'training_id'         => ['nullable', 'exists:trainings,id'],
            'subsidiary_id'       => ['required', 'exists:subsidiaries,id'],
            'company_id'          => ['nullable', 'exists:companies,id'],
            'total_training_cost' => ['required', 'numeric', 'min:0'],
            'benefit_value'       => ['required', 'numeric', 'min:0'],
            'benefit_type'        => ['required', 'string'],
            'benefit_description' => ['nullable', 'string'],
            'roi_percentage'      => ['nullable', 'numeric'],
            'month'               => ['nullable', 'string'],
            'period_start'        => ['nullable', 'date'],
            'period_end'          => ['nullable', 'date', 'after_or_equal:period_start'],
            'measurement_date'    => ['nullable', 'date'],
            'notes'               => ['nullable', 'string'],
        ]);
    }

    private function redirectToRoiTab(string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.trainings.index', ['tab' => 'roi'])
            ->with('success', $message);
    }
}