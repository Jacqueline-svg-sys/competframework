<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Training Dashboard Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #1f2937;
            background: #fff;
        }

        /* ── Header ── */
        .report-header {
            background-color: #8B0000;
            color: #fff;
            padding: 14px 20px;
            margin-bottom: 16px;
        }
        .report-header h1 { font-size: 16px; font-weight: bold; letter-spacing: 1px; }
        .report-header p  { font-size: 9px; margin-top: 3px; opacity: 0.85; }

        /* ── Section titles ── */
        .section-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8B0000;
            border-bottom: 1px solid #8B0000;
            padding-bottom: 3px;
            margin: 14px 0 6px;
        }

        /* ── Tables ── */
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        thead tr { background-color: #8B0000; color: #fff; }
        thead th {
            padding: 5px 8px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
        tbody td {
            padding: 4px 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 9px;
        }
        tfoot td {
            padding: 5px 8px;
            font-size: 9px;
            font-weight: bold;
            border-top: 2px solid #e5e7eb;
            background-color: #f3f4f6;
        }

        /* ── KPI grid ── */
        .kpi-grid { width: 100%; margin-bottom: 10px; border-collapse: separate; border-spacing: 4px; }
        .kpi-grid td {
            padding: 8px 10px;
            border: 1px solid #e5e7eb;
            text-align: center;
            vertical-align: top;
            background: #f9fafb;
        }
        .kpi-label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
        }
        .kpi-value {
            font-size: 13px;
            font-weight: bold;
            color: #1f2937;
            margin-top: 3px;
        }
        .kpi-value.red     { color: #8B0000; }
        .kpi-value.green   { color: #16a34a; }
        .kpi-value.blue    { color: #2563eb; }
        .kpi-value.purple  { color: #7c3aed; }

        /* ── ROI badge ── */
        .roi-positive { color: #16a34a; font-weight: bold; }
        .roi-negative { color: #8B0000; font-weight: bold; }

        /* ── Two-column layout ── */
        .two-col { width: 100%; border-collapse: separate; border-spacing: 0; }
        .two-col > tbody > tr > td { width: 50%; vertical-align: top; padding-right: 8px; }
        .two-col > tbody > tr > td:last-child { padding-right: 0; padding-left: 8px; }

        /* ── Footer ── */
        .report-footer {
            margin-top: 16px;
            border-top: 1px solid #e5e7eb;
            padding-top: 6px;
            font-size: 8px;
            color: #9ca3af;
            text-align: right;
        }
    </style>
</head>
<body>

    {{-- ── Header ── --}}
    <div class="report-header">
        <h1>LMI Elevate360 &mdash; Training Dashboard</h1>
        <p>
            {{ $reportLabel }}
            &nbsp;&bull;&nbsp;
            Generated: {{ $generatedAt }}
        </p>
    </div>

    {{-- ── KPI Summary Cards ── --}}
    <div class="section-title">Summary</div>
    @php
        $overallRoi = $trainingInvestment > 0
            ? round((($revenueSummary->total_revenue - $trainingInvestment) / $trainingInvestment) * 100, 2)
            : null;
    @endphp
    <table class="kpi-grid">
        <tr>
            <td>
                <div class="kpi-label">Total Trainings</div>
                <div class="kpi-value">{{ number_format($totalTrainings) }}</div>
            </td>
            <td>
                <div class="kpi-label">Total Participants</div>
                <div class="kpi-value blue">{{ number_format($totalParticipants) }}</div>
            </td>
            <td>
                <div class="kpi-label">Total Hours</div>
                <div class="kpi-value purple">{{ number_format($totalHours, 1) }}</div>
            </td>
            <td>
                <div class="kpi-label">Training Investment</div>
                <div class="kpi-value red">GHS {{ number_format($trainingInvestment, 2) }}</div>
            </td>
            <td>
                <div class="kpi-label">Total Revenue</div>
                <div class="kpi-value green">GHS {{ number_format($revenueSummary->total_revenue, 2) }}</div>
            </td>
            <td>
                <div class="kpi-label">Overall ROI</div>
                <div class="kpi-value {{ $overallRoi === null ? '' : ($overallRoi >= 0 ? 'green' : 'red') }}">
                    {{ $overallRoi !== null ? $overallRoi . '%' : 'N/A' }}
                </div>
            </td>
        </tr>
    </table>

    {{-- ── Payment Summary ── --}}
    <div class="section-title">Payment Summary</div>
    <table class="kpi-grid">
        <tr>
            <td>
                <div class="kpi-label">Total Due</div>
                <div class="kpi-value">GHS {{ number_format($paymentSummary->total_due, 2) }}</div>
            </td>
            <td>
                <div class="kpi-label">Total Paid</div>
                <div class="kpi-value green">GHS {{ number_format($paymentSummary->total_paid, 2) }}</div>
            </td>
            <td>
                <div class="kpi-label">Outstanding</div>
                <div class="kpi-value red">GHS {{ number_format($paymentSummary->total_outstanding, 2) }}</div>
            </td>
            <td>
                <div class="kpi-label">Paid Count</div>
                <div class="kpi-value blue">{{ $paymentSummary->paid_count }}</div>
            </td>
            <td>
                <div class="kpi-label">Partial Count</div>
                <div class="kpi-value" style="color:#d97706;">{{ $paymentSummary->partial_count }}</div>
            </td>
            <td>
                <div class="kpi-label">Pending Count</div>
                <div class="kpi-value">{{ $paymentSummary->pending_count }}</div>
            </td>
        </tr>
    </table>

    {{-- ── Quarter Breakdown + ROI side by side ── --}}
    <table class="two-col">
        <tbody>
        <tr>
            <td>
                <div class="section-title">Quarter Breakdown</div>
                <table>
                    <thead>
                        <tr>
                            <th>Quarter</th>
                            <th>Trainings</th>
                            <th>Participants</th>
                            <th>Hours</th>
                            <th>Investment (GHS)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quarterBreakdown as $q)
                        <tr>
                            <td>{{ $q->label }}</td>
                            <td>{{ number_format($q->trainings) }}</td>
                            <td>{{ number_format($q->participants) }}</td>
                            <td>{{ number_format($q->hours, 1) }}</td>
                            <td>{{ number_format($q->investment, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <td>{{ number_format($quarterBreakdown->sum('trainings')) }}</td>
                            <td>—</td>
                            <td>{{ number_format($quarterBreakdown->sum('hours'), 1) }}</td>
                            <td>{{ number_format($quarterBreakdown->sum('investment'), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </td>
            <td>
                <div class="section-title">ROI by Quarter</div>
                <table>
                    <thead>
                        <tr>
                            <th>Quarter</th>
                            <th>Cost (GHS)</th>
                            <th>Revenue (GHS)</th>
                            <th>ROI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roiByQuarter as $r)
                        <tr>
                            <td>{{ $r->label }}</td>
                            <td>{{ number_format($r->total_cost, 2) }}</td>
                            <td>{{ number_format($r->total_revenue, 2) }}</td>
                            <td>
                                @if($r->roi_percentage !== null)
                                    <span class="{{ $r->roi_percentage >= 0 ? 'roi-positive' : 'roi-negative' }}">
                                        {{ $r->roi_percentage }}%
                                    </span>
                                @else
                                    <span style="color:#9ca3af;">N/A</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <td>{{ number_format($roiByQuarter->sum('total_cost'), 2) }}</td>
                            <td>{{ number_format($roiByQuarter->sum('total_revenue'), 2) }}</td>
                            <td>—</td>
                        </tr>
                    </tfoot>
                </table>
            </td>
        </tr>
        </tbody>
    </table>

    {{-- ── Provider + Classification side by side ── --}}
    <table class="two-col">
        <tbody>
        <tr>
            <td>
                <div class="section-title">Top Training Providers</div>
                <table>
                    <thead>
                        <tr>
                            <th>Provider</th>
                            <th>Trainings</th>
                            <th>Hours</th>
                            <th>Cost (GHS)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($providerBreakdown as $p)
                        <tr>
                            <td>{{ $p->provider_name }}</td>
                            <td>{{ $p->total_trainings }}</td>
                            <td>{{ number_format($p->total_hours, 1) }}</td>
                            <td>{{ number_format($p->total_cost, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="color:#9ca3af;">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </td>
            <td>
                <div class="section-title">Classification (Type)</div>
                <table>
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Trainings</th>
                            <th>Hours</th>
                            <th>Cost (GHS)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classificationBreakdown as $c)
                        <tr>
                            <td>{{ $c->type }}</td>
                            <td>{{ $c->total_trainings }}</td>
                            <td>{{ number_format($c->total_hours, 1) }}</td>
                            <td>{{ number_format($c->total_cost, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="color:#9ca3af;">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </td>
        </tr>
        </tbody>
    </table>

    {{-- ── Mode of Training ── --}}
    <div class="section-title">Mode of Training</div>
    <table>
        <thead>
            <tr>
                <th>Mode</th>
                <th>Total Trainings</th>
                <th>Total Cost (GHS)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($modeBreakdown as $m)
            <tr>
                <td>{{ $m->mode }}</td>
                <td>{{ $m->total_trainings }}</td>
                <td>{{ number_format($m->total_cost, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="3" style="color:#9ca3af;">No data</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ── Footer ── --}}
    <div class="report-footer">
        LMI Elevate360 &bull; Confidential &bull; {{ $generatedAt }}
    </div>

</body>
</html>