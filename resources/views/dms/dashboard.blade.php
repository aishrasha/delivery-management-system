<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delivery Management System</title>
    <style>
        :root {
            --ink: #18212f;
            --muted: #607086;
            --line: #dbe2ea;
            --panel: #ffffff;
            --bg: #f4f7fa;
            --green: #12805c;
            --blue: #2357d8;
            --orange: #b95616;
            --red: #c9343a;
            --cyan: #087c8f;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif;
        }

        .layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        aside {
            background: #122033;
            color: #dce7f5;
            padding: 24px 18px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .brand { font-size: 22px; font-weight: 700; margin-bottom: 6px; }
        .sub { color: #9fb1c7; font-size: 13px; margin-bottom: 22px; }
        nav a {
            display: block;
            color: #dce7f5;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 4px;
            font-size: 14px;
        }
        nav a:hover, nav a.active { background: #1f3552; }

        main { padding: 24px; }
        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        h1 { margin: 0; font-size: 28px; }
        h2 { margin: 0 0 12px; font-size: 18px; }
        h3 { margin: 0 0 8px; font-size: 15px; }
        p { margin: 0; color: var(--muted); }
        .filters, .actions { display: flex; flex-wrap: wrap; gap: 8px; }
        .pill, button, select, input {
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
            border-radius: 6px;
            padding: 9px 10px;
            font-size: 13px;
        }
        button.primary { background: var(--blue); border-color: var(--blue); color: #fff; }
        .grid { display: grid; gap: 16px; }
        .metrics { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .two { grid-template-columns: 1.35fr .65fr; }
        .three { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        section, .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 16px;
        }
        .metric strong { display: block; font-size: 24px; margin-top: 8px; }
        .status-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
        .status {
            border-radius: 6px;
            padding: 9px 10px;
            font-size: 12px;
            border: 1px solid var(--line);
            background: #f9fbfc;
        }
        .status strong { display: block; font-size: 18px; margin-top: 4px; }
        .unassigned { border-left: 5px solid var(--orange); }
        .assigned { border-left: 5px solid var(--blue); }
        .in_progress { border-left: 5px solid var(--cyan); }
        .done, .free { border-left: 5px solid var(--green); }
        .canceled, .delayed, .offline { border-left: 5px solid var(--red); }
        .break, .returning { border-left: 5px solid #7b5dbb; }
        .order-strip { display: flex; overflow-x: auto; gap: 12px; padding-bottom: 6px; }
        .order-card {
            min-width: 280px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 12px;
            background: #fbfcfe;
        }
        .order-card header { display: flex; justify-content: space-between; gap: 8px; margin-bottom: 10px; }
        .tag { border-radius: 999px; padding: 4px 8px; background: #e8edf7; color: #24405f; font-size: 12px; white-space: nowrap; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid var(--line); vertical-align: top; }
        th { color: var(--muted); font-weight: 700; }
        .map {
            min-height: 320px;
            border: 1px solid var(--line);
            border-radius: 8px;
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(90deg, rgba(35, 87, 216, .10) 1px, transparent 1px),
                linear-gradient(rgba(35, 87, 216, .10) 1px, transparent 1px),
                #eef6f7;
            background-size: 36px 36px;
        }
        .zone-shape {
            position: absolute;
            border: 2px solid rgba(8, 124, 143, .5);
            background: rgba(8, 124, 143, .12);
            border-radius: 42% 58% 48% 52%;
        }
        .driver-dot {
            position: absolute;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 0 5px rgba(18, 128, 92, .18);
        }
        .driver-dot.busy { background: var(--orange); box-shadow: 0 0 0 5px rgba(185, 86, 22, .18); }
        .module-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .module { border: 1px solid var(--line); border-radius: 6px; padding: 12px; background: #fbfcfe; }
        .muted { color: var(--muted); }
        .right { text-align: right; }
        @media (max-width: 980px) {
            .layout { grid-template-columns: 1fr; }
            aside { position: static; height: auto; }
            .metrics, .two, .three, .module-list { grid-template-columns: 1fr; }
            .topbar { display: block; }
            .actions { margin-top: 12px; }
        }
    </style>
</head>
<body>
<div class="layout">
    <aside>
        <div class="brand">DeliveryMS</div>
        <div class="sub">Multi-store dispatch platform</div>
        <nav>
            @foreach(array_keys($modules) as $module)
                <a href="#{{ \Illuminate\Support\Str::slug($module) }}" class="{{ $loop->first ? 'active' : '' }}">{{ $module }}</a>
            @endforeach
        </nav>
    </aside>

    <main>
        <div class="topbar">
            <div>
                <h1>Delivery Management System</h1>
                <p>Operational dashboard built from the uploaded specification.</p>
            </div>
            <div class="actions">
                <select><option>All locations</option><option>Muscat</option><option>Seeb</option></select>
                <select><option>All brands</option><option>Urban Bites</option><option>Fresh Basket</option></select>
                <select><option>This month</option><option>Today</option><option>This week</option></select>
                <button>Clear</button>
                <button class="primary">Download Full Report</button>
            </div>
        </div>

        <section id="dashboard">
            <h2>Dashboard Analytics</h2>
            <div class="grid metrics">
                <div class="metric card"><p>Total Sales</p><strong>{{ number_format($metrics['lifetime_sales'], 3) }} OMR</strong></div>
                <div class="metric card"><p>Revenue Earned</p><strong>{{ number_format($metrics['revenue_earned'], 3) }} OMR</strong></div>
                <div class="metric card"><p>Driver Earnings</p><strong>{{ number_format($metrics['driver_earnings'], 3) }} OMR</strong></div>
                <div class="metric card"><p>Pending COD</p><strong>{{ number_format($metrics['cod_pending'], 3) }} OMR</strong></div>
            </div>
        </section>

        <br>

        <section id="orders">
            <h2>Orders</h2>
            <div class="filters">
                <input placeholder="Search order number">
                <select><option>Account</option></select>
                <select><option>Team</option></select>
                <select><option>Geography</option></select>
                <select><option>Store</option></select>
                <select><option>Driver</option></select>
                <button class="primary">Place Order</button>
                <button>Upload Bulk Orders</button>
            </div>
            <br>
            <div class="status-row">
                @foreach(['unassigned', 'assigned', 'in_progress', 'done', 'canceled'] as $status)
                    <div class="status {{ $status }}">{{ strtoupper(str_replace('_', ' ', $status)) }}<strong>{{ $ordersByStatus[$status] ?? 0 }}</strong></div>
                @endforeach
            </div>
            <div class="order-strip">
                @foreach($orders as $order)
                    <article class="order-card {{ $order->status }}">
                        <header>
                            <strong>{{ $order->order_number }}</strong>
                            <span class="tag">{{ strtoupper(str_replace('_', ' ', $order->status)) }}</span>
                        </header>
                        <p>{{ $order->brand_name }} - {{ $order->branch_name }}</p>
                        <p>{{ $order->customer_name }} | {{ $order->zone_name }}</p>
                        <p>Driver: {{ $order->driver_name ?? 'Unassigned' }}</p>
                        <p>Distance: {{ number_format($order->distance_km, 2) }} km | Fee: {{ number_format($order->delivery_fee, 3) }} OMR</p>
                    </article>
                @endforeach
            </div>
        </section>

        <br>

        <div class="grid two">
            <section id="live-tracking">
                <h2>Live Tracking</h2>
                <div class="status-row">
                    @foreach(['returning', 'free', 'assigned', 'in_progress', 'break', 'delayed', 'offline'] as $status)
                        <div class="status {{ $status }}">{{ strtoupper(str_replace('_', ' ', $status)) }}<strong>{{ $driversByStatus[$status] ?? 0 }}</strong></div>
                    @endforeach
                </div>
                <div class="map">
                    <div class="zone-shape" style="left: 8%; top: 12%; width: 38%; height: 48%;"></div>
                    <div class="zone-shape" style="right: 10%; bottom: 9%; width: 42%; height: 52%;"></div>
                    <div class="driver-dot" title="Free driver" style="left: 23%; top: 35%;"></div>
                    <div class="driver-dot busy" title="In progress driver" style="left: 62%; top: 51%;"></div>
                    <div class="driver-dot busy" title="Assigned driver" style="left: 73%; top: 27%;"></div>
                </div>
            </section>

            <section id="driver-management">
                <h2>Driver Management</h2>
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Status</th><th class="right">COD</th></tr></thead>
                    <tbody>
                    @foreach($drivers as $driver)
                        <tr>
                            <td>{{ $driver->driver_code }}</td>
                            <td>{{ $driver->name }}<br><span class="muted">{{ $driver->zone_name }} | {{ $driver->plate_number }}</span></td>
                            <td>{{ ucfirst(str_replace('_', ' ', $driver->status)) }}</td>
                            <td class="right">{{ number_format($driver->cod_balance, 3) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </section>
        </div>

        <br>

        <div class="grid three">
            <section id="zones">
                <h2>Top Delivery Areas</h2>
                <table>
                    <thead><tr><th>Area</th><th>Orders</th><th class="right">Sales</th></tr></thead>
                    <tbody>
                    @foreach($topAreas as $area)
                        <tr><td>{{ $area->zone_name }}</td><td>{{ $area->orders_count }}</td><td class="right">{{ number_format($area->sales, 3) }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </section>

            <section id="client">
                <h2>Top Outlets</h2>
                <table>
                    <thead><tr><th>Branch</th><th>Orders</th><th class="right">Sales</th></tr></thead>
                    <tbody>
                    @foreach($topOutlets as $outlet)
                        <tr><td>{{ $outlet->name }}</td><td>{{ $outlet->orders_count }}</td><td class="right">{{ number_format($outlet->sales, 3) }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </section>

            <section id="cashier">
                <h2>Cashier COD</h2>
                <table>
                    <thead><tr><th>Driver</th><th class="right">Balance</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach($codDrivers as $driver)
                        <tr>
                            <td>{{ $driver->name }}</td>
                            <td class="right">{{ number_format($driver->cod_balance, 3) }}</td>
                            <td>{{ $driver->is_defaulting ? 'Defaulting' : 'Enabled' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </section>
        </div>

        <br>

        <div class="grid two">
            <section id="reports">
                <h2>Reports</h2>
                <div class="grid three">
                    @foreach($paymentBreakdown as $payment)
                        <div class="card">
                            <h3>{{ ucfirst($payment->payment_method) }}</h3>
                            <p>{{ $payment->orders_count }} orders</p>
                            <strong>{{ number_format($payment->sales, 3) }} OMR</strong>
                        </div>
                    @endforeach
                </div>
            </section>

            <section id="admin-settings">
                <h2>Pricing Rules</h2>
                <table>
                    <thead><tr><th>Scope</th><th>Model</th><th>Version</th></tr></thead>
                    <tbody>
                    @foreach($pricingRules as $rule)
                        <tr>
                            <td>{{ class_basename($rule->priceable_type) }} #{{ $rule->priceable_id }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $rule->model_type)) }}</td>
                            <td>v{{ $rule->version }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </section>
        </div>

        <br>

        <section id="vehicles">
            <h2>Module Coverage</h2>
            <div class="module-list">
                @foreach($modules as $name => $summary)
                    <div class="module" id="{{ \Illuminate\Support\Str::slug($name) }}">
                        <h3>{{ $name }}</h3>
                        <p>{{ $summary }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
</div>
</body>
</html>
