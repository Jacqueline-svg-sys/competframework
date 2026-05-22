@extends('employee.layouts.app')
@section('title', 'Dashboard')

@section('content')

@php
    use App\Models\CompetencyAssessment;
    use App\Models\CompetencyProfile;
    use App\Models\Competency;

    // Enrich dashboard with per-competency data for charts
    $chartData = [];
    $coreGaps = 0; $funcGaps = 0;
    $coreMet  = 0; $funcMet  = 0;

    if ($employee) {
        $profile      = CompetencyProfile::where('job_grade', $employee->job_grade)->pluck('required_score', 'competency_id');
        $assessments  = CompetencyAssessment::where('employee_id', $employee->id)->manager()->get()->keyBy('competency_id');
        $competencies = Competency::orderBy('competency_type')->orderBy('order')->get();

        foreach ($competencies as $comp) {
            $assessment = $assessments->get($comp->id);
            if (!$assessment) continue;
            $required = $profile->get($comp->id, 0);
            $actual   = $assessment->assessment_score;
            $isGap    = $required > 0 && $actual < $required;
            $exceeds  = $required > 0 && $actual > $required;
            $pct      = $required > 0 ? min(100, round(($actual / $required) * 100)) : 100;

            $chartData[] = [
                'name'     => $comp->sub_competency,
                'type'     => $comp->competency_type,
                'required' => $required,
                'actual'   => $actual,
                'pct'      => $pct,
                'isGap'    => $isGap,
                'exceeds'  => $exceeds,
            ];

            if ($comp->competency_type === 'Core Competency') {
                $isGap ? $coreGaps++ : $coreMet++;
            } else {
                $isGap ? $funcGaps++ : $funcMet++;
            }
        }
    }

    $metCount   = ($coreMet + $funcMet);
    $totalChart = count($chartData);
    $overallPct = $totalChart > 0 ? round(($metCount / $totalChart) * 100) : 0;
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600;700&display=swap');

    .db-wrap * { box-sizing: border-box; }
    .db-wrap {
        font-family: 'DM Sans', sans-serif;
        color: #1a1d23;
        padding-bottom: 48px;
    }

    /* ── Header ── */
    .db-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 32px;
    }
    .db-title { font-family: 'DM Serif Display', serif; font-size: 32px; color: #1a1d23; margin: 0; line-height: 1.1; }
    .db-subtitle { font-size: 13px; color: #6b7280; margin: 4px 0 0; }
    .db-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #fdf2f2; border: 1px solid #f3c4c4;
        color: #8B0000; font-size: 12px; font-weight: 600;
        padding: 6px 14px; border-radius: 999px;
    }
    .db-badge svg { flex-shrink: 0; }

    /* ── Stat cards ── */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }
    @media(max-width: 900px) { .stat-grid { grid-template-columns: repeat(2,1fr); } }
    @media(max-width: 540px) { .stat-grid { grid-template-columns: 1fr; } }

    .stat-card {
        background: #fff;
        border: 1px solid #ebebeb;
        border-radius: 16px;
        padding: 22px 24px;
        position: relative;
        overflow: hidden;
        transition: box-shadow .2s, transform .2s;
    }
    .stat-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,.08); transform: translateY(-2px); }
    .stat-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: var(--accent, #ebebeb);
        border-radius: 16px 16px 0 0;
    }
    .stat-card.accent-blue  { --accent: #3b82f6; }
    .stat-card.accent-green { --accent: #22c55e; }
    .stat-card.accent-red   { --accent: #8B0000; }
    .stat-card.accent-amber { --accent: #f59e0b; }

    .stat-label {
        font-size: 10px; font-weight: 700; letter-spacing: 1.2px;
        text-transform: uppercase; color: #9ca3af; margin-bottom: 10px;
    }
    .stat-value { font-size: 42px; font-weight: 700; line-height: 1; letter-spacing: -2px; color: #1a1d23; }
    .stat-sub   { font-size: 11px; color: #9ca3af; margin-top: 6px; }

    /* ── Two-col layout ── */
    .db-cols { display: grid; grid-template-columns: 1fr 340px; gap: 20px; margin-bottom: 20px; }
    @media(max-width: 1024px) { .db-cols { grid-template-columns: 1fr; } }

    /* ── Panel ── */
    .panel {
        background: #fff;
        border: 1px solid #ebebeb;
        border-radius: 16px;
        overflow: hidden;
    }
    .panel-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 18px 24px; border-bottom: 1px solid #f3f4f6;
    }
    .panel-title { font-size: 13px; font-weight: 700; color: #1a1d23; text-transform: uppercase; letter-spacing: .8px; }
    .panel-body  { padding: 24px; }

    /* ── Donut ── */
    .donut-wrap { display: flex; flex-direction: column; align-items: center; gap: 20px; }
    .donut-svg  { transform: rotate(-90deg); }
    .donut-center {
        position: absolute; inset: 0;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
    }
    .donut-pct   { font-size: 32px; font-weight: 700; letter-spacing: -1px; color: #1a1d23; }
    .donut-label { font-size: 10px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }
    .donut-container { position: relative; width: 160px; height: 160px; }
    .legend { display: flex; flex-direction: column; gap: 10px; width: 100%; }
    .legend-item { display: flex; align-items: center; gap: 8px; font-size: 12px; }
    .legend-dot  { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

    /* ── Bar chart ── */
    .bar-list { display: flex; flex-direction: column; gap: 14px; }
    .bar-row   { display: flex; flex-direction: column; gap: 4px; }
    .bar-meta  { display: flex; justify-content: space-between; align-items: baseline; }
    .bar-name  { font-size: 12px; font-weight: 500; color: #374151; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 55%; }
    .bar-scores { font-size: 11px; color: #9ca3af; display: flex; align-items: center; gap: 3px; }
    .bar-track  { height: 8px; background: #f3f4f6; border-radius: 99px; overflow: hidden; }
    .bar-fill   { height: 100%; border-radius: 99px; transition: width .6s ease; }
    .bar-fill.green  { background: linear-gradient(90deg, #22c55e, #16a34a); }
    .bar-fill.red    { background: linear-gradient(90deg, #ef4444, #8B0000); }
    .bar-fill.teal   { background: linear-gradient(90deg, #34d399, #059669); }

    /* ── Exceeds badge ── */
    .exceeds-badge {
        display: inline-flex; align-items: center; gap: 3px;
        background: #ecfdf5; border: 1px solid #6ee7b7;
        color: #059669; font-size: 10px; font-weight: 700;
        padding: 2px 7px; border-radius: 999px;
        letter-spacing: .4px; text-transform: uppercase;
        white-space: nowrap;
    }

    /* ── Type summary ── */
    .type-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .type-card { border-radius: 12px; padding: 18px 20px; border: 1px solid; }
    .type-card.core { background: #eff6ff; border-color: #bfdbfe; }
    .type-card.func { background: #fefce8; border-color: #fde68a; }
    .type-card-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; }
    .type-card.core .type-card-label { color: #3b82f6; }
    .type-card.func .type-card-label { color: #d97706; }
    .type-stat-row { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 4px; }
    .type-stat-row .label { color: #6b7280; }
    .type-stat-row .val   { font-weight: 700; color: #1a1d23; }

    /* ── Quick actions ── */
    .qa-link {
        display: flex; align-items: center; gap: 14px;
        padding: 14px 20px; border-radius: 12px;
        border: 1px solid #f3f4f6; text-decoration: none;
        color: #1a1d23; font-size: 13px; font-weight: 500;
        transition: all .15s; margin-bottom: 10px; background: #fafafa;
    }
    .qa-link:hover { background: #fdf2f2; border-color: #f3c4c4; color: #8B0000; }
    .qa-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .qa-icon.red   { background: #fdf2f2; }
    .qa-icon.blue  { background: #eff6ff; }
    .qa-icon.green { background: #f0fdf4; }
    .qa-arrow { margin-left: auto; color: #d1d5db; }

    /* ── Warning ── */
    .db-warn {
        background: #fdf5f5; border: 1px solid #f3c4c4; border-radius: 12px;
        padding: 16px 20px; display: flex; align-items: center; gap: 12px;
        font-size: 13px; color: #7a1020; margin-top: 20px;
    }

    /* ── Animate ── */
    @keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:none; } }
    .stat-card { animation: fadeUp .4s ease both; }
    .stat-card:nth-child(1) { animation-delay: .05s; }
    .stat-card:nth-child(2) { animation-delay: .1s; }
    .stat-card:nth-child(3) { animation-delay: .15s; }
    .stat-card:nth-child(4) { animation-delay: .2s; }
    .panel { animation: fadeUp .4s ease .25s both; }
</style>

<div class="db-wrap">

    {{-- Header --}}
    <div class="db-header">
        <div>
            <h1 class="db-title">My Dashboard</h1>
            <p class="db-subtitle">Your personal competency assessment overview.</p>
        </div>
        @if($employee)
            <span class="db-badge">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ $employee->full_name }} &middot; Grade {{ $employee->job_grade ?? '—' }}
            </span>
        @endif
    </div>

    @if(!$employee)
        <div class="db-warn">
            <svg width="18" height="18" fill="none" stroke="#7a1020" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            Your employee profile has not been set up yet. Please contact your HR administrator.
        </div>
    @else

    {{-- Stat Cards --}}
    <div class="stat-grid">
        <div class="stat-card accent-blue">
            <div class="stat-label">Competencies Assessed</div>
            <div class="stat-value">{{ $totalAssessed }}</div>
            <div class="stat-sub">out of {{ $totalChart > 0 ? count(array_unique(array_column($chartData, 'name'))) : '—' }} total</div>
        </div>
        <div class="stat-card accent-green">
            <div class="stat-label">Meeting Requirements</div>
            <div class="stat-value" style="color:#16a34a;">{{ $metCount }}</div>
            <div class="stat-sub">competencies at required level</div>
        </div>
        <div class="stat-card accent-red">
            <div class="stat-label">Development Gaps</div>
            <div class="stat-value" style="color:#8B0000;">{{ $totalGaps }}</div>
            <div class="stat-sub">areas needing improvement</div>
        </div>
        <div class="stat-card accent-amber">
            <div class="stat-label">My Average Score</div>
            <div class="stat-value" style="color:#d97706;">{{ $averageScore ?: '—' }}</div>
            <div class="stat-sub">across all assessments</div>
        </div>
    </div>

    {{-- Main content --}}
    <div class="db-cols">

        {{-- Left: Bar chart of competency scores --}}
        <div class="panel">
            <div class="panel-head">
                <span class="panel-title">Competency Scores vs Required</span>
                <span style="font-size:11px; color:#9ca3af;">{{ $totalAssessed }} assessed</span>
            </div>
            <div class="panel-body">
                @if(count($chartData) === 0)
                    <p style="font-size:13px; color:#9ca3af; text-align:center; padding:24px 0;">No assessment data yet.</p>
                @else
                    <div class="bar-list">
                        @foreach($chartData as $item)
                        <div class="bar-row">
                            <div class="bar-meta">
                                <span class="bar-name" title="{{ $item['name'] }}">{{ $item['name'] }}</span>
                                <span class="bar-scores">
                                    <span style="font-weight:700; color:{{ $item['isGap'] ? '#8B0000' : ($item['exceeds'] ? '#059669' : '#16a34a') }}">{{ $item['actual'] }}</span>
                                    <span style="color:#d1d5db"> / {{ $item['required'] ?: '—' }}</span>
                                    @if($item['required'] > 0)
                                        <span style="color:#d1d5db">&middot;</span>
                                        @if($item['exceeds'])
                                            <span class="exceeds-badge">↑ Exceeds</span>
                                        @else
                                            <span style="color:{{ $item['isGap'] ? '#ef4444' : '#22c55e' }}; font-weight:600;">{{ $item['pct'] }}%</span>
                                        @endif
                                    @endif
                                </span>
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill {{ $item['isGap'] ? 'red' : ($item['exceeds'] ? 'teal' : 'green') }}" style="width:{{ $item['pct'] }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Right: Donut + Type breakdown + Quick links --}}
        <div style="display:flex; flex-direction:column; gap:20px;">

            {{-- Donut --}}
            <div class="panel">
                <div class="panel-head">
                    <span class="panel-title">Overall Readiness</span>
                </div>
                <div class="panel-body">
                    <div class="donut-wrap">
                        <div class="donut-container">
                            <svg class="donut-svg" width="160" height="160" viewBox="0 0 160 160">
                                @php
                                    $r = 62; $cx = 80; $cy = 80;
                                    $circ = 2 * M_PI * $r;
                                    $filled = ($overallPct / 100) * $circ;
                                @endphp
                                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $r }}" fill="none" stroke="#f3f4f6" stroke-width="16"/>
                                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $r }}" fill="none"
                                    stroke="{{ $overallPct >= 75 ? '#22c55e' : ($overallPct >= 40 ? '#f59e0b' : '#8B0000') }}"
                                    stroke-width="16"
                                    stroke-dasharray="{{ round($filled, 2) }} {{ round($circ - $filled, 2) }}"
                                    stroke-linecap="round"/>
                            </svg>
                            <div class="donut-center">
                                <span class="donut-pct">{{ $overallPct }}%</span>
                                <span class="donut-label">Ready</span>
                            </div>
                        </div>
                        <div class="legend" style="padding: 0 8px;">
                            <div class="legend-item">
                                <span class="legend-dot" style="background:#22c55e;"></span>
                                <span style="color:#374151; font-size:12px;">Meeting requirements</span>
                                <span style="margin-left:auto; font-weight:700; font-size:12px;">{{ $metCount }}</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-dot" style="background:#8B0000;"></span>
                                <span style="color:#374151; font-size:12px;">Development gaps</span>
                                <span style="margin-left:auto; font-weight:700; font-size:12px;">{{ $totalGaps }}</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-dot" style="background:#e5e7eb;"></span>
                                <span style="color:#374151; font-size:12px;">Not yet assessed</span>
                                <span style="margin-left:auto; font-weight:700; font-size:12px;">{{ max(0, $totalChart - $totalAssessed) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Type breakdown --}}
            <div class="panel">
                <div class="panel-head"><span class="panel-title">By Competency Type</span></div>
                <div class="panel-body" style="padding: 18px 20px;">
                    <div class="type-grid">
                        <div class="type-card core">
                            <div class="type-card-label">Core</div>
                            <div class="type-stat-row"><span class="label">Met</span><span class="val" style="color:#22c55e;">{{ $coreMet }}</span></div>
                            <div class="type-stat-row"><span class="label">Gaps</span><span class="val" style="color:#8B0000;">{{ $coreGaps }}</span></div>
                        </div>
                        <div class="type-card func">
                            <div class="type-card-label">Leadership</div>
                            <div class="type-stat-row"><span class="label">Met</span><span class="val" style="color:#22c55e;">{{ $funcMet }}</span></div>
                            <div class="type-stat-row"><span class="label">Gaps</span><span class="val" style="color:#8B0000;">{{ $funcGaps }}</span></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="panel">
                <div class="panel-head"><span class="panel-title">Quick Actions</span></div>
                <div class="panel-body" style="padding: 18px 20px;">
                    <a href="{{ route('employee.assessments') }}" class="qa-link">
                        <span class="qa-icon red">
                            <svg width="16" height="16" fill="none" stroke="#8B0000" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </span>
                        View Full Assessment Results
                        <svg class="qa-arrow" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

        </div>
    </div>

    @endif

</div>
@endsection