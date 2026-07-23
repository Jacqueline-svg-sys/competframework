<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMI Holdings | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="{{ asset('js/no-reload-forms.js') }}"></script>
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .sidebar-glass {
            background: rgba(92, 0, 0, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>
    <script>
        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
                document.getElementById('fs-expand').classList.add('hidden');
                document.getElementById('fs-compress').classList.remove('hidden');
            } else {
                document.exitFullscreen();
                document.getElementById('fs-expand').classList.remove('hidden');
                document.getElementById('fs-compress').classList.add('hidden');
            }
        }
        document.addEventListener('fullscreenchange', function () {
            if (!document.fullscreenElement) {
                document.getElementById('fs-expand').classList.remove('hidden');
                document.getElementById('fs-compress').classList.add('hidden');
            }
        });
    </script>
</head>
