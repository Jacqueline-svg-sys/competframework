<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Manager Dashboard') — LMI Holdings</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; background: #f4f5f7; }
    .main-area { flex: 1; min-width: 0; display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
    .content { flex: 1; overflow-y: auto; padding: 32px; }
</style>
</head>
<body>
    <div x-data="{ sidebarOpen: true, mobileMenu: false }" class="flex h-screen overflow-hidden">

        @include('manager.components.sidebar')

        <div class="main-area">
            @include('manager.components.header')

            <div class="content">
                @yield('content')
            </div>
        </div>

    </div>
</body>
</html>