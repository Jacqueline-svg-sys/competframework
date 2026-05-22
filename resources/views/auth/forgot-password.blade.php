<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password – LMI Holdings</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,600&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
        }

        body {
            min-height: 100vh;
            background-color: #6B0A0A;
            background-image:
                radial-gradient(ellipse at 20% 30%, #8B1010 0%, transparent 50%),
                radial-gradient(ellipse at 80% 70%, #4A0505 0%, transparent 50%),
                radial-gradient(ellipse at 60% 10%, #5C0808 0%, transparent 40%);
            font-family: 'Barlow', sans-serif;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
        }

        .circle-deco {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.05);
            pointer-events: none;
            z-index: 0;
        }

        /* Logo bar */
        .logo-bar {
            padding: 1.5rem 2rem;
            position: relative;
            z-index: 1;
        }

        .logo-box {
            background: #fff;
            display: inline-flex;
            align-items: stretch;
            border: 2px solid #1a1a1a;
            text-decoration: none;
            overflow: hidden;
        }

        .logo-lmi {
            background: #C41E1E;
            color: #fff;
            font-weight: 800;
            font-size: 20px;
            padding: 8px 12px;
            letter-spacing: 1.5px;
            font-style: italic;
            display: flex;
            align-items: center;
        }

        .logo-divider {
            width: 2px;
            background: #1a1a1a;
            align-self: stretch;
        }

        .logo-holdings {
            color: #1a1a1a;
            font-weight: 500;
            font-size: 15px;
            letter-spacing: 0.5px;
            padding: 8px 12px;
            display: flex;
            align-items: center;
        }

        /* Center card area */
        .center-area {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .card {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px;
            padding: 2.2rem 2rem;
            width: 100%;
            max-width: 420px;
            backdrop-filter: blur(4px);
            animation: fadeUp 0.5s ease 0.1s both;
        }

        .card-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: rgba(255,255,255,0.92);
            margin-bottom: 0.6rem;
        }

        .card-desc {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            line-height: 1.6;
            margin-bottom: 1.6rem;
        }

        /* Session status */
        .session-status {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: rgba(255,255,255,0.85);
            margin-bottom: 1.2rem;
        }

        /* Form */
        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.6);
            margin-bottom: 8px;
        }

        input[type="email"] {
            width: 100%;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 8px;
            padding: 12px 14px;
            font-family: 'Barlow', sans-serif;
            font-size: 14px;
            color: #fff;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        input[type="email"]::placeholder {
            color: rgba(255,255,255,0.25);
        }

        input[type="email"]:focus {
            border-color: rgba(255,255,255,0.4);
            background: rgba(255,255,255,0.12);
        }

        .input-error {
            font-size: 12px;
            color: #f87171;
            margin-top: 6px;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            background: #fff;
            color: #6B0A0A;
            font-family: 'Barlow', sans-serif;
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: none;
            border-radius: 8px;
            padding: 13px;
            cursor: pointer;
            margin-top: 0.4rem;
            transition: background 0.2s, transform 0.15s;
        }

        .btn-submit:hover {
            background: rgba(255,255,255,0.88);
            transform: translateY(-1px);
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        /* Footer */
        .footer-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            padding: 1.2rem 2rem;
            position: relative;
            z-index: 1;
        }

        .footer-sub {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .version-badge {
            font-size: 11px;
            color: rgba(255,255,255,0.3);
            letter-spacing: 0.5px;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .logo-bar  { animation: fadeUp 0.5s ease both; }
        .footer-row { animation: fadeUp 0.5s ease 0.3s both; }
    </style>
</head>
<body>

    <div class="circle-deco" style="width:500px;height:500px;top:-200px;left:-150px;"></div>
    <div class="circle-deco" style="width:350px;height:350px;top:100px;right:-120px;"></div>
    <div class="circle-deco" style="width:200px;height:200px;bottom:80px;left:40px;"></div>

    <!-- Card -->
    <div class="center-area">
        <div class="card">

            <p class="card-title">Reset Password</p>
            <p class="card-desc">
                {{ __('Forgot your password? No problem. Enter your email and we\'ll send you a reset link.') }}
            </p>

            <!-- Session Status -->
            @if (session('status'))
                <div class="session-status">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        autofocus
                    />
                    @error('email')
                        <p class="input-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">
                    Email Password Reset Link
                </button>

            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer-row">
        <div>
            <p class="footer-sub">LMI Holdings &middot; Competency Framework System</p>
            <p class="footer-sub">&copy; <?php echo date('Y'); ?> LMI Holdings. All rights reserved.</p>
        </div>
        <span class="version-badge">Competency Framework v1.0</span>
    </div>

</body>
</html>