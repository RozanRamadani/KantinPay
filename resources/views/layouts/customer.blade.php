<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Payment Gateway') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fredoka:500,600,700|nunito:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        :root {
            color-scheme: light;
            --bg-top: #fffaf0;
            --bg-bottom: #ffe9d2;
            --surface: #fffdf8;
            --surface-soft: #fff6ea;
            --panel-border: #f1ddc7;
            --text: #2c2219;
            --muted: #7d6550;
            --accent: #e76f2f;
            --accent-hover: #cf5d21;
            --accent-2: #2a9d8f;
            --success: #1f9d65;
            --danger: #c94b4b;
            --warning: #d48806;
            --shadow: 0 18px 45px rgba(159, 87, 26, 0.12);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Nunito', system-ui, sans-serif;
            background:
                radial-gradient(circle at 14% 12%, rgba(255, 171, 111, 0.28), transparent 28%),
                radial-gradient(circle at 86% 8%, rgba(42, 157, 143, 0.2), transparent 26%),
                linear-gradient(180deg, var(--bg-top) 0%, var(--bg-bottom) 100%);
            color: var(--text);
            min-height: 100vh;
        }

        a { color: inherit; text-decoration: none; }

        .shell {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 24px 0 50px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 16px 20px;
            background: rgba(255, 252, 246, 0.85);
            border: 1px solid var(--panel-border);
            border-radius: 20px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(8px);
            position: sticky;
            top: 14px;
            z-index: 10;
        }

        .brand {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .brand strong {
            font-family: 'Fredoka', system-ui, sans-serif;
            font-size: 21px;
            letter-spacing: 0.01em;
            color: #bb4d18;
        }

        .brand span,
        .topbar small,
        .meta,
        .muted {
            color: var(--muted);
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav a, .nav button, .btn {
            border-radius: 999px;
            border: 1px solid transparent;
            transition: transform .18s ease, border-color .18s ease, background .18s ease;
        }

        .nav a, .nav button {
            padding: 9px 14px;
            background: #fff7ec;
            color: #6b4e35;
            border-color: #f0ddc6;
            font-weight: 700;
            cursor: pointer;
        }

        .nav a:hover, .nav button:hover, .btn:hover {
            transform: translateY(-1px) scale(1.01);
            border-color: #dcb892;
        }

        main {
            padding-top: 24px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 18px;
            align-items: start;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--panel-border);
            border-radius: 22px;
            box-shadow: var(--shadow);
        }

        .panel-pad { padding: 24px; }

        .title-xl {
            font-family: 'Fredoka', system-ui, sans-serif;
            font-size: clamp(30px, 4.8vw, 52px);
            line-height: 1.02;
            margin: 0;
            letter-spacing: -0.02em;
            color: #3d2b1f;
        }

        .title-lg {
            margin: 0;
            font-family: 'Fredoka', system-ui, sans-serif;
            font-size: 28px;
            letter-spacing: -0.01em;
            color: #3d2b1f;
        }

        .lead {
            font-size: 17px;
            line-height: 1.68;
            color: var(--muted);
            max-width: 60ch;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .field, .summary-card, .stat {
            border-radius: 16px;
            border: 1px solid var(--panel-border);
            background: var(--surface-soft);
        }

        .field { padding: 14px; }
        label { display: block; font-size: 13px; color: var(--muted); margin-bottom: 8px; }

        input, select, textarea {
            width: 100%;
            background: #fff;
            color: var(--text);
            border: 1px solid #ead5bb;
            border-radius: 12px;
            padding: 12px 13px;
            outline: none;
            font: inherit;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #cf8b47;
            box-shadow: 0 0 0 3px rgba(231, 111, 47, 0.15);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            color: #fff;
            background: linear-gradient(135deg, var(--accent) 0%, #f18f46 100%);
            font-weight: 800;
            font-family: 'Nunito', system-ui, sans-serif;
            border-color: rgba(0, 0, 0, 0.08);
            cursor: pointer;
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--accent-2) 0%, #4ac8b8 100%);
        }

        .btn-ghost {
            background: #fff;
            color: #7a5131;
            border-color: #e5cba8;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .status.pending { background: #fff3dd; color: var(--warning); }
        .status.paid { background: #e6f8ef; color: var(--success); }
        .status.failed { background: #fde9e9; color: var(--danger); }
        .status.neutral { background: #e9f8f6; color: #227569; }

        .flash {
            margin-top: 18px;
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 14px;
            background: #eaf8ef;
            border: 1px solid #bee2cb;
            color: #1d7a4d;
        }

        .stack { display: grid; gap: 14px; }

        .summary-card { padding: 18px; }
        .summary-card h4 {
            margin: 0 0 6px;
            font-size: 16px;
            color: #433024;
        }

        .summary-card p { margin: 0; color: var(--muted); line-height: 1.6; }
        .cards { display: grid; gap: 14px; }

        .stat { padding: 18px; }
        .stat strong {
            display: block;
            font-size: 30px;
            margin-top: 8px;
            font-family: 'Fredoka', system-ui, sans-serif;
            color: #2f2d2b;
        }

        .divider { height: 1px; background: #f1dfc8; margin: 18px 0; }

        .panel,
        .summary-card,
        .field {
            animation: fadeSlide .35s ease both;
        }

        .vendor-scroll {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding-bottom: 14px;
            margin-bottom: -14px;
            scrollbar-width: none;
        }

        .vendor-scroll::-webkit-scrollbar {
            display: none;
        }

        .vendor-pill {
            flex-shrink: 0;
            padding: 14px 20px;
            background: var(--surface);
            border: 2px solid var(--panel-border);
            border-radius: 100px;
            font-size: 15px;
            font-weight: 700;
            color: #5c412f;
            cursor: pointer;
            transition: all .2s ease;
        }

        .vendor-pill:hover {
            border-color: #dcb892;
            background: #fff;
            transform: translateY(-2px);
        }

        .vendor-pill.active {
            border-color: var(--accent);
            background: #fff7ee;
            color: #cf5d21;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 18px;
            margin-top: 18px;
        }

        .food-card {
            background: #fff;
            border: 2px solid transparent;
            border-radius: 24px;
            overflow: hidden;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: all .2s ease;
            position: relative;
        }

        .food-card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 24px;
            border: 2px solid var(--panel-border);
            pointer-events: none;
            transition: border-color .2s ease;
        }

        .food-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(231, 111, 47, 0.1);
        }

        .food-card:hover::after {
            border-color: #f0ceaa;
        }

        .food-card.selected {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(231, 111, 47, 0.15);
        }

        .food-card.selected::after {
            border-color: var(--accent);
            border-width: 3px;
        }

        .food-card-img {
            width: 100%;
            aspect-ratio: 4/3;
            background: #f4eae0;
            object-fit: cover;
            border-radius: 24px 24px 0 0;
        }

        .food-card-content {
            padding: 16px;
        }

        .food-card-title {
            margin: 0 0 4px;
            font-size: 16px;
            font-weight: 800;
            color: #3b2818;
        }

        .food-card-price {
            font-size: 15px;
            font-weight: 700;
            color: var(--accent);
        }

        .order-panel {
            position: sticky;
            top: 90px;
        }

        .skeleton {
            background: linear-gradient(90deg, #f4eae0 25%, #fdf6f0 50%, #f4eae0 75%);
            background-size: 200% 100%;
            animation: skeletonLoading 1.5s infinite ease-in-out;
            border-radius: 12px;
        }

        @keyframes skeletonLoading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 980px) {
            .hero-grid, .grid-2, .grid-3 { grid-template-columns: 1fr; }
            .topbar { position: static; }
            .title-xl { font-size: clamp(28px, 8vw, 42px); }
        }
    </style>
</head>
<body>
    <div class="shell">
        <header class="topbar">
            <div class="brand">
                <strong>KantinPay Mini App</strong>
                <span>Pemesanan kantin online sederhana dengan pembayaran VA dan QRIS.</span>
            </div>

            <nav class="nav">
                <a href="{{ route('home') }}">Order</a>
                <a href="{{ route('orders.history') }}">Riwayat</a>
                <a href="{{ route('kitchen.index') }}">🍳 Dapur</a>
                <a href="{{ route('display.index') }}" target="_blank">📺 Display</a>
                <a href="{{ route('vendor.dashboard') }}">Vendor</a>
                <a href="{{ route('customers.index') }}">Customer</a>
                <a href="{{ route('customers.create.blob') }}">+ Cst Blob</a>
                <a href="{{ route('customers.create.file') }}">+ Cst File</a>
                @php($currentVendor = session('vendor_id') ? \App\Models\Vendor::find(session('vendor_id')) : null)
                @if ($currentVendor)
                    <small>{{ $currentVendor->name }}</small>
                    <form method="POST" action="{{ route('vendor.logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('vendor.login') }}">Vendor Login</a>
                @endif
            </nav>
        </header>

        <main>
            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
