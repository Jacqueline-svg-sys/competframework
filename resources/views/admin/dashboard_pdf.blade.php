<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            background: #ffffff;
        }

        /* ── Header ── */
        .header {
            background: #8B0000;
            color: #ffffff;
            text-align: center;
            padding: 28px 24px 22px;
        }
        .header h1 { font-size: 22px; font-weight: 700; margin-bottom: 6px; letter-spacing: 0.3px; }
        .header p  { font-size: 13px; opacity: .88; }

        /* ── Page body ── */
        .body { padding: 24px 28px; }

        /* ── Section headings ── */
        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #8B0000;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin: 22px 0 4px;
        }
        .section-rule {
            border: none;
            border-top: 2px solid #8B0000;
            margin-bottom: 10px;
        }

        /* ── Info grid ── */
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        .info-table td { padding: 5px 0; vertical-align: top; }
        .info-table .lbl {
            width: 14%;
            font-weight: 700;
            color: #8B0000;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .info-table .val { color: #1f2937; font-size: 11px; width: 22%; }

        /* ── KPI cards ── */
        .kpi-row {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin-bottom: 6px;
        }
        .kpi-cell {
            width: 25%;
            background: #fff8f8;
            border-radius: 8px;
            padding: 12px 10px 10px;
            text-align: center;
            border: 1px solid #f3c4c4;
            vertical-align: top;
        }
        .kpi-cell.accent-dark   { border-top: 3px solid #5C0000; }
        .kpi-cell.accent-mid    { border-top: 3px solid #8B0000; }
        .kpi-cell.accent-light  { border-top: 3px solid #b91c1c; }
        .kpi-cell.accent-muted  { border-top: 3px solid #d97706; border-color: #fef3c7; background: #fffbeb; }
        .kpi-cell.accent-red    { border-top: 3px solid #dc2626; border-color: #fee2e2; background: #fff5f5; }
        .kpi-cell.accent-green  { border-top: 3px solid #059669; border-color: #d1fae5; background: #f0fdf4; }

        .kpi-label { font-size: 8px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 4px; }
        .kpi-value { font-size: 24px; font-weight: 700; color: #8B0000; line-height: 1; }
        .kpi-sub   { font-size: 8px; color: #9ca3af; margin-top: 3px; }

        /* ── Stats block ── */
        .stats-table { width: 60%; border-collapse: collapse; }
        .stats-table tr:nth-child(even) td { background: #fff8f8; }
        .stats-table tr:nth-child(odd)  td { background: #ffffff; }
        .stats-table td { padding: 5px 8px; border-bottom: 1px solid #f3f4f6; }
        .stats-table .s-lbl { font-weight: 700; color: #6b7280; font-size: 10px; width: 62%; }
        .stats-table .s-val { color: #8B0000; font-size: 11px; font-weight: 700; }

        /* ── Data tables ── */
        .data-table { width: 100%; border-collapse: collapse; margin-top: 4px; }
        .data-table thead tr { background: #8B0000; color: #fff; }
        .data-table th {
            padding: 8px 10px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            text-align: left;
        }
        .data-table th.center, .data-table td.center { text-align: center; }
        .data-table th.right,  .data-table td.right  { text-align: right; }
        .data-table tbody tr:nth-child(even) { background: #fff8f8; }
        .data-table tbody tr:nth-child(odd)  { background: #ffffff; }
        .data-table td { padding: 7px 10px; font-size: 10px; border-bottom: 1px solid #f3e8e8; }

        /* ── Status badges ── */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }
        .badge-green   { background: #d1fae5; color: #065f46; }
        .badge-amber   { background: #fef3c7; color: #92400e; }
        .badge-red     { background: #fee2e2; color: #991b1b; }
        .badge-gray    { background: #f3f4f6; color: #6b7280; }
        .badge-darkred { background: #8B0000; color: #ffffff; }
        .badge-blue    { background: #dbeafe; color: #1e40af; }

        /* ── Department bars ── */
        .dept-row { margin-bottom: 10px; }
        .dept-meta { display: flex; justify-content: space-between; margin-bottom: 3px; font-size: 10px; }
        .dept-bar-bg   { background: #f3e8e8; border-radius: 4px; height: 7px; width: 100%; }
        .dept-bar-fill { height: 7px; border-radius: 4px; }

        /* ── Gap bar ── */
        .gap-bar-wrap { display: inline-block; width: 80px; vertical-align: middle; }
        .gap-bar-bg   { background: #f3e8e8; border-radius: 3px; height: 5px; }
        .gap-bar-fill { height: 5px; border-radius: 3px; background: #dc2626; }

        /* ── Footer ── */
        .footer {
            text-align: center;
            font-size: 8px;
            color: #9ca3af;
            border-top: 1px solid #f3e8e8;
            padding-top: 10px;
            margin-top: 24px;
        }

        /* ── Utility ── */
        .text-red     { color: #dc2626; }
        .text-green   { color: #059669; }
        .text-amber   { color: #d97706; }
        .text-gray    { color: #9ca3af; }
        .text-darkred { color: #8B0000; }
        .note         { font-size: 9px; color: #9ca3af; font-style: italic; margin-bottom: 6px; }
        .spacer       { height: 6px; }
    </style>
</head>
<body>

{{-- ══ HEADER ══ --}}
<div class="header">
    <h1>LMI Competency Framework</h1>
    <p>Admin Dashboard Report</p>
</div>

<div class="body">

    {{-- ══ REPORT INFORMATION ══ --}}
    <div class="section-title">Report Information</div>
    <hr class="section-rule">
    <table class="info-table">
        <tr>
            <td class="lbl">Admin</td>
            <td class="val">{{ $user->name ?? '—' }}</td>
            <td class="lbl">Report Date</td>
            <td class="val">{{ now()->format('d/m/Y') }}</td>
            <td class="lbl">Report Period</td>
            <td class="val">{{ $reportPeriod }}</td>
        </tr>
        <tr>
            <td class="lbl">Subsidiary</td>
            <td class="val">{{ $filterLabels['subsidiary'] }}</td>
            <td class="lbl">Company</td>
            <td class="val">{{ $filterLabels['company'] }}</td>
            <td class="lbl">Department</td>
            <td class="val">{{ $filterLabels['department'] }}</td>
        </tr>
        <tr>
            <td class="lbl">Job Grade</td>
            <td class="val">{{ $filterLabels['job_grade'] }}</td>
            <td class="lbl"></td><td class="val"></td>
            <td class="lbl"></td><td class="val"></td>
        </tr>
    </table>

    {{-- ══ STATISTICS ══ --}}
    <div class="section-title">Statistics</div>
    <hr class="section-rule">
    <table class="stats-table">
        <tr><td class="s-lbl">Total Employees</td>        <td class="s-val">{{ $totalEmployees }}</td></tr>
        <tr><td class="s-lbl">Competencies Tracked</td>   <td class="s-val">{{ $competencyData->count() }}</td></tr>
        <tr><td class="s-lbl">Departments</td>             <td class="s-val">{{ $deptData->count() }}</td></tr>
        <tr><td class="s-lbl">Overall Avg. Score</td>      <td class="s-val">{{ $overallAvgScore ?? 'N/A' }}</td></tr>
        <tr><td class="s-lbl">Total Assessments</td>       <td class="s-val">{{ $totalAssessments }}</td></tr>
        <tr><td class="s-lbl">Competencies With Gaps</td>  <td class="s-val">{{ $competenciesWithGaps }}</td></tr>
        <tr><td class="s-lbl">Depts Below Required</td>    <td class="s-val">{{ $deptsBelowRequired }}</td></tr>
    </table>

    {{-- ══ KPI CARDS ROW 1 ══ --}}
    <div class="section-title" style="margin-top:18px;">Key Performance Indicators</div>
    <hr class="section-rule">
    <table class="kpi-row">
        <tr>
            <td class="kpi-cell accent-dark">
                <div class="kpi-label">Total Employees</div>
                <div class="kpi-value">{{ $totalEmployees }}</div>
            </td>
            <td class="kpi-cell accent-mid">
                <div class="kpi-label">Competencies Tracked</div>
                <div class="kpi-value">{{ $competencyData->count() }}</div>
            </td>
            <td class="kpi-cell accent-light">
                <div class="kpi-label">Departments</div>
                <div class="kpi-value">{{ $deptData->count() }}</div>
            </td>
            <td class="kpi-cell accent-green">
                <div class="kpi-label">Overall Avg. Score</div>
                <div class="kpi-value" style="color:#059669;">{{ $overallAvgScore ?? '—' }}</div>
                <div class="kpi-sub">out of 5.0</div>
            </td>
        </tr>
    </table>
    <div class="spacer"></div>

    {{-- KPI CARDS ROW 2 --}}
    <table class="kpi-row">
        <tr>
            <td class="kpi-cell accent-mid">
                <div class="kpi-label">Total Assessments</div>
                <div class="kpi-value">{{ $totalAssessments }}</div>
                <div class="kpi-sub text-gray">records across all staff</div>
            </td>
            <td class="kpi-cell accent-red">
                <div class="kpi-label">Competencies With Gaps</div>
                <div class="kpi-value" style="color:#dc2626;">{{ $competenciesWithGaps }}</div>
                <div class="kpi-sub text-red">below required level</div>
            </td>
            <td class="kpi-cell accent-muted">
                <div class="kpi-label">Depts Below Required</div>
                <div class="kpi-value" style="color:#d97706;">{{ $deptsBelowRequired }}</div>
                <div class="kpi-sub text-amber">need attention</div>
            </td>
            <td class="kpi-cell accent-red">
                <div class="kpi-label">Largest Gap</div>
                <div class="kpi-value" style="color:#dc2626;">{{ $largestGap ?? '—' }}</div>
                <div class="kpi-sub text-red">{{ $largestGapName ?? '' }}</div>
            </td>
        </tr>
    </table>

    {{-- ══ COMPETENCY GAP ANALYSIS ══ --}}
    <div class="section-title">Competency Gap Analysis</div>
    <hr class="section-rule">
    <p class="note">Required vs actual average score per sub-competency. Gap = Required − Actual. Positive gap = training needed.</p>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:38%">Sub-Competency</th>
                <th class="center" style="width:14%">Required</th>
                <th class="center" style="width:14%">Actual</th>
                <th class="center" style="width:14%">Gap</th>
                <th class="center" style="width:20%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($competencyData as $row)
                @php
                    $gap = $row->gap;
                    if ($gap === null)     { $status = 'No Data';    $badgeClass = 'badge-gray'; }
                    elseif ($gap <= 0)     { $status = 'Met ✓';      $badgeClass = 'badge-green'; }
                    elseif ($gap < 0.5)   { $status = 'Minor Gap';  $badgeClass = 'badge-amber'; }
                    else                  { $status = 'Needs Work'; $badgeClass = 'badge-red'; }

                    $gapColor = $gap === null ? '#9ca3af' : ($gap <= 0 ? '#059669' : ($gap < 0.5 ? '#d97706' : '#dc2626'));
                @endphp
                <tr>
                    <td><strong>{{ $row->competency }}</strong></td>
                    <td class="center">{{ $row->required_score ?? '—' }}</td>
                    <td class="center">
                        <strong class="text-darkred">{{ $row->actual_score ?? '—' }}</strong>
                    </td>
                    <td class="center" style="color:{{ $gapColor }}; font-weight:700;">
                        @if($gap !== null)
                            {{ $gap > 0 ? '+' : '' }}{{ $gap }}
                        @else
                            —
                        @endif
                    </td>
                    <td class="center">
                        <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="center text-gray" style="padding:16px;">No competency data available.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ══ DEPARTMENT PERFORMANCE ══ --}}
    <div class="section-title">Department Performance</div>
    <hr class="section-rule">
    <p class="note">Average required vs actual competency score by department (out of 5)</p>

    @forelse($deptData as $dept)
        @php
            $pctRequired = $dept->avg_required ? min(100, ($dept->avg_required / 5) * 100) : 0;
            $pctActual   = $dept->avg_actual   ? min(100, ($dept->avg_actual   / 5) * 100) : 0;
            $gap         = $dept->avg_gap;
            $barColor = $dept->avg_actual >= 4 ? '#059669'
                      : ($dept->avg_actual >= 3 ? '#8B0000'
                      : ($dept->avg_actual >= 2 ? '#d97706' : '#dc2626'));
            $badge = $dept->avg_actual >= 4 ? 'badge-green'
                   : ($dept->avg_actual >= 3 ? 'badge-darkred'
                   : ($dept->avg_actual >= 2 ? 'badge-amber' : 'badge-red'));
        @endphp
        <div class="dept-row">
            <div class="dept-meta">
                <span style="font-weight:600;font-size:10px;">{{ $dept->department }}</span>
                <span>
                    <span class="text-gray" style="font-size:9px;">
                        avg required: {{ $dept->avg_required ?? '—' }} &nbsp;|&nbsp;
                        avg actual: <span class="badge {{ $badge }}">{{ $dept->avg_actual ?? '—' }}</span>
                        &nbsp;|&nbsp;
                        gap:
                        <span style="font-weight:700;color:{{ $gap > 0 ? '#dc2626' : '#059669' }};">
                            {{ $gap !== null ? ($gap > 0 ? '+' : '') . $gap : '—' }}
                        </span>
                    </span>
                </span>
            </div>
            {{-- Required bar (faint) --}}
            <div class="dept-bar-bg" style="margin-bottom:2px;">
                <div class="dept-bar-fill" style="width:{{ $pctRequired }}%;background:#f3c4c4;"></div>
            </div>
            {{-- Actual bar --}}
            <div class="dept-bar-bg">
                <div class="dept-bar-fill" style="width:{{ $pctActual }}%;background:{{ $barColor }};"></div>
            </div>
        </div>
    @empty
        <p class="note">No department data available.</p>
    @endforelse

    {{-- ── Department detail table ── --}}
    <div class="spacer"></div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:30%">Department</th>
                <th class="center" style="width:12%">Avg Required</th>
                <th class="center" style="width:12%">Avg Actual</th>
                <th class="center" style="width:12%">Avg Gap</th>
                <th class="center" style="width:14%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($deptData as $dept)
                @php
                    $g = $dept->avg_gap;
                    if ($g === null)     { $st = 'No Data';    $bc = 'badge-gray'; }
                    elseif ($g <= 0)     { $st = 'On Track';   $bc = 'badge-green'; }
                    elseif ($g < 0.5)   { $st = 'Minor Gap';  $bc = 'badge-amber'; }
                    else                { $st = 'Gap Found';  $bc = 'badge-red'; }
                    $gc = $g === null ? '#9ca3af' : ($g <= 0 ? '#059669' : ($g < 0.5 ? '#d97706' : '#dc2626'));
                @endphp
                <tr>
                    <td><strong>{{ $dept->department }}</strong></td>
                    <td class="center">{{ $dept->avg_required ?? '—' }}</td>
                    <td class="center"><strong class="text-darkred">{{ $dept->avg_actual ?? '—' }}</strong></td>
                    <td class="center" style="color:{{ $gc }};font-weight:700;">
                        {{ $g !== null ? ($g > 0 ? '+' : '') . $g : '—' }}
                    </td>
                    <td class="center"><span class="badge {{ $bc }}">{{ $st }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="center text-gray" style="padding:16px;">No data available.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ══ EMPLOYEE LIST ══ --}}
    <div class="section-title">Employee List</div>
    <hr class="section-rule">
    <p class="note">All employees matching the applied filters ({{ $totalEmployees }} total)</p>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:28%">Employee</th>
                <th style="width:20%">Job Grade</th>
                <th style="width:18%">Department</th>
                <th style="width:17%">Company</th>
                <th style="width:17%">Subsidiary</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $emp)
                <tr>
                    <td><strong>{{ $emp->first_name }} {{ $emp->last_name }}</strong></td>
                    <td>
                        @if($emp->job_grade)
                            <span class="badge badge-blue">{{ $emp->job_grade }}</span>
                        @else
                            <span class="text-gray">—</span>
                        @endif
                    </td>
                    <td>{{ $emp->department->name ?? '—' }}</td>
                    <td>{{ $emp->company->name ?? '—' }}</td>
                    <td>{{ $emp->subsidiary->name ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="center text-gray" style="padding:16px;">No employees found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ══ FOOTER ══ --}}
    <div class="footer">
        LMI Competency Framework &nbsp;·&nbsp; Admin Dashboard Report &nbsp;·&nbsp;
        Generated {{ now()->format('d/m/Y \a\t H:i') }}
        &nbsp;·&nbsp; {{ $reportPeriod }}
        &nbsp;·&nbsp; Admin: {{ $user->name ?? '—' }}
    </div>

</div>
</body>
</html>