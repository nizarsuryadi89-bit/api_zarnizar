@extends('layouts.kulapos')

@section('title', ($isSuperAdmin ? 'Super Admin' : ($ownMerchant?->name ?? 'Merchant')) . ' - KulaPOS')

@section('body')
    @php
        $rp = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
        $baseUrl = rtrim(url('/'), '/');
    @endphp

    <header class="topbar no-print">
        <div class="topbar-inner">
            <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
                <a href="{{ route('admin.dashboard') }}" class="brand">
                    <span class="brand-badge">K</span>
                    <span>KulaPOS <span class="muted" style="font-weight:500;">{{ $isSuperAdmin ? 'Super Admin' : ($ownMerchant?->name ?? 'Merchant') }}</span></span>
                </a>
                <nav style="display:flex; gap:6px; flex-wrap:wrap;">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm">Laporan</a>
                    @if($isSuperAdmin)
                        <a href="{{ route('admin.merchants.index') }}" class="btn btn-outline btn-sm">Kelola Merchant ({{ $merchants->count() }})</a>
                    @endif
                </nav>
            </div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                <span class="muted">{{ auth()->user()->name ?? 'Admin' }}</span>
                <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('pwd-box').style.display = document.getElementById('pwd-box').style.display === 'none' ? 'block' : 'none'">Ganti Password</button>
                <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        @if(session('status'))
            <div class="alert alert-success no-print">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error no-print">{{ $errors->first() }}</div>
        @endif

        {{-- Form Ganti Password (collapsible) --}}
        <div id="pwd-box" class="card no-print" style="display:none;">
            <div class="card-title">Ganti Password Akun</div>
            <form method="POST" action="{{ route('admin.password.update') }}" class="grid-3">
                @csrf
                <div>
                    <label class="muted" style="display:block; margin-bottom:4px;">Password Saat Ini</label>
                    <input type="password" name="current_password" class="input" required>
                </div>
                <div>
                    <label class="muted" style="display:block; margin-bottom:4px;">Password Baru (min 6 karakter)</label>
                    <input type="password" name="password" class="input" required minlength="6">
                </div>
                <div>
                    <label class="muted" style="display:block; margin-bottom:4px;">Konfirmasi Password Baru</label>
                    <div style="display:flex; gap:8px;">
                        <input type="password" name="password_confirmation" class="input" required minlength="6">
                        <button type="submit" class="btn btn-primary btn-sm" style="white-space:nowrap;">Simpan</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Banner Status Merchant Nonaktif --}}
        @if(! $isSuperAdmin && $ownMerchant && ! $ownMerchant->is_active)
            <div class="alert alert-error no-print">
                Akun merchant Anda sedang <strong>dinonaktifkan</strong> oleh Super Admin. Sinkronisasi laporan baru dari aplikasi KulaPOS sementara dihentikan.
            </div>
        @endif

        {{-- Panduan Koneksi Aplikasi KulaPOS --}}
        <div class="card no-print" style="background:linear-gradient(135deg, rgba(108,99,255,0.06), rgba(10,184,193,0.06));">
            <div class="card-title" style="margin-bottom:6px;">
                <span>Koneksi Aplikasi KulaPOS</span>
                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                    <span class="pill pill-success">Total Snapshot: {{ $totalReportsCount }}</span>
                    @if($isSuperAdmin)
                        <a href="{{ route('admin.merchants.index') }}" class="pill pill-primary">Kelola API Key Merchant →</a>
                    @endif
                </div>
            </div>
            <div class="muted" style="margin-bottom:10px;">
                Masukkan pengaturan berikut di aplikasi <strong>KulaPOS → Pengaturan → Toko → Laporan Online</strong>:
            </div>
            <div class="{{ $ownMerchant ? 'grid-3' : 'grid-2' }}">
                <div style="background:#fff; border:1px solid var(--border); border-radius:10px; padding:10px 12px;">
                    <div class="muted">Base URL Laporan Online</div>
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:4px;">
                        <code style="font-size:12px; word-break:break-all;">{{ $baseUrl }}</code>
                        <button type="button" class="btn btn-outline btn-sm" onclick="navigator.clipboard?.writeText('{{ $baseUrl }}').then(() => alert('Disalin!'))">Salin</button>
                    </div>
                </div>
                <div style="background:#fff; border:1px solid var(--border); border-radius:10px; padding:10px 12px;">
                    <div class="muted">API Base URL Laporan Online</div>
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:4px;">
                        <code style="font-size:12px; word-break:break-all;">{{ $baseUrl }}</code>
                        <button type="button" class="btn btn-outline btn-sm" onclick="navigator.clipboard?.writeText('{{ $baseUrl }}').then(() => alert('Disalin!'))">Salin</button>
                    </div>
                </div>
                @if($ownMerchant)
                    <div style="background:#fff; border:1px solid var(--primary); border-radius:10px; padding:10px 12px;">
                        <div class="muted" style="color:var(--primary); font-weight:600;">API Key / Token Merchant Anda</div>
                        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:4px;">
                            <code style="font-size:12px; word-break:break-all;">{{ $ownMerchant->api_key }}</code>
                            <button type="button" class="btn btn-primary btn-sm" onclick="navigator.clipboard?.writeText('{{ $ownMerchant->api_key }}').then(() => alert('API Key disalin!'))">Salin</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Laporan Terbaru / Terpilih --}}
        @if($activeReport)
            <div style="margin-bottom:8px; display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap;" class="no-print">
                <h2 style="margin:0; font-size:16px; font-weight:700;">
                    {{ request('report') ? 'Detail Laporan Terpilih' : 'Laporan Terbaru Masuk' }}
                    @if($isSuperAdmin && $activeReport->merchant)
                        <span class="pill pill-info" style="margin-left:6px;">{{ $activeReport->merchant->name }}</span>
                    @endif
                </h2>
                <a href="{{ route('reports.public', $activeReport->id) }}" target="_blank" class="btn btn-outline btn-sm">Buka Halaman Publik ↗</a>
            </div>
            @include('reports._report_body', ['report' => $activeReport])
        @else
            <div class="card" style="text-align:center; padding:36px 20px;">
                <h3 style="margin:0 0 6px;">Belum Ada Laporan Masuk</h3>
                <p class="muted" style="margin:0;">
                    @if($isSuperAdmin)
                        Daftarkan merchant di menu <strong>Kelola Merchant</strong>, lalu masukkan URL &amp; API Key merchant pada aplikasi <strong>KulaPOS</strong>.
                    @else
                        Masukkan URL dan <strong>API Key Merchant</strong> Anda di aplikasi <strong>KulaPOS → Pengaturan → Toko → Laporan Online</strong>, lalu tekan <strong>Publikasikan Online</strong> atau aktifkan <strong>Auto-Sync</strong>.
                    @endif
                </p>
            </div>
        @endif

        {{-- Riwayat Semua Laporan --}}
        <div class="card no-print">
            <div class="card-title">
                <span>Riwayat Laporan Online</span>
                <form method="GET" action="{{ route('admin.dashboard') }}" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                    @if($isSuperAdmin && $merchants->isNotEmpty())
                        <select name="merchant_id" class="input" style="width:170px; padding:7px 10px; font-size:13px;">
                            <option value="">Semua Merchant</option>
                            @foreach($merchants as $m)
                                <option value="{{ $m->id }}" @selected($filterMerchantId === $m->id)>{{ $m->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama toko / ID..." class="input" style="width:180px; padding:7px 10px; font-size:13px;">
                    <select name="sync_type" class="input" style="width:125px; padding:7px 10px; font-size:13px;">
                        <option value="">Semua Tipe</option>
                        <option value="manual" @selected($syncType === 'manual')>Manual</option>
                        <option value="auto" @selected($syncType === 'auto')>Auto-Sync</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                    @if($search !== '' || $syncType !== '' || $filterMerchantId > 0)
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">Reset</a>
                    @endif
                </form>
            </div>

            @if($reports->isEmpty())
                <div class="muted">Tidak ada riwayat laporan.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                @if($isSuperAdmin)
                                    <th>Merchant</th>
                                @endif
                                <th>Nama Toko</th>
                                <th>Tipe</th>
                                <th class="text-right">Omzet Hari Ini</th>
                                <th class="text-right">Omzet Bulan Ini</th>
                                <th class="text-right">Belanja Bulan Ini</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $item)
                                <tr style="{{ $activeReport && $activeReport->id === $item->id ? 'background:rgba(108,99,255,0.05);' : '' }}">
                                    <td style="white-space:nowrap;">
                                        {{ ($item->snapshot_at ?? $item->created_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                                    </td>
                                    @if($isSuperAdmin)
                                        <td>
                                            @if($item->merchant)
                                                <span class="pill pill-info">{{ $item->merchant->name }}</span>
                                            @else
                                                <span class="muted">-</span>
                                            @endif
                                        </td>
                                    @endif
                                    <td style="font-weight:600;">{{ $item->store_name ?: 'KulaPOS' }}</td>
                                    <td>
                                        <span class="pill {{ $item->sync_type === 'auto' ? 'pill-info' : 'pill-primary' }}">
                                            {{ $item->sync_type === 'auto' ? 'Auto' : 'Manual' }}
                                        </span>
                                    </td>
                                    <td class="text-right" style="font-weight:700; color:var(--primary);">{{ $rp($item->today_revenue) }}</td>
                                    <td class="text-right">{{ $rp($item->month_revenue) }}</td>
                                    <td class="text-right muted">{{ $rp($item->month_purchase) }}</td>
                                    <td class="text-right" style="white-space:nowrap;">
                                        <a href="{{ route('admin.dashboard', array_filter(['report' => $item->id, 'merchant_id' => $filterMerchantId ?: null])) }}" class="btn btn-outline btn-sm">Lihat</a>
                                        <a href="{{ route('reports.public', $item->id) }}" target="_blank" class="btn btn-outline btn-sm">Link</a>
                                        <form method="POST" action="{{ route('admin.reports.destroy', $item->id) }}" style="display:inline;" onsubmit="return confirm('Hapus laporan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($reports->hasPages())
                    <div style="margin-top:14px; display:flex; justify-content:space-between; align-items:center;">
                        <span class="muted">Halaman {{ $reports->currentPage() }} dari {{ $reports->lastPage() }}</span>
                        <div style="display:flex; gap:8px;">
                            @if($reports->onFirstPage())
                                <span class="btn btn-outline btn-sm" style="opacity:0.4;">Sebelumnya</span>
                            @else
                                <a href="{{ $reports->previousPageUrl() }}" class="btn btn-outline btn-sm">Sebelumnya</a>
                            @endif
                            @if($reports->hasMorePages())
                                <a href="{{ $reports->nextPageUrl() }}" class="btn btn-outline btn-sm">Berikutnya</a>
                            @else
                                <span class="btn btn-outline btn-sm" style="opacity:0.4;">Berikutnya</span>
                            @endif
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </main>
@endsection
