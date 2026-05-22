<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMI Holdings — Competency Framework</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --crimson:       #8B0000;
            --crimson-deep:  #5C0000;
            --crimson-light: #C41E1E;
            --white:         #FFFFFF;
            --off-white:     #FAF7F5;
            --cream:         #F2EDE8;
            --text-dark:     #1A0A0A;
            --text-muted:    #7A6060;
            --border:        rgba(139,0,0,0.15);
        }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--off-white);
            overflow: hidden;
        }

        .wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            height: 100vh;
        }

        /* ══ LEFT PANEL ══ */
        .panel-visual {
            position: relative;
            background: var(--crimson-deep);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 3rem;
        }

        .panel-visual::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 10%, rgba(180,0,0,0.5) 0%, transparent 60%),
                radial-gradient(ellipse 60% 80% at 80% 90%, rgba(92,0,0,0.8) 0%, transparent 50%);
            z-index: 1;
        }

        .panel-visual::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: repeating-linear-gradient(
                45deg,
                transparent, transparent 40px,
                rgba(255,255,255,0.015) 40px,
                rgba(255,255,255,0.015) 41px
            );
            z-index: 2;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.08);
            z-index: 3;
        }
        .circle-1 { width: 500px; height: 500px; top: -150px; left: -150px; }
        .circle-2 { width: 300px; height: 300px; top: 100px; right: -80px; border-color: rgba(255,255,255,0.05); }
        .circle-3 { width: 200px; height: 200px; bottom: 200px; left: 60px; border-color: rgba(255,255,255,0.06); }

        /* Logo */
        .visual-logo {
            position: absolute;
            top: 2.5rem;
            left: 3rem;
            z-index: 10;
        }

  .visual-logo img {
    height: 100px;
    width: auto;
    display: block;
}
        /* Stat cards — labels only */
        .stat-cards {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            width: 290px;
        }

        .stat-card {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            backdrop-filter: blur(20px);
            border-radius: 16px;
            padding: 1.2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            opacity: 0;
            animation: floatUp 0.7s ease forwards;
        }
        .stat-card:nth-child(1) { animation-delay: 0.2s; }
        .stat-card:nth-child(2) { animation-delay: 0.4s; }
        .stat-card:nth-child(3) { animation-delay: 0.6s; }

        @keyframes floatUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }
        .stat-icon svg {
            width: 20px; height: 20px;
            stroke: rgba(255,255,255,0.9);
            fill: none;
            stroke-width: 1.5;
        }

        .stat-label {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.65);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-weight: 500;
        }

        /* Tagline */
        .visual-tagline {
            position: relative;
            z-index: 10;
        }

        .tagline-line {
            width: 40px; height: 2px;
            background: rgba(255,255,255,0.4);
            margin-bottom: 0.75rem;
        }

        .visual-tagline h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.8rem;
            font-weight: 300;
            color: white;
            line-height: 1.15;
            margin-bottom: 0.75rem;
        }
        .visual-tagline h2 em { font-style: italic; font-weight: 600; }

        .visual-tagline p {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.4);
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* Copyright — bottom of left panel */
        .visual-copyright {
            position: absolute;
            bottom: 1.5rem;
            left: 3rem;
            right: 3rem;
            z-index: 10;
            font-size: 0.67rem;
            color: rgba(255,255,255,0.28);
            letter-spacing: 0.04em;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding-top: 0.75rem;
            display: flex;
            justify-content: space-between;
        }

        /* ══ RIGHT PANEL ══ */
        .panel-form {
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow-y: auto;
        }

        .panel-form::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 220px; height: 220px;
            background: radial-gradient(circle at top right, rgba(139,0,0,0.04), transparent 70%);
            pointer-events: none;
        }

        .form-container {
            width: 100%;
            max-width: 400px;
            animation: fadeIn 0.6s ease both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Heading */
        .form-heading { margin-bottom: 2rem; }

        .eyebrow {
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--crimson);
            margin-bottom: 0.5rem;
        }

        .form-heading h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.4rem;
            font-weight: 600;
            color: var(--text-dark);
            line-height: 1.2;
            margin-bottom: 0.4rem;
        }

        .form-heading p {
            font-size: 0.85rem;
            color: var(--text-muted);
            line-height: 1.5;
        }

        /* Fields */
        .field { margin-bottom: 1.2rem; }

        .field label {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .input-wrap { position: relative; }

        .input-wrap input {
            width: 100%;
            padding: 0.78rem 1rem 0.78rem 2.8rem;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--text-dark);
            background: var(--off-white);
            transition: all 0.2s ease;
            outline: none;
            position: relative;
            z-index: 1;
        }

        .input-wrap input:focus {
            border-color: var(--crimson-light);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(139,0,0,0.08);
        }

        .input-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px; height: 16px;
            stroke: var(--text-muted);
            fill: none;
            stroke-width: 1.8;
            pointer-events: none;
            z-index: 2;
            transition: stroke 0.2s;
        }
        .input-wrap:focus-within svg { stroke: var(--crimson-light); }

        /* Row */
        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }
        .remember input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--crimson);
            cursor: pointer;
        }
        .remember span { font-size: 0.82rem; color: var(--text-muted); }

        .forgot-link {
            font-size: 0.82rem;
            color: var(--crimson);
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        .forgot-link:hover { opacity: 0.65; }

        /* Button */
        .btn-submit {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, var(--crimson-light), var(--crimson-deep));
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
            opacity: 0;
            transition: opacity 0.25s;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 25px rgba(139,0,0,0.35); }
        .btn-submit:hover::after { opacity: 1; }
        .btn-submit:active { transform: translateY(0); }

        /* Alerts */
        .alert-error {
            background: rgba(139,0,0,0.06);
            border: 1px solid rgba(139,0,0,0.2);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.82rem;
            color: var(--crimson);
            margin-bottom: 1.2rem;
        }
        .alert-success {
            background: rgba(0,100,0,0.06);
            border: 1px solid rgba(0,100,0,0.2);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.82rem;
            color: #006400;
            margin-bottom: 1.2rem;
        }

        /* Copyright — bottom of form panel */
        .form-copyright {
            margin-top: 2.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--cream);
            text-align: center;
            font-size: 0.68rem;
            color: var(--text-muted);
            letter-spacing: 0.03em;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .wrapper { grid-template-columns: 1fr; }
            .panel-visual { display: none; }
            .panel-form { padding: 2rem 1.5rem; }
            html, body { overflow: auto; }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- ══ LEFT: Visual Panel ══ -->
    <div class="panel-visual">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="circle circle-3"></div>

        <!-- LMI Holdings Logo -->
        <div class="visual-logo">
            <img src="{{ asset('images/lmi-logo.webp') }}" alt="LMI Holdings">
        </div>

        <!-- Stat cards — icons + labels only, no numbers -->
        <div class="stat-cards">
            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                    </svg>
                </div>
                <div class="stat-label">Active Employees</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                    </svg>
                </div>
                <div class="stat-label">Assessment Completion</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="2" y="3" width="20" height="14" rx="2"/>
                        <path d="M8 21h8M12 17v4"/>
                    </svg>
                </div>
                <div class="stat-label">Competency Models</div>
            </div>
        </div>

        <!-- Bottom tagline -->
        <div class="visual-tagline">
            <div class="tagline-line"></div>
            <h2>Develop <em>People,</em><br>Drive Excellence.</h2>
            <p>LMI Holdings · Competency Framework System</p>
        </div>

        <!-- Copyright bottom bar -->
        <div class="visual-copyright">
            <span>&copy; {{ date('Y') }} LMI Holdings. All rights reserved.</span>
            <span>Competency Framework v1.0</span>
        </div>
    </div>

    <!-- ══ RIGHT: Form Panel ══ -->
    <div class="panel-form">
        <div class="form-container">

            <div class="form-heading">
                <div class="eyebrow">Competency Framework</div>
                <h1>Welcome back.</h1>
                <p>Sign in to your account to get started.</p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email Address</label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="you@lmiholdings.com"
                               required autofocus autocomplete="username">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password"
                               placeholder="••••••••"
                               required autocomplete="current-password">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </div>
                </div>

                <div class="form-row">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit">Sign In to Dashboard</button>
            </form>

            <div class="form-copyright">
                &copy; {{ date('Y') }} LMI Holdings. All rights reserved.
            </div>

        </div>
    </div>

</div>

</body>
</html>