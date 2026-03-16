<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARA — Admin</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/chart.umd.js') }}"></script>
    <style>
        :root {
            --bg: #0d0d12; --surface: #111117; --card: #16161e;
            --border: rgba(255,255,255,0.06);
            --primary: #8b5cf6; --primary-hover: #7c3aed;
            --text: #f0f0f5; --muted: rgba(240,240,245,0.4); --danger: #f87171;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui,-apple-system,sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
        body::after {
            content: ''; position: fixed; top: -20%; left: 50%; transform: translateX(-50%);
            width: 700px; height: 700px;
            background: radial-gradient(circle, rgba(139,92,246,0.05) 0%, transparent 65%);
            pointer-events: none; z-index: 0;
        }
        .page-content { position: relative; z-index: 1; }
    </style>
</head>
<body>
    @include('admin.partials.nav')
    @include('admin.partials.alert')
    <div class="page-content">@yield('content')</div>
</body>
</html>