<aside style="width:260px; min-width:260px; background:#7a1020; display:flex; flex-direction:column; height:100vh; overflow-y:auto;">

    {{-- Logo --}}
    <div style="padding:24px 20px; border-bottom:1px solid rgba(255,255,255,0.1);">
        <img src="{{ asset('images/lmi-logo-white.png') }}" alt="LMI" style="height:70px; width:auto;">
    </div>

    {{-- Nav --}}
    <nav style="flex:1; padding:12px 8px;">

        <p style="font-size:10px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:rgba(255,255,255,0.4); padding:12px 12px 6px; margin:0;">Main</p>

        <a href="{{ route('employee.home') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.home') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.home') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Home
        </a>

        <a href="{{ route('employee.about') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.about') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.about') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            About
        </a>


        <p style="font-size:10px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:rgba(255,255,255,0.4); padding:16px 12px 6px; margin:0;">Competency Module</p>

          <a href="{{ route('employee.dashboard') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.dashboard') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.dashboard') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
            Dashboard
        </a>

        <a href="{{ route('employee.assessments') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.assessments') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.assessments') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            Competency Assessment
        </a>

        {{-- Training Model--}}
        <p style="font-size:10px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:rgba(255,255,255,0.4); padding:16px 12px 6px; margin:0;">Training Module</p>

        <a href="{{ route('employee.reports') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.reports') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.reports') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-2m3 2v-4m3 4v-6M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z"/>
            </svg>
            My Reports/Evaluations
        </a>


        <a href="{{ route('employee.trainings') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.trainings') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.trainings') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            My Trainings
        </a>

        <p style="font-size:10px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:rgba(255,255,255,0.4); padding:16px 12px 6px; margin:0;">Performance Management</p>


        <a href="{{ route('employee.performance.history') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.performance.history*') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.performance.history*') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Performance History
        </a>

        <a href="{{ route('employee.performance.plan') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.performance.plan') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.performance.plan') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Performance Contract
        </a>

        <a href="{{ route('employee.performance.mid-year') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.performance.mid-year*') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.performance.mid-year*') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Mid-Year Review
        </a>

        <a href="{{ route('employee.performance.end-year') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.performance.end-year*') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.performance.end-year*') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 17v-2m3 2v-4m3 4v-6M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z"/>
            </svg>
            End-Year Review
        </a>

        <a href="{{ route('employee.performance-improvement-plans.index') }}"
           style="display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; margin-bottom:2px; text-decoration:none; font-size:14px; font-weight:500;
                  color:{{ request()->routeIs('employee.performance-improvement-plans.*') ? '#fff' : 'rgba(255,255,255,0.65)' }};
                  background:{{ request()->routeIs('employee.performance-improvement-plans.*') ? 'rgba(255,255,255,0.15)' : 'transparent' }};">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
            </svg>
            Improvement Plan
        </a>

        {{-- Switch to Manager View — only visible to managers who switched into employee view --}}
        @if(Auth::user()->is_manager)
            <p style="font-size:10px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:rgba(255,255,255,0.4); padding:16px 12px 6px; margin:0;">My Account</p>
            <form method="POST" action="{{ route('switch.view') }}" data-full-reload>
                @csrf
                <input type="hidden" name="mode" value="manager">
                <button type="submit"
                        style="width:100%; display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:8px; background:transparent; border:none; cursor:pointer; font-size:14px; font-weight:500; color:rgba(255,255,255,0.65); text-align:left;"
                        onmouseover="this.style.background='rgba(255,255,255,0.08)';this.style.color='#fff';"
                        onmouseout="this.style.background='transparent';this.style.color='rgba(255,255,255,0.65)';">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                    </svg>
                    Switch to Manager View
                </button>
            </form>
        @endif

    </nav>

    {{-- User at bottom --}}
    <div style="padding:16px; border-top:1px solid rgba(255,255,255,0.1);">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px;">
            <div style="width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; color:#fff; font-size:13px; font-weight:700;">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div>
                <div style="color:#fff; font-size:13px; font-weight:600; line-height:1.2;">{{ Auth::user()->name }}</div>
                <div style="color:rgba(255,255,255,0.5); font-size:11px;">
                   {{ Auth::user()->is_manager ? 'Manager (Employee View)' : ucfirst(Auth::user()->role) }}
                </div>
            </div>
        </div>
        <form id="logout-form-emp" action="{{ route('logout') }}" method="POST" data-full-reload>
            @csrf
            <a href="#"
               onclick="event.preventDefault(); document.getElementById('logout-form-emp').submit();"
               style="font-size:12px; color:rgba(255,255,255,0.4); text-decoration:none;"
               onmouseover="this.style.color='#fff';"
               onmouseout="this.style.color='rgba(255,255,255,0.4)';">
                Sign out &rarr;
            </a>
        </form>
    </div>

</aside>