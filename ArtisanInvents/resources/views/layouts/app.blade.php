<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ArtisanGroup' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --blue:#0d2f8b; --line:#e2e8f0; --muted:#64748b; --bg:#f8fafc; --card:#fff; --text:#0f172a; --ok:#10b981; --warn:#f59e0b; --danger:#ef4444; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Inter, "Segoe UI", Tahoma, Arial, sans-serif; color: var(--text); background: var(--bg); }
        .layout { min-height: 100vh; display: grid; grid-template-columns: 240px 1fr; }
        .sidebar { background:#fff; border-right:1px solid var(--line); padding:20px 14px; display:flex; flex-direction:column; gap:18px; }
        .brand { font-weight:800; font-size:34px; letter-spacing:-1px; color:var(--blue); margin:8px 8px 0; line-height:1; }
        .brand-sub { margin:0 8px; color:var(--muted); font-size:13px; }
        .menu { display:grid; gap:8px; margin-top:8px; }
        .menu a { text-decoration:none; color:#334155; border:1px solid transparent; border-radius:10px; padding:12px; display:flex; align-items:center; font-weight:600; }
        .menu a.active { color:var(--blue); border-color:#c7d2fe; background:#eef2ff; }
        .menu a:hover { background:#f8fafc; }
        .push { flex:1; }
        .owner { margin-top:10px; border:1px solid var(--line); border-radius:12px; padding:10px; display:flex; gap:10px; align-items:center; background:#f8fafc; }
        .avatar { width:36px; height:36px; border-radius:50%; background:#cbd5e1; display:grid; place-content:center; font-weight:700; font-size:14px; }
        .top { background:#fff; border-bottom:1px solid var(--line); padding:14px 20px; display:flex; gap:16px; justify-content:space-between; align-items:center; }
        .search { width:280px; border:1px solid var(--line); background:#f8fafc; border-radius:10px; padding:10px 12px; }
        .top-actions { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }
        .add-btn { border:none; border-radius:9px; background:var(--blue); color:#fff; padding:10px 16px; font-weight:700; }
        .content { padding:22px 20px 26px; display:grid; gap:18px; }
        .page-shell { max-width: 1120px; margin: 0 auto; width: 100%; }
        .search-form { display: flex; align-items: center; gap: 8px; flex: 1; max-width: 420px; }
        .search-form .search { flex: 1; width: auto; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:12px; padding:14px; }
        .headline { display:flex; justify-content:space-between; align-items:center; }
        .headline h1 { margin:0; font-size:42px; letter-spacing:-1px; }
        .headline p { margin:4px 0 0; color:var(--muted); font-size:18px; }
        .badge { background:#ecfeff; color:#0369a1; border:1px solid #bae6fd; border-radius:999px; padding:6px 12px; font-size:13px; font-weight:700; }
        .table { width:100%; border-collapse: collapse; }
        .table th, .table td { padding:12px 8px; border-bottom:1px solid var(--line); text-align:left; font-size:14px; }
        .table th { color:var(--muted); font-weight:700; }
        .alert { border-radius:10px; padding:12px 14px; font-weight:600; }
        .alert-success { background:#dcfce7; color:#166534; border:1px solid #86efac; }
        .alert-error { background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; }
        .form-input { width:100%; margin-top:4px; border:1px solid var(--line); border-radius:8px; padding:8px; background:#fff; }
        .btn-primary { border:none; border-radius:8px; background:var(--blue); color:#fff; padding:9px 12px; font-weight:700; cursor:pointer; }
        .btn-secondary { border:1px solid var(--line); border-radius:8px; background:#fff; color:#334155; padding:8px 12px; cursor:pointer; }
        @media (max-width: 860px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar { border-right: none; border-bottom: 1px solid var(--line); padding-bottom: 16px; }
            .sidebar .menu { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .headline h1 { font-size: 32px; }
        }
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div>
                <div class="brand">ArtisanGroup</div>
                <p class="brand-sub">Warehouse Admin</p>
            </div>
            <nav class="menu">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('products') }}" class="{{ request()->routeIs('products') ? 'active' : '' }}">Products</a>
                <a href="{{ route('categories') }}" class="{{ request()->routeIs('categories') ? 'active' : '' }}">Categories</a>
                <a href="{{ route('low-stock') }}" class="{{ request()->routeIs('low-stock') ? 'active' : '' }}">Low Stock</a>
                <a href="{{ route('reports') }}" class="{{ request()->routeIs('reports') ? 'active' : '' }}">Reports</a>
                <a href="{{ route('settings') }}" class="{{ request()->routeIs('settings') ? 'active' : '' }}">Settings</a>
            </nav>
            <div class="push"></div>
            <div class="owner">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->full_name ?? 'U', 0, 1)) }}</span>
                <div>
                    <div style="font-weight:700;">{{ auth()->user()->full_name }}</div>
                    <div style="font-size:12px;color:var(--muted);">{{ auth()->user()->username }}</div>
                </div>
            </div>
        </aside>

        <main>
            <header class="top">
                <form class="search-form" method="GET" action="{{ route('products') }}" role="search">
                    <input class="search" type="search" name="q" value="{{ request('q') }}" placeholder="Search products or categories..." autocomplete="off" aria-label="Search inventory">
                    <button type="submit" class="btn-secondary" style="white-space:nowrap;">Search</button>
                    @if (request()->routeIs('products') && request()->filled('q'))
                        <a href="{{ route('products') }}" class="btn-secondary" style="text-decoration:none;white-space:nowrap;">Clear</a>
                    @endif
                </form>
                <div class="top-actions">
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button class="add-btn" type="submit">Logout</button>
                    </form>
                </div>
            </header>
            <section class="content">
                <div class="page-shell">
                    @if (! empty($settingsMaintenance ?? false))
                        <div class="alert" style="background:#fef3c7;color:#92400e;border:1px solid #fcd34d;">
                            <strong>Maintenance mode is on.</strong> Finish changes and turn it off in Settings when you are done.
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-error">{{ session('error') }}</div>
                    @endif
                    @yield('content')
                </div>
            </section>
        </main>
    </div>
</body>
</html>
