@php
    $payload = is_array($report->payload) ? $report->payload : [];
    $summary = is_array($payload['summary'] ?? null) ? $payload['summary'] : [];
    $topProducts = is_array($payload['top_products'] ?? null) ? $payload['top_products'] : [];
    $revenueByDay = is_array($payload['revenue_by_day'] ?? null) ? $payload['revenue_by_day'] : [];
    $paymentStats = is_array($payload['payment_method_stats'] ?? null) ? $payload['payment_method_stats'] : [];
    $purchaseItems = is_array($payload['purchase_items_monthly'] ?? null) ? $payload['purchase_items_monthly'] : [];
    $purchaseMonthLabel = $payload['purchase_month_label'] ?? null;

    $rp = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');

    $todayRev = (float) ($summary['today_revenue'] ?? $report->today_revenue ?? 0);
    $todayCount = (int) ($summary['today_count'] ?? $report->today_count ?? 0);
    $weekRev = (float) ($summary['week_revenue'] ?? 0);
    $monthRev = (float) ($summary['month_revenue'] ?? $report->month_revenue ?? 0);

    $hasProfit = array_key_exists('today_profit', $summary) || array_key_exists('month_profit', $summary);
    $todayProfit = (float) ($summary['today_profit'] ?? 0);
    $weekProfit = (float) ($summary['week_profit'] ?? 0);
    $monthProfit = (float) ($summary['month_profit'] ?? $report->month_profit ?? 0);

    $hasPurchase = array_key_exists('today_purchase', $summary) || array_key_exists('month_purchase', $summary) || count($purchaseItems) > 0;
    $todayPurchase = (float) ($summary['today_purchase'] ?? 0);
    $monthPurchase = (float) ($summary['month_purchase'] ?? $report->month_purchase ?? 0);

    $maxDayRev = 0.0;
    foreach ($revenueByDay as $d) {
        $val = (float) ($d['revenue'] ?? 0);
        if ($val > $maxDayRev) $maxDayRev = $val;
    }

    $maxProdQty = 0.0;
    foreach ($topProducts as $p) {
        $q = (float) ($p['qty'] ?? 0);
        if ($q > $maxProdQty) $maxProdQty = $q;
    }

    $totalPaymentRev = 0.0;
    foreach ($paymentStats as $ps) {
        $totalPaymentRev += (float) ($ps['revenue'] ?? 0);
    }
@endphp

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
        <div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                <h2 style="margin:0; font-size:20px; font-weight:800;">{{ $report->store_name ?: 'KulaPOS' }}</h2>
                <span class="pill {{ $report->sync_type === 'auto' ? 'pill-info' : 'pill-primary' }}">
                    {{ $report->sync_type === 'auto' ? 'Auto-Sync' : 'Manual Publish' }}
                </span>
            </div>
            <div class="muted" style="margin-top:4px;">
                {{ $report->store_address ?: '-' }}
                @if($report->store_phone)
                    • {{ $report->store_phone }}
                @endif
            </div>
            <div class="muted" style="margin-top:2px;">
                Snapshot: {{ ($report->snapshot_at ?? $report->created_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
            </div>
        </div>
        <div class="no-print" style="display:flex; gap:8px; flex-wrap:wrap;">
            <button type="button" class="btn btn-outline btn-sm" onclick="window.print()">Cetak / PDF</button>
            <button type="button" class="btn btn-primary btn-sm" onclick="navigator.clipboard?.writeText('{{ url('/r/' . $report->id) }}').then(() => alert('Link laporan disalin!'))">Salin Link</button>
        </div>
    </div>
</div>

{{-- KPI Omzet --}}
<div class="grid-3" style="margin-bottom:14px;">
    <div class="kpi">
        <div class="kpi-label">Pendapatan Hari Ini</div>
        <div class="kpi-value" style="color:var(--primary);">{{ $rp($todayRev) }}</div>
        <div class="kpi-sub">{{ $todayCount }} transaksi selesai</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Pendapatan 7 Hari Terakhir</div>
        <div class="kpi-value" style="color:#0891B2;">{{ $rp($weekRev) }}</div>
        <div class="kpi-sub">Akumulasi 7 hari</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Pendapatan Bulan Ini</div>
        <div class="kpi-value" style="color:var(--success);">{{ $rp($monthRev) }}</div>
        <div class="kpi-sub">Bulan berjalan</div>
    </div>
</div>

{{-- KPI Laba --}}
@if($hasProfit)
<div class="grid-3" style="margin-bottom:16px;">
    <div class="kpi">
        <div class="kpi-label">Laba Hari Ini</div>
        <div class="kpi-value" style="color:{{ $todayProfit >= 0 ? 'var(--success)' : 'var(--danger)' }};">{{ $rp($todayProfit) }}</div>
        <div class="kpi-sub">Setelah diskon &amp; HPP</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Laba 7 Hari Terakhir</div>
        <div class="kpi-value" style="color:{{ $weekProfit >= 0 ? 'var(--success)' : 'var(--danger)' }};">{{ $rp($weekProfit) }}</div>
        <div class="kpi-sub">7 hari terakhir</div>
    </div>
    <div class="kpi">
        <div class="kpi-label">Laba Bulan Ini</div>
        <div class="kpi-value" style="color:{{ $monthProfit >= 0 ? 'var(--success)' : 'var(--danger)' }};">{{ $rp($monthProfit) }}</div>
        <div class="kpi-sub">Bulan berjalan</div>
    </div>
</div>
@endif

{{-- Grafik 7 Hari --}}
<div class="card">
    <h3 class="card-title">Pendapatan 7 Hari Terakhir</h3>
    @if(count($revenueByDay) === 0)
        <div class="muted">Belum ada data transaksi 7 hari terakhir.</div>
    @else
        <div class="bar-chart">
            @foreach($revenueByDay as $d)
                @php
                    $val = (float) ($d['revenue'] ?? 0);
                    $pct = $maxDayRev > 0 ? max(4, round(($val / $maxDayRev) * 100)) : 4;
                    $dayStr = (string) ($d['day'] ?? '');
                    $shortDay = strlen($dayStr) >= 10 ? substr($dayStr, 8, 2) . '/' . substr($dayStr, 5, 2) : $dayStr;
                @endphp
                <div class="bar-col" title="{{ $dayStr }}: {{ $rp($val) }} ({{ (int) ($d['count'] ?? 0) }} trx)">
                    <div class="bar-val">{{ $val >= 1000 ? number_format($val / 1000, 0) . 'rb' : number_format($val, 0) }}</div>
                    <div class="bar-fill" style="height: {{ $pct }}%;"></div>
                    <div class="bar-lbl">{{ $shortDay }}</div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="grid-2">
    {{-- Top Produk --}}
    <div class="card">
        <h3 class="card-title">Top Produk Terlaris</h3>
        @if(count($topProducts) === 0)
            <div class="muted">Belum ada data penjualan produk.</div>
        @else
            @foreach(array_slice($topProducts, 0, 10) as $idx => $p)
                @php
                    $qty = (float) ($p['qty'] ?? 0);
                    $rev = (float) ($p['revenue'] ?? 0);
                    $pct = $maxProdQty > 0 ? round(($qty / $maxProdQty) * 100) : 0;
                @endphp
                <div style="padding:10px 0; border-bottom:1px solid var(--border);">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                        <div style="font-weight:600; font-size:13px;">{{ $idx + 1 }}. {{ $p['product_name'] ?? '-' }}</div>
                        <div style="text-align:right; white-space:nowrap;">
                            <span class="pill pill-primary">{{ (int) $qty }} terjual</span>
                            <div class="muted" style="margin-top:2px;">{{ $rp($rev) }}</div>
                        </div>
                    </div>
                    <div class="progress-track">
                        <div class="progress-bar" style="width: {{ $pct }}%;"></div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    {{-- Metode Pembayaran --}}
    <div class="card">
        <h3 class="card-title">Metode Pembayaran</h3>
        @if(count($paymentStats) === 0)
            <div class="muted">Belum ada data metode pembayaran.</div>
        @else
            @foreach($paymentStats as $ps)
                @php
                    $rev = (float) ($ps['revenue'] ?? 0);
                    $cnt = (int) ($ps['count'] ?? 0);
                    $pct = $totalPaymentRev > 0 ? round(($rev / $totalPaymentRev) * 100, 1) : 0;
                @endphp
                <div style="padding:10px 0; border-bottom:1px solid var(--border);">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                        <div>
                            <div style="font-weight:600; font-size:14px;">{{ $ps['payment_method'] ?? '-' }}</div>
                            <div class="muted">{{ $cnt }} transaksi ({{ $pct }}%)</div>
                        </div>
                        <div style="font-weight:800; color:var(--primary);">{{ $rp($rev) }}</div>
                    </div>
                    <div class="progress-track">
                        <div class="progress-bar" style="width: {{ $pct }}%; background:var(--accent);"></div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

{{-- Laporan Belanja Bulanan --}}
@if($hasPurchase)
<div class="card">
    <h3 class="card-title">
        <span>Laporan Belanja Barang {{ $purchaseMonthLabel ? '(' . $purchaseMonthLabel . ')' : '(Bulan Ini)' }}</span>
        <span class="pill pill-warning">Total Bulan Ini: {{ $rp($monthPurchase) }}</span>
    </h3>
    <div class="grid-2" style="margin-bottom:14px;">
        <div class="kpi">
            <div class="kpi-label">Belanja Hari Ini</div>
            <div class="kpi-value" style="color:var(--warning);">{{ $rp($todayPurchase) }}</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Belanja Bulan Ini</div>
            <div class="kpi-value" style="color:var(--primary);">{{ $rp($monthPurchase) }}</div>
        </div>
    </div>
    @if(count($purchaseItems) === 0)
        <div class="muted">Belum ada item belanja yang tercatat pada bulan ini.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Item Belanja</th>
                        <th>Kategori</th>
                        <th class="text-right">Total Qty</th>
                        <th class="text-right">Frekuensi</th>
                        <th class="text-right">Total Pengeluaran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseItems as $item)
                        <tr>
                            <td style="font-weight:600;">{{ $item['item_name'] ?? '-' }}</td>
                            <td class="muted">{{ $item['category_name'] ?? '-' }}</td>
                            <td class="text-right">
                                <span class="pill pill-primary">
                                    {{ (int) ($item['total_quantity'] ?? 0) }} {{ $item['unit'] ?? 'pcs' }}
                                </span>
                            </td>
                            <td class="text-right muted">{{ (int) ($item['purchase_count'] ?? 0) }}x</td>
                            <td class="text-right" style="font-weight:700;">{{ $rp($item['total_amount'] ?? 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endif
