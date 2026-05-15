<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cafe Coffee App')</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; padding: 0; background: radial-gradient(circle at top left, #dafbe4, #f4f1ed 40%); color: #0f172a; }
        .container { width: min(1200px, calc(100% - 2rem)); margin: 0 auto; padding: 1.5rem 0; }
        .card { background: #ffffff; border-radius: 1.5rem; box-shadow: 0 24px 60px rgba(15, 23, 42, .12); padding: 1.75rem; border: 1px solid rgba(15, 23, 42, .05); }
        .grid { display: grid; gap: 1rem; }
        .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .button, .btn { display: inline-flex; align-items: center; justify-content: center; padding: .9rem 1.4rem; border-radius: .85rem; border: none; cursor: pointer; transition: all .2s ease; text-decoration: none; font-weight: 600; }
        .button { background: #0f766e; color: #fff; }
        .button:hover { background: #0d9488; }
        .button.secondary { background: #d1fae5; color: #0f766e; }
        .button.secondary:hover { background: #a7f3d0; }
        .button.danger { background: #dc2626; color: #fff; }
        .form-control { width: 100%; padding: 1rem 1.1rem; border: 1px solid #c7d2fe; border-radius: .9rem; font-size: 1rem; background: #f8fafc; color: #0f172a; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border-bottom: 1px solid #e2e8f0; padding: 1rem 1.1rem; text-align: left; }
        .table th { background: #eff6ff; color: #0f172a; }
        .badge { display: inline-flex; padding: .35rem .75rem; border-radius: .85rem; font-size: .85rem; background: #dbeafe; color: #1d4ed8; font-weight: 700; }
        .header { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem; align-items: center; margin-bottom: 1rem; }
        .header h1 { margin: 0; font-size: 2rem; color: #0f172a; }
        .header p { margin: .25rem 0 0; color: #334155; }
        .nav { display: flex; gap: .75rem; flex-wrap: wrap; }
        a { color: inherit; }
        .alert { border-radius: .85rem; padding: 1rem; margin-bottom: 1rem; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
        .actions { display: flex; flex-wrap: wrap; gap: .75rem; }
        .menu-card { border-radius: 1.25rem; padding: 1.15rem; background: #fff; box-shadow: 0 16px 40px rgba(15, 23, 42, .08); }
        .menu-card h3 { margin: 0 0 .5rem; color: #0f172a; }
        .menu-card p { margin: 0 0 1rem; color: #475569; }
        .menu-card small { display: block; margin-bottom: .75rem; color: #475569; }
        .footer { margin-top: 2rem; text-align: center; color: #475569; font-size: .92rem; }
        .qr-image { width: 100%; height: auto; max-width: 320px; border-radius: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div>
                <h1>@yield('page-title', 'Cafe Coffee')</h1>
                <p>@yield('page-subtitle')</p>
            </div>
            @yield('header-actions')
        </header>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif

        @yield('content')

        <div class="footer">Aplikasi Cafe Coffee - Scan barcode meja untuk pesan dan bayar via QRIS.</div>
    </div>
</body>
</html>
