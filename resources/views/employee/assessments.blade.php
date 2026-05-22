@extends('employee.layouts.app')
@section('title', 'Competency Assessment')

@section('content')

<style>
    .section-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #9ca3af;
        margin: 28px 0 12px;
    }

    .competency-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border: 1px solid #e8e9eb;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 8px;
    }

    .competency-table th {
        background: #f9fafb;
        padding: 12px 16px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: #6b7280;
        text-align: left;
        border-bottom: 1px solid #e8e9eb;
    }

    .competency-table td {
        padding: 14px 16px;
        font-size: 13px;
        color: #1a1d23;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: top;
    }

    .competency-table tr:last-child td { border-bottom: none; }
    .competency-table tr:hover td { background: #fafafa; }

    .score-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
    }

    .gap-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .gap-ok       { background: #f0fdf4; color: #16a34a; }
    .gap-low      { background: #fef9c3; color: #ca8a04; }
    .gap-mid      { background: #fff7ed; color: #ea580c; }
    .gap-high     { background: #fef2f2; color: #dc2626; }
    .gap-none     { background: #f3f4f6; color: #9ca3af; }

    .activity-text {
        font-size: 12px;
        color: #6b7280;
        font-style: italic;
        margin-top: 2px;
    }

    .empty-state {
        background: #fff;
        border: 1px solid #e8e9eb;
        border-radius: 12px;
        padding: 56px 32px;
        text-align: center;
    }
</style>

<div style="margin-bottom:28px;">
    <h1 style="font-size:26px; font-weight:700; color:#1a1d23; letter-spacing:-0.4px;">Competency Assessment</h1>
    <p style="font-size:13px; color:#6b7280; margin-top:4px;">
        Your competency assessment results as recorded by your manager.
    </p>
</div>

@if(!$employee)
    {{-- No employee record --}}
    <div class="empty-state">
        <svg width="40" height="40" fill="none" stroke="#d1d5db" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 12px;">
            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p style="font-size:14px; color:#9ca3af; margin:0 0 6px;">No employee profile found.</p>
        <p style="font-size:12px; color:#d1d5db; margin:0;">Please contact your HR administrator to set up your profile.</p>
    </div>

@elseif($gaps->isEmpty())
    {{-- No assessments yet --}}
    <div class="empty-state">
        <svg width="40" height="40" fill="none" stroke="#d1d5db" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 12px;">
            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        <p style="font-size:14px; color:#9ca3af; margin:0 0 6px;">No assessment results yet.</p>
        <p style="font-size:12px; color:#d1d5db; margin:0;">Your results will appear here once your manager has completed your assessment.</p>
    </div>

@else
    {{-- Employee Info --}}
    <div style="background:#fff; border:1px solid #e8e9eb; border-radius:12px; padding:20px 24px; margin-bottom:24px; display:flex; gap:32px; flex-wrap:wrap;">
        <div>
            <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.8px; color:#9ca3af; margin-bottom:4px;">Employee</div>
            <div style="font-size:14px; font-weight:600; color:#1a1d23;">{{ $employee->full_name }}</div>
        </div>
        <div>
            <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.8px; color:#9ca3af; margin-bottom:4px;">Job Grade</div>
            <div style="font-size:14px; font-weight:600; color:#1a1d23;">{{ $employee->job_grade ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.8px; color:#9ca3af; margin-bottom:4px;">Department</div>
            <div style="font-size:14px; font-weight:600; color:#1a1d23;">{{ $employee->department->name ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.8px; color:#9ca3af; margin-bottom:4px;">Total Assessed</div>
            <div style="font-size:14px; font-weight:600; color:#1a1d23;">{{ $gaps->whereNotNull('actual')->count() }} competencies</div>
        </div>
    </div>

    {{-- Group by competency_type --}}
    @foreach($gaps->groupBy(fn($g) => $g['competency']->competency_type) as $type => $items)

        <div class="section-label">{{ $type }}</div>

        <table class="competency-table">
            <thead>
                <tr>
                    <th style="width:30%;">Competency</th>
                    <th style="width:12%; text-align:center;">Required</th>
                    <th style="width:12%; text-align:center;">Your Score</th>
                    <th style="width:12%; text-align:center;">Gap</th>
                    <th>Recommended Activity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $row)
                <tr>
                    <td>
                        <div style="font-weight:600; color:#1a1d23;">{{ $row['competency']->name }}</div>
                        @if($row['competency']->description)
                            <div style="font-size:12px; color:#9ca3af; margin-top:2px;">{{ $row['competency']->description }}</div>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <span class="score-pill" style="background:#f3f4f6; color:#374151;">
                            {{ $row['required'] ?? '—' }}
                        </span>
                    </td>
                    <td style="text-align:center;">
                        @if($row['actual'] !== null)
                            <span class="score-pill"
                                style="background:{{ $row['actual'] >= $row['required'] ? '#f0fdf4' : '#fef2f2' }};
                                       color:{{ $row['actual'] >= $row['required'] ? '#16a34a' : '#dc2626' }};">
                                {{ $row['actual'] }}
                            </span>
                        @else
                            <span class="score-pill" style="background:#f3f4f6; color:#9ca3af;">—</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if($row['gap'] === null)
                            <span class="gap-pill gap-none">Not assessed</span>
                        @elseif($row['gap'] <= 0)
                            <span class="gap-pill gap-ok">✓ Met</span>
                        @elseif($row['gap'] == 1)
                            <span class="gap-pill gap-low">▼ {{ $row['gap'] }}</span>
                        @elseif($row['gap'] == 2)
                            <span class="gap-pill gap-mid">▼ {{ $row['gap'] }}</span>
                        @else
                            <span class="gap-pill gap-high">▼ {{ $row['gap'] }}</span>
                        @endif
                    </td>
                    <td>
                        @if($row['activity'])
                            <div style="font-size:13px; color:#374151;">{{ $row['activity'] }}</div>
                        @else
                            <span style="font-size:12px; color:#d1d5db;">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    @endforeach

    {{-- Legend --}}
    <div style="display:flex; align-items:center; gap:12px; margin-top:16px; flex-wrap:wrap;">
        <span style="font-size:11px; color:#9ca3af; font-weight:600;">GAP LEGEND:</span>
        <span class="gap-pill gap-ok">✓ Met</span>
        <span class="gap-pill gap-low">▼ 1 — Low</span>
        <span class="gap-pill gap-mid">▼ 2 — Medium</span>
        <span class="gap-pill gap-high">▼ 3+ — High</span>
        <span class="gap-pill gap-none">Not assessed</span>
    </div>

@endif

@endsection