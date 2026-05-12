<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtisanGroup Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --blue: #0d2f8b;
            --text: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg: #f8fafc;
            --card: #ffffff;
            --ok: #10b981;
            --warn: #f59e0b;
            --danger: #ef4444;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, "Segoe UI", Tahoma, Arial, sans-serif;
            color: var(--text);
            background: var(--bg);
        }
        .layout {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 240px 1fr;
        }
        .sidebar {
            background: #fff;
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            padding: 20px 14px;
            gap: 18px;
        }
        .brand {
            font-weight: 800;
            font-size: 34px;
            letter-spacing: -1px;
            color: var(--blue);
            margin: 8px 8px 0;
            line-height: 1;
        }
        .brand-sub {
            margin: 0 8px;
            color: var(--muted);
            font-size: 13px;
        }
        .menu { display: grid; gap: 8px; margin-top: 8px; }
        .menu a {
            text-decoration: none;
            color: #334155;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 12px 12px;
            display: flex;
            gap: 10px;
            align-items: center;
            font-weight: 600;
        }
        .menu a.active {
            color: var(--blue);
            border-color: #c7d2fe;
            background: #eef2ff;
        }
        .menu a:hover { background: #f8fafc; }
        .push { flex: 1; }
        .quick-btn {
            border: none;
            border-radius: 10px;
            background: var(--blue);
            color: #fff;
            font-weight: 700;
            padding: 12px;
            width: 100%;
            cursor: pointer;
        }
        .owner {
            margin-top: 10px;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8fafc;
        }
        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            background: #cbd5e1;
        }
        .top {
            background: #fff;
            border-bottom: 1px solid var(--line);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            justify-content: space-between;
        }
        .search {
            width: 280px;
            border: 1px solid var(--line);
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
        }
        .nav {
            display: flex;
            gap: 18px;
            align-items: center;
            color: #334155;
            font-weight: 600;
        }
        .nav a { text-decoration: none; color: inherit; }
        .nav a.active { color: var(--blue); }
        .add-btn {
            border: none;
            border-radius: 9px;
            background: var(--blue);
            color: #fff;
            padding: 10px 16px;
            font-weight: 700;
        }
        .content {
            padding: 22px 20px 26px;
            display: grid;
            gap: 18px;
        }
        .headline { display: flex; justify-content: space-between; align-items: center; }
        .headline h1 { margin: 0; font-size: 42px; letter-spacing: -1px; }
        .headline p { margin: 4px 0 0; color: var(--muted); font-size: 18px; }
        .badge {
            background: #ecfeff;
            color: #0369a1;
            border: 1px solid #bae6fd;
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 700;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 14px;
        }
        .card .t { font-size: 14px; color: var(--muted); font-weight: 600; text-transform: uppercase; }
        .card .v { font-size: 42px; font-weight: 800; margin-top: 6px; line-height: 1; }
        .up { color: var(--ok); font-weight: 700; font-size: 14px; }
        .warn { color: var(--danger); }
        .grid {
            display: grid;
            grid-template-columns: 2.1fr 1fr;
            gap: 14px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            padding: 12px 8px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            font-size: 14px;
        }
        th { color: var(--muted); font-weight: 700; }
        .pill {
            display: inline-block;
            border-radius: 999px;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 700;
        }
        .in { background: #dcfce7; color: #15803d; }
        .low { background: #fef3c7; color: #a16207; }
        .out { background: #fee2e2; color: #b91c1c; }
        .donut {
            width: 220px;
            aspect-ratio: 1/1;
            border-radius: 50%;
            margin: 12px auto;
            background:
                conic-gradient(#0d2f8b 0 65%, #f59e0b 65% 85%, #ef4444 85% 100%);
            position: relative;
        }
        .donut::after {
            content: "1,540\ATotal Units";
            white-space: pre;
            text-align: center;
            position: absolute;
            inset: 28px;
            background: #fff;
            border-radius: 50%;
            display: grid;
            place-content: center;
            font-weight: 800;
            line-height: 1.3;
            color: #0f172a;
        }
        .legend { display: grid; gap: 8px; margin-top: 8px; }
        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }
        .tip {
            margin-top: 14px;
            border-radius: 12px;
            padding: 16px;
            color: #fff;
            min-height: 120px;
            background: linear-gradient(135deg, #0d2f8b, #2563eb);
            display: grid;
            align-content: end;
        }
        @media (max-width: 1200px) {
            .grid { grid-template-columns: 1fr; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 860px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar { display: none; }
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
                <a href="#" class="active">📦 Products</a>
                <a href="#">🏷️ Categories</a>
                <a href="#">📋 Restock</a>
                <a href="#">⚠️ Low Stock</a>
            </nav>
            <div class="push"></div>
            <button class="quick-btn">Quick Scan</button>
            <div class="owner">
                <span class="avatar">SJ</span>
                <div>
                    <div style="font-weight:700;">Sarah Jenkins</div>
                    <div style="font-size:12px;color:var(--muted);">Owner</div>
                </div>
            </div>
            <a href="#" style="text-decoration:none;color:#334155;font-weight:600;padding:4px 8px;">↪ Logout</a>
        </aside>

        <main>
            <header class="top">
                <input class="search" type="text" placeholder="Search inventory..." />
                <nav class="nav">
                    <a href="#" class="active">Dashboard</a>
                    <a href="#">Reports</a>
                    <a href="#">Settings</a>
                    <span>🔔</span>
                    <span>❔</span>
                    <a href="#">Export</a>
                    <button class="add-btn">Add Product</button>
                </nav>
            </header>

            <section class="content">
                <div class="headline">
                    <div>
                        <h1>Welcome back, Sarah Jenkins</h1>
                        <p>Managing Jenkins Hardware Store • Today is October 24, 2023</p>
                    </div>
                    <span class="badge">● System Operational</span>
                </div>

                <div class="stats">
                    <article class="card">
                        <div class="t">Total Products</div>
                        <div class="v">124</div>
                    </article>
                    <article class="card">
                        <div class="t">Items In Stock</div>
                        <div class="v">1,540</div>
                    </article>
                    <article class="card">
                        <div class="t">Inventory Value</div>
                        <div class="v">$45,200</div>
                    </article>
                    <article class="card">
                        <div class="t warn">Low Stock Alerts</div>
                        <div class="v warn">8</div>
                    </article>
                </div>

                <div class="grid">
                    <article class="card">
                        <h2 style="margin:0 0 8px 0;">Recent Stock Movements</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>Galvanized Steel Bolts (M8)</td><td>Inbound</td><td class="up">+500</td><td><span class="pill in">In Stock</span></td><td>2 mins ago</td></tr>
                                <tr><td>Cordless Drill Pro 18V</td><td>Outbound</td><td class="warn">-2</td><td><span class="pill low">Low Stock</span></td><td>15 mins ago</td></tr>
                                <tr><td>Premium Exterior Paint - White</td><td>Inbound</td><td class="up">+24</td><td><span class="pill in">In Stock</span></td><td>1 hour ago</td></tr>
                                <tr><td>Precision Screwdriver Set</td><td>Outbound</td><td class="warn">-15</td><td><span class="pill out">Out of Stock</span></td><td>3 hours ago</td></tr>
                                <tr><td>Heavy Duty Work Gloves</td><td>Adjustment</td><td>-5</td><td><span class="pill in">In Stock</span></td><td>Yesterday</td></tr>
                            </tbody>
                        </table>
                    </article>

                    <div>
                        <article class="card">
                            <h2 style="margin:0;">Stock Distribution</h2>
                            <div class="donut"></div>
                            <div class="legend">
                                <div><span class="dot" style="background:#0d2f8b;"></span>Hand Tools <strong style="float:right;">65%</strong></div>
                                <div><span class="dot" style="background:#f59e0b;"></span>Fasteners <strong style="float:right;">20%</strong></div>
                                <div><span class="dot" style="background:#ef4444;"></span>Hardware <strong style="float:right;">15%</strong></div>
                            </div>
                        </article>
                        <article class="tip">
                            <div style="font-size:28px;font-weight:800;">Optimization Tip</div>
                            <div style="opacity:.9;">Consolidate fastener bin #04 to save 12% storage space.</div>
                        </article>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
