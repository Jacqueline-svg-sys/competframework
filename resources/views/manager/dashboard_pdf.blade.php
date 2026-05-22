<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard Report</title>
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
            width: 18%;
            font-weight: 700;
            color: #8B0000;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: .06em;
        }
        .info-table .val { color: #1f2937; font-size: 11px; width: 32%; }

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
            border-top: 3px solid #8B0000;
            border: 1px solid #f3c4c4;
            vertical-align: top;
        }
        .kpi-cell.accent-dark  { border-top: 3px solid #5C0000; border-color: #f3c4c4; }
        .kpi-cell.accent-mid   { border-top: 3px solid #8B0000; border-color: #f3c4c4; }
        .kpi-cell.accent-light { border-top: 3px solid #b91c1c; border-color: #f3c4c4; }
        .kpi-cell.accent-muted { border-top: 3px solid #d97706; border-color: #fef3c7; background: #fffbeb; }
        .kpi-cell.accent-red   { border-top: 3px solid #dc2626; border-color: #fee2e2; background: #fff5f5; }
        .kpi-cell.accent-green { border-top: 3px solid #059669; border-color: #d1fae5; background: #f0fdf4; }

        .kpi-label { font-size: 8px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 4px; }
        .kpi-value { font-size: 24px; font-weight: 700; color: #8B0000; line-height: 1; }
        .kpi-sub   { font-size: 8px; color: #9ca3af; margin-top: 3px; }

        /* ── Statistics block ── */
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
        .badge-green  { background: #d1fae5; color: #065f46; }
        .badge-amber  { background: #fef3c7; color: #92400e; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-gray   { background: #f3f4f6; color: #6b7280; }
        .badge-darkred { background: #8B0000; color: #ffffff; }

        /* ── Department bars ── */
        .dept-row { margin-bottom: 10px; }
        .dept-meta { display: flex; justify-content: space-between; margin-bottom: 3px; font-size: 10px; }
        .dept-bar-bg   { background: #f3e8e8; border-radius: 4px; height: 7px; width: 100%; }
        .dept-bar-fill { height: 7px; border-radius: 4px; }

        /* ── Pending actions ── */
        .action-item {
            padding: 8px 10px;
            border-bottom: 1px solid #f3e8e8;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }
        .action-badge {
            min-width: 22px; height: 22px;
            border-radius: 50%;
            text-align: center;
            line-height: 22px;
            font-size: 9px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .action-badge-amber { background: #fef3c7; color: #92400e; }
        .action-badge-red   { background: #fee2e2; color: #991b1b; }
        .action-title { font-weight: 700; font-size: 10px; color: #1f2937; }
        .action-sub   { font-size: 9px; color: #9ca3af; margin-top: 1px; }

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
        .text-red    { color: #dc2626; }
        .text-green  { color: #059669; }
        .text-amber  { color: #d97706; }
        .text-gray   { color: #9ca3af; }
        .text-darkred { color: #8B0000; }
        .note        { font-size: 9px; color: #9ca3af; font-style: italic; margin-bottom: 6px; }
        .spacer      { height: 6px; }
        .all-clear   { color: #059669; font-weight: 700; font-size: 11px; padding: 12px 0; }
    </style>
</head>
<body>

{{-- ══ HEADER ══ --}}
<div class="header">
    <h1>LMI Competency Framework</h1>
    <p>Manager Dashboard Report</p>
</div>

<div class="body">

    {{-- ══ MANAGER INFORMATION ══ --}}
    @php
        $month     = now()->month;
        $year      = now()->year;
        $quarter   = ceil($month / 3);
        $qStartMonth = ($quarter - 1) * 3 + 1;
        $qEndMonth   = $quarter * 3;
        $qLabel    = 'Q' . $quarter . ' ' . $year;
        $qRange    = \Carbon\Carbon::create($year, $qStartMonth, 1)->format('F')
                   . ' – '
                   . \Carbon\Carbon::create($year, $qEndMonth, 1)->format('F Y');
        $reportPeriod = $qLabel . ' (' . $qRange . ')';
    @endphp

    <div class="section-title">Manager Information</div>
    <hr class="section-rule">
    <table class="info-table">
        <tr>
            <td class="lbl">Manager</td>
            <td class="val">{{ $user->name ?? '—' }}</td>
            <td class="lbl">Report Date</td>
            <td class="val">{{ now()->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="lbl">Report Period</td>
            <td class="val">{{ $reportPeriod }}</td>
            <td class="lbl">Training Threshold</td>
            <td class="val">{{ $trainingThreshold }}</td>
        </tr>
    </table>

    {{-- ══ STATISTICS ══ --}}
    <div class="section-title">Statistics</div>
    <hr class="section-rule">
    <table class="stats-table">
        <tr><td class="s-lbl">Competencies Assessed</td><td class="s-val">{{ $competencyCount }}</td></tr>
        <tr><td class="s-lbl">Average Level</td><td class="s-val">{{ $avgScore ?? 'N/A' }}</td></tr>
        <tr><td class="s-lbl">Completion Rate</td><td class="s-val">{{ $completionRate }}%</td></tr>
        <tr><td class="s-lbl">Assessed Members</td><td class="s-val">{{ $assessedCount }} / {{ $teamCount }}</td></tr>
        <tr><td class="s-lbl">Unassessed Members</td><td class="s-val">{{ $unassessedCount }}</td></tr>
        <tr><td class="s-lbl">Overdue (&gt; 90 days)</td><td class="s-val">{{ $overdueCount }}</td></tr>
        <tr><td class="s-lbl">Training Gaps</td><td class="s-val">{{ $trainingGapCount }}</td></tr>
        <tr><td class="s-lbl">At-Risk Employees</td><td class="s-val">{{ $atRiskEmployees->count() }}</td></tr>
    </table>

    {{-- ══ KPI CARDS ROW 1 ══ --}}
    <div class="section-title" style="margin-top:18px;">Key Performance Indicators</div>
    <hr class="section-rule">
    <table class="kpi-row">
        <tr>
            <td class="kpi-cell accent-dark">
                <div class="kpi-label">Team Members</div>
                <div class="kpi-value">{{ $teamCount }}</div>
            </td>
            <td class="kpi-cell accent-mid">
                <div class="kpi-label">Competencies Tracked</div>
                <div class="kpi-value">{{ $competencyCount }}</div>
            </td>
            <td class="kpi-cell accent-green">
                <div class="kpi-label">Avg. Score</div>
                <div class="kpi-value" style="color:#059669;">{{ $avgScore ?? '—' }}</div>
            </td>
            <td class="kpi-cell accent-light">
                <div class="kpi-label">Completion Rate</div>
                <div class="kpi-value">{{ $completionRate }}<span style="font-size:14px;color:#9ca3af;">%</span></div>
            </td>
        </tr>
    </table>
    <div class="spacer"></div>

    {{-- KPI CARDS ROW 2 --}}
    <table class="kpi-row">
        <tr>
            <td class="kpi-cell accent-mid">
                <div class="kpi-label">Assessed / Total</div>
                <div class="kpi-value">{{ $assessedCount }}<span style="font-size:13px;color:#9ca3af;">/{{ $teamCount }}</span></div>
                @if($unassessedCount > 0)
                    <div class="kpi-sub text-amber">{{ $unassessedCount }} not yet assessed</div>
                @else
                    <div class="kpi-sub text-green">All assessed ✓</div>
                @endif
            </td>
            <td class="kpi-cell accent-red">
                <div class="kpi-label">Overdue (90 days)</div>
                <div class="kpi-value" style="color:#dc2626;">{{ $overdueCount }}</div>
                <div class="kpi-sub text-red">No assessment in 90 days</div>
            </td>
            <td class="kpi-cell accent-muted">
                <div class="kpi-label">Training Gaps</div>
                <div class="kpi-value" style="color:#d97706;">{{ $trainingGapCount }}</div>
                <div class="kpi-sub text-amber">Gaps pending</div>
            </td>
            <td class="kpi-cell accent-red">
                <div class="kpi-label">At-Risk Employees</div>
                <div class="kpi-value" style="color:#dc2626;">{{ $atRiskEmployees->count() }}</div>
                <div class="kpi-sub text-red">Declining scores</div>
            </td>
        </tr>
    </table>

    {{-- ══ COMPETENCY ASSESSMENT SUMMARY ══ --}}
    <div class="section-title">Competency Assessment Summary</div>
    <hr class="section-rule">
    <p class="note">Assessment status per team member</p>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:26%">Employee</th>
                <th style="width:14%">Job Title</th>
                <th style="width:16%">Department</th>
                <th class="center" style="width:10%">Assessed</th>
                <th class="center" style="width:10%">Gaps</th>
                <th class="center" style="width:10%">Avg Score</th>
                <th class="center" style="width:14%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employeeGaps as $row)
                @php
                    $avg = $row['avg_score'];
                    $gaps = $row['gap_count'] ?? 0;
                    if ($avg === null)        { $status = 'No Data';        $badgeClass = 'badge-gray'; }
                    elseif ($gaps > 0)        { $status = 'Needs Training'; $badgeClass = 'badge-red'; }
                    elseif ($avg < $avgScore) { $status = 'Below Avg';      $badgeClass = 'badge-amber'; }
                    else                      { $status = 'On Track';       $badgeClass = 'badge-green'; }
                @endphp
                <tr>
                    <td><strong>{{ $row['employee']->full_name }}</strong></td>
                    <td>{{ $row['employee']->job_title ?? '—' }}</td>
                    <td>{{ $row['employee']->department->name ?? '—' }}</td>
                    <td class="center">
                        @if($row['assessed'] > 0)
                            <span class="badge badge-green">{{ $row['assessed'] }}</span>
                        @else
                            <span class="badge badge-amber">None</span>
                        @endif
                    </td>
                    <td class="center">
                        @if($gaps > 0)
                            <span class="badge badge-red">{{ $gaps }}</span>
                        @else
                            <span class="badge badge-green">0</span>
                        @endif
                    </td>
                    <td class="center"><strong>{{ $avg ?? '—' }}</strong></td>
                    <td class="center"><span class="badge {{ $badgeClass }}">{{ $status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7" class="center text-gray" style="padding:16px;">No team members assigned.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ══ INDIVIDUAL VS TEAM AVERAGE ══ --}}
    <div class="section-title">Individual vs Team Average</div>
    <hr class="section-rule">
    <p class="note">Team avg: <strong>{{ $avgScore ?? '—' }}</strong> &nbsp;·&nbsp; Threshold: <strong>Per grade profile</strong></p>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:40%">Employee</th>
                <th class="center" style="width:20%">Score</th>
                <th class="center" style="width:20%">vs Team</th>
                <th class="center" style="width:20%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($individualVsTeam as $row)
                @php
                    $diff     = $avgScore !== null && $row['avg_score'] !== null
                                ? round($row['avg_score'] - $avgScore, 1) : null;
                    $diffSign = ($diff !== null && $diff > 0) ? '+' : '';
                    $status   = $row['status'] ?? 'No Data';
                    $badgeClass = match($status) {
                        'On Track'       => 'badge-green',
                        'Needs Training' => 'badge-red',
                        'Below Avg'      => 'badge-amber',
                        default          => 'badge-gray',
                    };
                    $diffColor = $diff === null ? '#9ca3af' : ($diff >= 0 ? '#059669' : '#dc2626');
                @endphp
                <tr>
                    <td>{{ $row['name'] }}</td>
                    <td class="center"><strong class="text-darkred">{{ $row['avg_score'] ?? '—' }}</strong></td>
                    <td class="center" style="color:{{ $diffColor }};font-weight:700;">
                        {{ $diff !== null ? $diffSign.$diff : '—' }}
                    </td>
                    <td class="center"><span class="badge {{ $badgeClass }}">{{ $status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4" class="center text-gray" style="padding:16px;">No data available.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ══ DEPARTMENT COMPARISON ══ --}}
    <div class="section-title">Department Comparison</div>
    <hr class="section-rule">
    <p class="note">Average competency score by department (out of 5)</p>
    @forelse($departmentComparison as $dept)
        @php
            $pct   = $dept['avg'] ? min(100, ($dept['avg'] / 5) * 100) : 0;
            $color = $dept['avg'] >= 4 ? '#059669'
                   : ($dept['avg'] >= 3 ? '#8B0000'
                   : ($dept['avg'] >= 2 ? '#d97706' : '#dc2626'));
            $badge = $dept['avg'] >= 4 ? 'badge-green'
                   : ($dept['avg'] >= 3 ? 'badge-darkred'
                   : ($dept['avg'] >= 2 ? 'badge-amber' : 'badge-red'));
        @endphp
        <div class="dept-row">
            <div class="dept-meta">
                <span style="font-weight:600;font-size:10px;">{{ $dept['department'] }}</span>
                <span>
                    <span class="text-gray" style="font-size:9px;">{{ $dept['count'] }} members &nbsp;</span>
                    <span class="badge {{ $badge }}">{{ $dept['avg'] ?? '—' }}</span>
                </span>
            </div>
            <div class="dept-bar-bg">
                <div class="dept-bar-fill" style="width:{{ $pct }}%;background:{{ $color }};"></div>
            </div>
        </div>
    @empty
        <p class="note">No department data available.</p>
    @endforelse

    {{-- ══ TRAINING GAPS ══ --}}
    <div class="section-title">Training Gaps — Top Competencies Needing Work</div>
    <hr class="section-rule">
    <p class="note">Gap = assessment score below the required score for the employee's job grade. Total gaps pending: <strong>{{ $trainingGapCount }}</strong></p>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:60%">Competency</th>
                <th class="center" style="width:20%">Avg Score</th>
                <th class="center" style="width:20%">Employees Affected</th>
            </tr>
        </thead>
        <tbody>
            @forelse($weakestCompetencies as $comp)
                <tr>
                    <td>{{ $comp['name'] }}</td>
                    <td class="center"><span class="badge badge-amber">{{ $comp['avg'] }}</span></td>
                    <td class="center"><span class="badge badge-red">{{ $comp['count'] ?? '—' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="3" class="center text-gray" style="padding:12px;">No training gaps detected.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ══ AT-RISK EMPLOYEES ══ --}}
    <div class="section-title">At-Risk Employees</div>
    <hr class="section-rule">
    <p class="note">Employees with scores declining over their last 3 assessment periods</p>
    @if($atRiskEmployees->count())
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:50%">Employee</th>
                    <th class="center" style="width:25%">Latest Score</th>
                    <th class="center" style="width:25%">Trend (3 periods)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($atRiskEmployees as $emp)
                    <tr>
                        <td><strong>{{ $emp['name'] }}</strong></td>
                        <td class="center text-red"><strong>{{ $emp['latest_score'] }}</strong></td>
                        <td class="center text-red">
                            {{ $emp['trend'] > 0 ? '+' : '' }}{{ $emp['trend'] }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color:#059669;font-weight:700;font-size:11px;padding:8px 0;">✓ No at-risk employees detected.</p>
    @endif

    {{-- ══ PENDING MANAGER ACTIONS ══ --}}
    <div class="section-title">Pending Manager Actions</div>
    <hr class="section-rule">
    @if($unassessedCount == 0 && $overdueCount == 0 && $atRiskEmployees->count() == 0 && $trainingGapCount == 0)
        <p class="all-clear">✓ All clear! No pending actions at this time.</p>
    @else
        @if($unassessedCount > 0)
            <div class="action-item">
                <div class="action-badge action-badge-amber">{{ $unassessedCount }}</div>
                <div>
                    <div class="action-title">Unassessed team members</div>
                    <div class="action-sub">No competency data recorded yet</div>
                </div>
            </div>
        @endif
        @if($overdueCount > 0)
            <div class="action-item">
                <div class="action-badge action-badge-red">{{ $overdueCount }}</div>
                <div>
                    <div class="action-title">Overdue assessments</div>
                    <div class="action-sub">No assessment in the last 90 days</div>
                </div>
            </div>
        @endif
        @if($atRiskEmployees->count() > 0)
            <div class="action-item">
                <div class="action-badge action-badge-red">{{ $atRiskEmployees->count() }}</div>
                <div>
                    <div class="action-title">At-risk employees flagged</div>
                    <div class="action-sub">Declining scores — review recommended</div>
                </div>
            </div>
        @endif
        @if($trainingGapCount > 0)
            <div class="action-item">
                <div class="action-badge action-badge-amber">{{ $trainingGapCount }}</div>
                <div>
                    <div class="action-title">Training gaps to close</div>
                    <div class="action-sub">Score below required level for employee's job grade</div>
                </div>
            </div>
        @endif
    @endif

    {{-- ══ RECENT ACTIVITY ══ --}}
    <div class="section-title">Recent Activity</div>
    <hr class="section-rule">
    <p class="note">Latest 5 assessment updates</p>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:35%">Employee</th>
                <th style="width:40%">Competency</th>
                <th class="center" style="width:15%">Score</th>
                <th class="center" style="width:10%">When</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentActivity as $activity)
                <tr>
                    <td><strong>{{ $activity->employee->full_name ?? '—' }}</strong></td>
                    <td>{{ $activity->competency->sub_competency ?? $activity->competency->name ?? '—' }}</td>
                    <td class="center">
                        <span class="badge badge-darkred">{{ $activity->assessment_score }}</span>
                    </td>
                    <td class="center text-gray">{{ $activity->updated_at->diffForHumans() }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="center text-gray" style="padding:12px;">No assessments recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ══ FOOTER ══ --}}
    <div class="footer">
        LMI Competency Framework &nbsp;·&nbsp; Manager Dashboard Report &nbsp;·&nbsp;
        Generated {{ now()->format('d/m/Y \a\t H:i') }}
        &nbsp;·&nbsp; {{ $reportPeriod }}
        &nbsp;·&nbsp; Manager: {{ $user->name ?? '—' }}
    </div>

</div>
</body>
</html>