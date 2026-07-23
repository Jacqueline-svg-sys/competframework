<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" 
    o`
     ntent="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'My Dashboard') — LMI Holdings</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="{{ asset('js/no-reload-forms.js') }}"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f4f5f7; display: flex; height: 100vh; overflow: hidden; }
        .main-area { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { background: #fff; border-bottom: 1px solid #e8e9eb; padding: 0 28px; height: 64px; display: flex; align-items: center; justify-content: space-between; flex-shrink: 0; }
        .content { flex: 1; overflow-y: auto; padding: 32px; }
    </style>
</head>
<body>

    @include('employee.components.sidebar')

    <div class="main-area">
        <header class="topbar">
            <span style="font-size:15px; font-weight:600; color:#1a1d23;">@yield('title', 'Dashboard')</span>

            <div style="display:flex; align-items:center; gap:12px;">
                @include('components.notification-bell')

                <form method="POST" action="{{ route('logout') }}" data-full-reload>
                    @csrf
                    <button type="submit" style="border:1px solid #e8e9eb; background:none; padding:8px 16px;
                            border-radius:8px; font-size:13px; cursor:pointer; color:#6b7280; font-family:inherit;">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <div class="content">
            @yield('content')
        </div>
    </div>

</body>
</html>