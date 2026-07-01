<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cafe Coffee App')</title>
    <style>
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: system-ui, sans-serif; margin: 0; padding: 0; background: radial-gradient(circle at top left, #dafbe4, #f4f1ed 40%); color: #0f172a; line-height: 1.6; }
        .container { width: min(1200px, calc(100% - 2rem)); margin: 0 auto; padding: 1.5rem 1rem; }
        .card { background: #ffffff; border-radius: 1.5rem; box-shadow: 0 24px 60px rgba(15, 23, 42, .12); padding: 1.75rem; border: 1px solid rgba(15, 23, 42, .05); }
        .grid { display: grid; gap: 1rem; }
        .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .button, .btn { display: inline-flex; align-items: center; justify-content: center; padding: .9rem 1.4rem; border-radius: .85rem; border: none; cursor: pointer; transition: all .2s ease; text-decoration: none; font-weight: 600; min-height: 2.75rem; }
        .button { background: #0f766e; color: #fff; }
        .button:hover { background: #0d9488; }
        .button.secondary { background: #d1fae5; color: #0f766e; }
        .button.secondary:hover { background: #a7f3d0; }
        .button.danger { background: #dc2626; color: #fff; }
        .button:active { transform: scale(0.98); }
        .form-control { width: 100%; padding: 1rem 1.1rem; border: 1px solid #c7d2fe; border-radius: .9rem; font-size: 1rem; background: #f8fafc; color: #0f172a; min-height: 2.75rem; }
        .form-control:focus { outline: none; border-color: #0f766e; box-shadow: 0 0 0 3px rgba(15, 118, 110, .1); }
        label { display: block; margin-bottom: .5rem; font-weight: 600; font-size: .95rem; }
        .table { width: 100%; border-collapse: collapse; overflow-x: auto; }
        .table th, .table td { border-bottom: 1px solid #e2e8f0; padding: 1rem 1.1rem; text-align: left; }
        .table th { background: #eff6ff; color: #0f172a; font-weight: 700; }
        .badge { display: inline-flex; padding: .35rem .75rem; border-radius: .85rem; font-size: .85rem; background: #dbeafe; color: #1d4ed8; font-weight: 700; }
        .header { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem; align-items: flex-start; margin-bottom: 1.5rem; }
        .header h1 { margin: 0; font-size: 2rem; color: #0f172a; }
        .header p { margin: .25rem 0 0; color: #334155; font-size: .95rem; }
        .nav { display: flex; gap: .75rem; flex-wrap: wrap; }
        a { color: inherit; }
        .alert { border-radius: .85rem; padding: 1rem; margin-bottom: 1rem; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
        .actions { display: flex; flex-wrap: wrap; gap: .75rem; }
        .menu-card { border-radius: 1.25rem; padding: 1.15rem; background: #fff; box-shadow: 0 16px 40px rgba(15, 23, 42, .08); }
        .menu-card h3 { margin: 0 0 .5rem; color: #0f172a; font-size: 1.1rem; }
        .menu-card p { margin: 0 0 1rem; color: #475569; font-size: .95rem; }
        .menu-card small { display: block; margin-bottom: .75rem; color: #475569; font-size: .85rem; }
        .footer { margin-top: 2rem; text-align: center; color: #475569; font-size: .92rem; padding: 1rem 0; }
        .qr-image { width: 100%; height: auto; max-width: 320px; border-radius: 1rem; }
        
        /* Mobile-first responsive design */
        @media (max-width: 768px) {
            .container { width: calc(100% - 1rem); padding: 1rem 0.5rem; }
            .card { padding: 1.25rem; border-radius: 1rem; }
            .button, .btn { padding: .75rem 1.2rem; font-size: .95rem; }
            .form-control { padding: .85rem 1rem; font-size: 1rem; }
            .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-2 { grid-template-columns: 1fr; }
            .header { flex-direction: column; align-items: stretch; }
            .header h1 { font-size: 1.5rem; }
            .nav { justify-content: flex-start; width: 100%; }
            .table th, .table td { padding: .75rem .5rem; font-size: .9rem; }
            .table { font-size: .85rem; }
            .menu-card { padding: 1rem; }
            .qr-image { max-width: 100%; }
        }
        
        @media (max-width: 480px) {
            .container { width: 100%; padding: .75rem 0; }
            .card { padding: 1rem; }
            .button, .btn { width: 100%; padding: .85rem; font-size: .9rem; }
            .form-control { padding: .75rem 1rem; font-size: 16px; }
            .grid-3 { grid-template-columns: 1fr; }
            label { font-size: .9rem; }
            .header { gap: .5rem; }
            .header h1 { font-size: 1.25rem; margin-bottom: .5rem; }
            .header p { font-size: .85rem; }
            .nav { flex-direction: column; gap: .5rem; }
            .nav .button, .nav .btn { width: 100%; }
            .table th, .table td { padding: .5rem .25rem; font-size: .8rem; }
            .alert { padding: .75rem; font-size: .9rem; }
            .badge { font-size: .75rem; padding: .25rem .5rem; }
            .actions { gap: .5rem; }
            .menu-card { padding: .85rem; }
            .menu-card h3 { font-size: 1rem; }
            .footer { font-size: .8rem; }
            .qr-image { max-width: 90vw; }
        }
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
