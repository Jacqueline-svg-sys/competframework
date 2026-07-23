<?php

namespace App\Http\Controllers\Admin;
use App\Exports\SingleTrainingExport;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Revenue;
use App\Models\Subsidiary;
use App\Models\Training\Training;
use App\Models\TrainingBudget;
use App\Models\TrainingCategory;
use App\Models\TrainingPayment;
use App\Models\TrainingProvider;
use App\Models\TrainingRoi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Exports\TrainingsExport;
use Maatwebsite\Excel\Facades\Excel;

class TrainingController extends Controller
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
        'January'   => 'Q1', 'February'  => 'Q1', 'March'     => 'Q1',
        'April'     => 'Q2', 'May'       => 'Q2', 'June'      => 'Q2',
        'July'      => 'Q3', 'August'    => 'Q3', 'September' => 'Q3',
        'October'   => 'Q4', 'November'  => 'Q4', 'December'  => 'Q4',
    ];

    private const MONTH_FIELD_EXPR = "'January','February','March','April','May','June',"
        . "'July','August','September','October','November','December'";

    // -------------------------------------------------------------------------
    // CRUD Actions
    // -------------------------------------------------------------------------

    public function index(Request $request)
    {
        return view('admin.trainings.index', array_merge(
            $this->getIndexData($request),
            $this->buildRoiAnalytics($request),
        ));
    }

    public function show(Training $training)
    {
        $training->load([
            'category',
            'provider',
            'createdBy',
            'participants.employee',
            'participants.company',
            'participants.subsidiary',
            'participants.department',
            'payments.subsidiary',
            'payments.createdBy',
        ]);

        $existingIds = $training->participants->pluck('employee_id')->filter();

        $employees = Employee::whereNotIn('id', $existingIds)
            ->with(['company', 'subsidiary', 'department'])
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $companies    = Company::orderBy('name')->get();
        $subsidiaries = Subsidiary::orderBy('name')->get();
        $departments  = Department::orderBy('name')->get();

        $paymentSummary = [
            'total_due'         => $training->payments->sum('amount_due'),
            'total_paid'        => $training->payments->sum('amount_paid'),
            'total_outstanding' => $training->payments->sum('outstanding'),
            'paid_count'        => $training->payments->where('status', 'Paid')->count(),
            'partial_count'     => $training->payments->where('status', 'Partial')->count(),
            'pending_count'     => $training->payments->where('status', 'Pending')->count(),
        ];

        return view('admin.trainings.show', compact(
            'training',
            'employees',
            'companies',
            'subsidiaries',
            'departments',
            'paymentSummary',
        ));
    }

    public function create()
    {
        $categories = TrainingCategory::orderBy('name')->get();
        $providers  = TrainingProvider::orderBy('name')->get();

        return view('admin.trainings.create', compact('categories', 'providers'));
    }

    public function store(Request $request)
    {
        $data = $this->validateTraining($request);
        $data['created_by'] = auth()->id();

        Training::create($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Training created successfully.');
    }

    public function edit(Training $training)
    {
        $categories = TrainingCategory::orderBy('name')->get();
        $providers  = TrainingProvider::orderBy('name')->get();

        return view('admin.trainings.edit', compact('training', 'categories', 'providers'));
    }

    public function update(Request $request, Training $training)
    {
        $data = $this->validateTraining($request);
        $training->update($data);

        return redirect()
            ->route('admin.trainings.show', $training)
            ->with('success', 'Training updated successfully.');
    }

    public function destroy(Training $training)
    {
        $training->delete();

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Training deleted successfully.');
    }

    // -------------------------------------------------------------------------
    // Index Data
    // -------------------------------------------------------------------------

    private function getIndexData(Request $request): array
    {
        return [
            'trainings'          => $this->queryTrainings($request)->paginate(15)->withQueryString(),
            'budgets'            => $this->queryBudgets($request)->get(),
            'payments'           => $this->queryPayments($request)->paginate(20)->withQueryString(),
            'revenues'           => $this->queryRevenues($request)->paginate(20)->withQueryString(),
            'rois'               => $this->queryRois($request)->paginate(20)->withQueryString(),
            'subsidiaries'       => Subsidiary::orderBy('name')->get(),
            'companies'          => Company::orderBy('name')->get(),
            'departments'        => Department::orderBy('name')->get(),
            'fiscalYears'        => TrainingBudget::distinct()->orderByDesc('fiscal_year')->pluck('fiscal_year'),
            'paymentFiscalYears' => TrainingPayment::distinct()->orderByDesc('fiscal_year')->pluck('fiscal_year'),
            'revenueFiscalYears' => Revenue::distinct()->orderByDesc('fiscal_year')->pluck('fiscal_year'),
            'allTrainings'       => Training::orderBy('training_title')->get(),
            'benefitTypes'       => TrainingRoi::$benefitTypes,
            'months'             => array_keys(self::MONTH_ORDER),
            'bondPeriods'        => Training::BOND_PERIODS,
        ];
    }

    private function queryTrainings(Request $request)
    {
        return Training::with(['category', 'provider'])
            ->when($request->filled('status'),      fn ($q) => $q->where('status',         $request->status))
            ->when($request->filled('type'),        fn ($q) => $q->where('type',           $request->type))
            ->when($request->filled('sponsorship'), fn ($q) => $q->where('sponsorship',    $request->sponsorship))
            ->when($request->filled('search'),      fn ($q) => $q->where('training_title', 'like', '%' . $request->search . '%'))
            ->when($request->filled('company_id'),  fn ($q) => $q->whereHas('participants', fn ($p) => $p->where('company_id', $request->company_id)))
            ->latest();
    }

    private function queryBudgets(Request $request)
    {
        return TrainingBudget::with('subsidiary')
            ->when($request->filled('fiscal_year'),       fn ($q) => $q->where('fiscal_year',   $request->fiscal_year))
            ->when($request->filled('budget_subsidiary'), fn ($q) => $q->where('subsidiary_id', $request->budget_subsidiary))
            ->when($request->filled('budget_code'),       fn ($q) => $q->where('budget_code',   'like', '%' . $request->budget_code . '%'))
            ->latest();
    }

    private function queryPayments(Request $request)
    {
        return TrainingPayment::with(['subsidiary', 'createdBy'])
            ->when($request->filled('payment_status'),      fn ($q) => $q->where('status',        $request->payment_status))
            ->when($request->filled('payment_subsidiary'),  fn ($q) => $q->where('subsidiary_id', $request->payment_subsidiary))
            ->when($request->filled('payment_fiscal_year'), fn ($q) => $q->where('fiscal_year',   $request->payment_fiscal_year))
            ->when($request->filled('payment_month'),       fn ($q) => $q->where('month',         $request->payment_month))
            ->latest();
    }

    private function queryRevenues(Request $request)
    {
        return Revenue::with(['subsidiary', 'createdBy'])
            ->when($request->filled('revenue_subsidiary'),  fn ($q) => $q->where('subsidiary_id', $request->revenue_subsidiary))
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
            ->latest();
    }

    // -------------------------------------------------------------------------
    // ROI Analytics
    // -------------------------------------------------------------------------

    private function buildRoiAnalytics(Request $request): array
    {
        $activeView      = $request->input('view', 'entire_group');
        $dateRange       = $this->parseDateRange($request);
        $applyDateRange  = $this->makeDateRangeApplicator($dateRange);

        // Group-level
        $roiByMonth   = $this->buildGroupRoiByMonth($applyDateRange);
        $roiByQuarter = $this->rollUpToQuarters($roiByMonth);

        $grandTotalCost    = $roiByMonth->sum('total_cost');
        $grandTotalRevenue = $roiByMonth->sum('total_revenue');
        $grandRoi          = $this->calcRoi($grandTotalCost, $grandTotalRevenue);

        // Subsidiary-level
        $roiBySubsidiaryMonth   = collect();
        $roiBySubsidiaryQuarter = collect();
        $subsidiaryTotals       = collect();

        if ($activeView === 'subsidiary') {
            $roiBySubsidiaryMonth   = $this->buildSubsidiaryRoiByMonth($request, $applyDateRange);
            $roiBySubsidiaryQuarter = $this->rollUpSubsidiariesToQuarters($roiBySubsidiaryMonth);
            $subsidiaryTotals       = $this->rollUpSubsidiaryTotals($roiBySubsidiaryMonth);
        }

        // Company-level
        $roiByCompanyMonth   = collect();
        $roiByCompanyQuarter = collect();
        $companyTotals       = collect();

        if ($activeView === 'company') {
            $roiByCompanyMonth   = $this->buildCompanyRoiByMonth($request, $applyDateRange);
            $roiByCompanyQuarter = $this->rollUpCompaniesToQuarters($roiByCompanyMonth);
            $companyTotals       = $this->rollUpCompanyTotals($roiByCompanyMonth);
        }

        // Summary KPI cards
        $summaryPeriods = match ($activeView) {
            'subsidiary' => $roiBySubsidiaryMonth,
            'company'    => $roiByCompanyMonth,
            default      => $roiByMonth,
        };

        $summaryTotalCost    = $summaryPeriods->sum('total_cost');
        $summaryTotalRevenue = $summaryPeriods->sum('total_revenue');
        $summaryRoi          = $this->calcRoi($summaryTotalCost, $summaryTotalRevenue);

        $periodsWithData        = $summaryPeriods->filter(fn ($r) => $r->roi_percentage !== null);
        $summaryTotalPeriods    = $periodsWithData->count();
        $summaryPositivePeriods = $periodsWithData->filter(fn ($r) => $r->roi_percentage >= 0)->count();

        $summaryLabel = $dateRange['hasDateRange']
            ? "{$dateRange['fromMonth']} {$dateRange['fromYear']} – {$dateRange['toMonth']} {$dateRange['toYear']}"
            : 'All time';

        return [
            'activeView'             => $activeView,
            'hasDateRange'           => $dateRange['hasDateRange'],
            'fromDate'               => $dateRange['fromDate'],
            'toDate'                 => $dateRange['toDate'],
            'fromMonth'              => $dateRange['fromMonth'],
            'fromYear'               => $dateRange['fromYear'],
            'toMonth'                => $dateRange['toMonth'],
            'toYear'                 => $dateRange['toYear'],

            'roiYears'               => $this->getRoiYears(),

            'roiByMonth'             => $roiByMonth,
            'roiByQuarter'           => $roiByQuarter,
            'grandTotalCost'         => $grandTotalCost,
            'grandTotalRevenue'      => $grandTotalRevenue,
            'grandRoi'               => $grandRoi,

            'roiBySubsidiaryMonth'   => $roiBySubsidiaryMonth,
            'roiBySubsidiaryQuarter' => $roiBySubsidiaryQuarter,
            'subsidiaryTotals'       => $subsidiaryTotals,

            'roiByCompanyMonth'      => $roiByCompanyMonth,
            'roiByCompanyQuarter'    => $roiByCompanyQuarter,
            'companyTotals'          => $companyTotals,

            'summaryTotalCost'       => $summaryTotalCost,
            'summaryTotalRevenue'    => $summaryTotalRevenue,
            'summaryRoi'             => $summaryRoi,
            'summaryLabel'           => $summaryLabel,
            'summaryTotalPeriods'    => $summaryTotalPeriods,
            'summaryPositivePeriods' => $summaryPositivePeriods,
        ];
    }

    // -------------------------------------------------------------------------
    // Group-Level ROI
    // -------------------------------------------------------------------------

    private function buildGroupRoiByMonth(callable $applyDateRange): Collection
    {
        $revenueByMonth = $applyDateRange(
            DB::table('revenues')
                ->select('fiscal_year', 'month', DB::raw('SUM(revenue) as total_revenue'))
        )->groupBy('fiscal_year', 'month')
         ->get()
         ->keyBy(fn ($r) => "{$r->fiscal_year}|{$r->month}");

        $costByMonth = $applyDateRange(
            DB::table('trainings')
                ->select(
                    'fiscal_year', 'month',
                    DB::raw('SUM(total_cost) as total_cost'),
                    DB::raw('COUNT(*) as training_count')
                )
                ->whereNotNull('fiscal_year')
                ->whereNotNull('month')
                ->whereNull('deleted_at')
        )->groupBy('fiscal_year', 'month')
         ->get()
         ->keyBy(fn ($r) => "{$r->fiscal_year}|{$r->month}");

        return collect($revenueByMonth->keys())
            ->merge($costByMonth->keys())
            ->unique()
            ->map(function ($key) use ($revenueByMonth, $costByMonth) {
                [$fy, $month] = explode('|', $key);
                $rev  = $revenueByMonth->get($key);
                $cost = $costByMonth->get($key);

                $totalRevenue = $rev  ? (float) $rev->total_revenue : 0.0;
                $totalCost    = $cost ? (float) $cost->total_cost   : 0.0;

                return (object) [
                    'fiscal_year'    => $fy,
                    'month'          => $month,
                    'month_order'    => self::MONTH_ORDER[$month] ?? 99,
                    'quarter'        => self::QUARTER_MAP[$month] ?? 'Q?',
                    'quarter_label'  => self::QUARTER_MAP[$month] ?? 'Q?',
                    'total_revenue'  => $totalRevenue,
                    'total_cost'     => $totalCost,
                    'roi_percentage' => $this->calcRoi($totalCost, $totalRevenue),
                    'training_count' => (int) ($cost?->training_count ?? 0),
                ];
            })
            ->sortBy([['fiscal_year', 'asc'], ['month_order', 'asc']])
            ->values();
    }

    // -------------------------------------------------------------------------
    // Subsidiary-Level ROI
    // -------------------------------------------------------------------------

    private function buildSubsidiaryRoiByMonth(Request $request, callable $applyDateRange): Collection
    {
        $revQuery = DB::table('revenues as r')
            ->join('subsidiaries as s', 's.id', '=', 'r.subsidiary_id')
            ->select('s.id as subsidiary_id', 's.name as subsidiary_name', 'r.fiscal_year', 'r.month', DB::raw('SUM(r.revenue) as total_revenue'));

        if ($request->filled('subsidiary_id')) {
            $revQuery->where('r.subsidiary_id', $request->subsidiary_id);
        }

        $revenueByMonth = $applyDateRange($revQuery, 'r.fiscal_year', 'r.month')
            ->groupBy('s.id', 's.name', 'r.fiscal_year', 'r.month')
            ->get()
            ->keyBy(fn ($r) => "{$r->subsidiary_id}|{$r->fiscal_year}|{$r->month}");

        $inner = DB::table('training_participants as tp')
            ->join('companies as c',    'c.id', '=', 'tp.company_id')
            ->join('subsidiaries as s', 's.id', '=', 'c.subsidiary_id')
            ->join('trainings as t',    't.id', '=', 'tp.training_id')
            ->select('s.id as subsidiary_id', 's.name as subsidiary_name', 't.fiscal_year', 't.month', 't.id as training_id', 't.total_cost')
            ->whereNotNull('t.fiscal_year')->whereNotNull('t.month')
            ->whereNotNull('tp.company_id')->whereNull('t.deleted_at');

        if ($request->filled('subsidiary_id')) {
            $inner->where('s.id', $request->subsidiary_id);
        }

        $inner = $applyDateRange($inner, 't.fiscal_year', 't.month');

        $costByMonth = DB::table(DB::raw("({$inner->distinct()->toSql()}) as deduped"))
            ->mergeBindings($inner)
            ->select('subsidiary_id', 'subsidiary_name', 'fiscal_year', 'month', DB::raw('SUM(total_cost) as total_cost'), DB::raw('COUNT(DISTINCT training_id) as training_count'))
            ->groupBy('subsidiary_id', 'subsidiary_name', 'fiscal_year', 'month')
            ->get()
            ->keyBy(fn ($r) => "{$r->subsidiary_id}|{$r->fiscal_year}|{$r->month}");

        return collect($revenueByMonth->keys())
            ->merge($costByMonth->keys())
            ->unique()
            ->map(function ($key) use ($revenueByMonth, $costByMonth) {
                [$subId, $fy, $month] = explode('|', $key);
                $rev  = $revenueByMonth->get($key);
                $cost = $costByMonth->get($key);

                $totalRevenue = $rev  ? (float) $rev->total_revenue : 0.0;
                $totalCost    = $cost ? (float) $cost->total_cost   : 0.0;

                return (object) [
                    'subsidiary_id'   => $subId,
                    'subsidiary_name' => $rev?->subsidiary_name ?? $cost?->subsidiary_name ?? '—',
                    'fiscal_year'     => $fy,
                    'month'           => $month,
                    'month_order'     => self::MONTH_ORDER[$month] ?? 99,
                    'quarter'         => self::QUARTER_MAP[$month] ?? 'Q?',
                    'quarter_label'   => self::QUARTER_MAP[$month] ?? 'Q?',
                    'total_revenue'   => $totalRevenue,
                    'total_cost'      => $totalCost,
                    'roi_percentage'  => $this->calcRoi($totalCost, $totalRevenue),
                    'training_count'  => (int) ($cost?->training_count ?? 0),
                ];
            })
            ->sortBy([['subsidiary_name', 'asc'], ['fiscal_year', 'asc'], ['month_order', 'asc']])
            ->values();
    }

    // -------------------------------------------------------------------------
    // Company-Level ROI
    // -------------------------------------------------------------------------

    private function buildCompanyRoiByMonth(Request $request, callable $applyDateRange): Collection
    {
        $revQuery = DB::table('revenues as r')
            ->join('companies as c', 'c.id', '=', 'r.company_id')
            ->select('c.id as company_id', 'c.name as company_name', 'r.fiscal_year', 'r.month', DB::raw('SUM(r.revenue) as total_revenue'))
            ->whereNotNull('r.company_id');

        if ($request->filled('company_id')) {
            $revQuery->where('c.id', $request->company_id);
        }

        $revenueByMonth = $applyDateRange($revQuery, 'r.fiscal_year', 'r.month')
            ->groupBy('c.id', 'c.name', 'r.fiscal_year', 'r.month')
            ->get()
            ->keyBy(fn ($r) => "{$r->company_id}|{$r->fiscal_year}|{$r->month}");

        $inner = DB::table('training_participants as tp')
            ->join('companies as c', 'c.id', '=', 'tp.company_id')
            ->join('trainings as t',  't.id', '=', 'tp.training_id')
            ->select('c.id as company_id', 'c.name as company_name', 't.fiscal_year', 't.month', 't.id as training_id', 't.total_cost')
            ->whereNotNull('t.fiscal_year')->whereNotNull('t.month')
            ->whereNotNull('tp.company_id')->whereNull('t.deleted_at');

        if ($request->filled('company_id')) {
            $inner->where('c.id', $request->company_id);
        }

        $inner = $applyDateRange($inner, 't.fiscal_year', 't.month');

        $costByMonth = DB::table(DB::raw("({$inner->distinct()->toSql()}) as deduped"))
            ->mergeBindings($inner)
            ->select('company_id', 'company_name', 'fiscal_year', 'month', DB::raw('SUM(total_cost) as total_cost'), DB::raw('COUNT(DISTINCT training_id) as training_count'))
            ->groupBy('company_id', 'company_name', 'fiscal_year', 'month')
            ->get()
            ->keyBy(fn ($r) => "{$r->company_id}|{$r->fiscal_year}|{$r->month}");

        return collect($revenueByMonth->keys())
            ->merge($costByMonth->keys())
            ->unique()
            ->map(function ($key) use ($revenueByMonth, $costByMonth) {
                [$companyId, $fy, $month] = explode('|', $key);
                $rev  = $revenueByMonth->get($key);
                $cost = $costByMonth->get($key);

                $totalRevenue = $rev  ? (float) $rev->total_revenue : 0.0;
                $totalCost    = $cost ? (float) $cost->total_cost   : 0.0;

                return (object) [
                    'company_id'     => $companyId,
                    'company_name'   => $rev?->company_name ?? $cost?->company_name ?? '—',
                    'fiscal_year'    => $fy,
                    'month'          => $month,
                    'month_order'    => self::MONTH_ORDER[$month] ?? 99,
                    'quarter'        => self::QUARTER_MAP[$month] ?? 'Q?',
                    'quarter_label'  => self::QUARTER_MAP[$month] ?? 'Q?',
                    'total_revenue'  => $totalRevenue,
                    'total_cost'     => $totalCost,
                    'roi_percentage' => $this->calcRoi($totalCost, $totalRevenue),
                    'training_count' => (int) ($cost?->training_count ?? 0),
                ];
            })
            ->sortBy([['company_name', 'asc'], ['fiscal_year', 'asc'], ['month_order', 'asc']])
            ->values();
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
                    'quarter'        => $quarter,
                    'quarter_label'  => $quarter,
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
            ->map(function (Collection $rows) {
                $totalCost    = $rows->sum('total_cost');
                $totalRevenue = $rows->sum('total_revenue');

                return (object) [
                    'subsidiary_id'   => $rows->first()->subsidiary_id,
                    'subsidiary_name' => $rows->first()->subsidiary_name,
                    'fiscal_year'     => $rows->first()->fiscal_year,
                    'quarter'         => $rows->first()->quarter,
                    'quarter_label'   => $rows->first()->quarter_label,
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
            ->map(function (Collection $rows) {
                $totalCost    = $rows->sum('total_cost');
                $totalRevenue = $rows->sum('total_revenue');

                return (object) [
                    'company_id'     => $rows->first()->company_id,
                    'company_name'   => $rows->first()->company_name,
                    'fiscal_year'    => $rows->first()->fiscal_year,
                    'quarter'        => $rows->first()->quarter,
                    'quarter_label'  => $rows->first()->quarter_label,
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
    // Utility Helpers
    // -------------------------------------------------------------------------

    private function parseDateRange(Request $request): array
    {
        $year        = $request->input('year');
        $fromDateRaw = $request->input('from_date');
        $toDateRaw   = $request->input('to_date');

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
            'hasDateRange' => $hasDateRange,
            'year'         => $year,
            'fromDate'     => $fromDate,
            'toDate'       => $toDate,
            'fromMonth'    => $fromDate?->format('F'),
            'fromYear'     => $fromDate?->year,
            'toMonth'      => $toDate?->format('F'),
            'toYear'       => $toDate?->year,
            'monthNames'   => $monthNames,
            'fiscalYears'  => $fiscalYears,
        ];
    }

    private function makeDateRangeApplicator(array $dateRange): callable
    {
        return function ($query, string $yearCol = 'fiscal_year', string $monthCol = 'month') use ($dateRange) {
            if (! $dateRange['hasDateRange']) {
                return $query;
            }

            return $query
                ->whereIn($monthCol, $dateRange['monthNames'])
                ->whereIn($yearCol, $dateRange['fiscalYears']);
        };
    }

    private function getRoiYears(): Collection
    {
        $trainingYears = DB::table('trainings')
            ->whereNull('deleted_at')
            ->whereNotNull('fiscal_year')
            ->distinct()
            ->pluck('fiscal_year');

        $revenueYears = DB::table('revenues')
            ->whereNotNull('fiscal_year')
            ->distinct()
            ->pluck('fiscal_year');

        return $trainingYears
            ->merge($revenueYears)
            ->unique()
            ->sortDesc()
            ->values();
    }

    private function calcRoi(float $cost, float $revenue): ?float
    {
        if ($cost <= 0) {
            return null;
        }

        return round((($revenue - $cost) / $cost) * 100, 2);
    }

    // -------------------------------------------------------------------------
    // Validation
    // -------------------------------------------------------------------------

    private function validateTraining(Request $request): array
    {
        return $request->validate([
            'training_title'         => 'required|string|max:255',
            'training_place'         => 'nullable|string|max:255',
            'type'                   => 'required|in:On-the-Job,Classroom Training,Mentorship,Coaching,Shadowing,Onboarding',
            'mode_of_training'       => 'required|in:In-Person,Virtual (Teams),E-Learning (Udemy),Hybrid,Other',
            'sponsorship'            => 'required|in:Sponsored,Non-Sponsored',
            'bond_period'            => 'nullable|required_if:sponsorship,Sponsored|in:3_months,6_months,1_year,2_years,3_years,4_years,5_years',
            'status'                 => 'required|in:Upcoming,Ongoing,Completed',
            'training_category_id'   => 'nullable|exists:training_categories,id',
            'training_provider_id'   => 'nullable|exists:training_providers,id',
            'training_date'          => 'nullable|date',
            'end_date'               => 'nullable|date',
            'month'                  => 'nullable|string|max:50',
            'fiscal_year'            => 'nullable|string|max:20',
            'duration'               => 'nullable|string|max:100',
            'hours'                  => 'nullable|numeric|min:0',
            'no_of_participants'     => 'nullable|integer|min:1',
            'cost_per_participant'   => 'nullable|numeric|min:0',
            'budget_code'            => 'nullable|string|max:100',
            'venue_cost'             => 'nullable|numeric|min:0',
            'material_cost'          => 'nullable|numeric|min:0',
            'facilitator_cost'       => 'nullable|numeric|min:0',
            'travel_cost'            => 'nullable|numeric|min:0',
            'food_water_cost'        => 'nullable|numeric|min:0',
            'other_direct_cost'      => 'nullable|numeric|min:0',
            'total_direct_cost'      => 'nullable|numeric|min:0',
            'lost_productivity_cost' => 'nullable|numeric|min:0',
            'management_time_cost'   => 'nullable|numeric|min:0',
            'other_indirect_cost'    => 'nullable|numeric|min:0',
            'total_indirect_cost'    => 'nullable|numeric|min:0',
            'total_cost'             => 'nullable|numeric|min:0',
            'cost_per_head'          => 'nullable|numeric|min:0',
            'purpose_objectives'     => 'nullable|string',
            'notes'                  => 'nullable|string',
        ]);
    }

    public function export(Request $request)
    {
        return Excel::download(
            new TrainingsExport(
                search:      $request->search,
                status:      $request->status,
                type:        $request->type,
                sponsorship: $request->sponsorship,
                companyId:   $request->filled('company_id') ? (int) $request->company_id : null,
            ),
            'trainings-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportSingle(Training $training)
    {
        $training->load(['category', 'provider', 'createdBy', 'participants.employee', 'participants.company', 'participants.subsidiary', 'participants.department']);

        $filename = \Str::slug($training->training_title) . '-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new SingleTrainingExport($training), $filename);
    }

    public function sendReminder(Request $request, Training $training)
    {
        $request->validate([
            'reminder_type' => 'required|in:both,report,evaluation',
        ]);

        return back()->with('success', 'Reminder sent successfully.');
    }
}