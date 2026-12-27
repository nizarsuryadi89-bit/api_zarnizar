<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KulaPOS - Laporan Online')</title>
    <style>
        :root {
            --primary: #6C63FF;
            --primary-dark: #4B44CC;
            --accent: #0AB8C1;
            --success: #16A34A;
            --danger: #DC2626;
            --warning: #D97706;
            --bg: #F4F6FB;
            --card: #FFFFFF;
            --text: #1E293B;
            --muted: #64748B;
            --border: #E2E8F0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        a { color: var(--primary); text-decoration: none; }
        .topbar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .topbar-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 18px;
            color: var(--text);
        }
        .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
        }
        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 20px 16px 48px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 16px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .card-title {
            margin: 0 0 12px;
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 768px) {
            .grid-3, .grid-2 { grid-template-columns: 1fr; }
        }
        .kpi {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px 16px;
        }
        .kpi-label { font-size: 12px; color: var(--muted); font-weight: 500; }
        .kpi-value { font-size: 20px; font-weight: 800; margin: 4px 0 2px; }
        .kpi-sub { font-size: 11px; color: var(--muted); }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .pill-primary { background: rgba(108, 99, 255, 0.12); color: var(--primary); }
        .pill-success { background: rgba(22, 163, 74, 0.12); color: var(--success); }
        .pill-info { background: rgba(10, 184, 193, 0.14); color: #0891B2; }
        .pill-warning { background: rgba(217, 119, 6, 0.12); color: var(--warning); }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity .15s;
        }
        .btn:hover { opacity: 0.9; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-outline { background: #fff; border-color: var(--border); color: var(--text); }
        .btn-danger { background: rgba(220, 38, 38, 0.1); color: var(--danger); border-color: rgba(220, 38, 38, 0.25); }
        .btn-sm { padding: 6px 10px; font-size: 12px; border-radius: 8px; }
        .input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            background: #fff;
            color: var(--text);
        }
        .input:focus { outline: 2px solid rgba(108, 99, 255, 0.25); border-color: var(--primary); }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid var(--border); }
        th { color: var(--muted); font-size: 12px; font-weight: 600; background: #F8FAFC; }
        .table-wrap { overflow-x: auto; }
        .progress-track {
            width: 100%;
            height: 6px;
            border-radius: 999px;
            background: #E2E8F0;
            overflow: hidden;
            margin-top: 6px;
        }
        .progress-bar {
            height: 100%;
            border-radius: 999px;
            background: var(--primary);
        }
        .bar-chart {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 8px;
            height: 170px;
            padding-top: 16px;
        }
        .bar-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
            justify-content: flex-end;
        }
        .bar-fill {
            width: 100%;
            max-width: 36px;
            min-height: 4px;
            border-radius: 8px 8px 2px 2px;
            background: linear-gradient(180deg, var(--primary), var(--primary-dark));
        }
        .bar-val { font-size: 10px; color: var(--muted); margin-bottom: 4px; text-align: center; }
        .bar-lbl { font-size: 11px; color: var(--muted); margin-top: 6px; }
        .alert {
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        .alert-success { background: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }
        .alert-error { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }
        .muted { color: var(--muted); font-size: 12px; }
        .text-right { text-align: right; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .card { box-shadow: none; break-inside: avoid; }
        }
    </style>
</head>
<body>
    @yield('body')
</body>
</html>
