@extends('layouts.kulapos')

@section('title', 'Kelola Merchant - KulaPOS Super Admin')

@section('body')
    @php
        $baseUrl = rtrim(url('/'), '/');
    @endphp

    <header class="topbar no-print">
        <div class="topbar-inner">
            <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
                <a href="{{ route('admin.dashboard') }}" class="brand">
                    <span class="brand-badge">K</span>
                    <span>KulaPOS <span class="muted" style="font-weight:500;">Super Admin</span></span>
                </a>
                <nav style="display:flex; gap:6px; flex-wrap:wrap;">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">Laporan</a>
                    <a href="{{ route('admin.merchants.index') }}" class="btn btn-primary btn-sm">Kelola Merchant ({{ $totalMerchants }})</a>
                </nav>
            </div>
            <div style="display:flex; align-items:center; gap:8px;">
                <span class="muted">{{ auth()->user()->name ?? 'Super Admin' }}</span>
                <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        {{-- Info Kredensial Merchant Baru --}}
        @if(session('created_merchant'))
            @php $cm = session('created_merchant'); @endphp
            <div class="card" style="border-color:var(--success); background:#F0FDF4;">
                <div class="card-title" style="color:#166534;">
                    <span>Kredensial Merchant Baru: {{ $cm['name'] }}</span>
                    <button type="button" class="btn btn-primary btn-sm" onclick="navigator.clipboard?.writeText('Login Web KulaPOS: {{ $baseUrl }}/admin/login\nEmail: {{ $cm['email'] }}\nPassword: {{ $cm['password'] }}\nAPI Base URL: {{ $baseUrl }}\nAPI Key: {{ $cm['api_key'] }}').then(() => alert('Info lengkap merchant disalin!'))">Salin Semua Info</button>
                </div>
                <div class="muted" style="margin-bottom:8px; color:#166534;">Berikan data berikut ke pemilik merchant untuk login web &amp; menghubungkan aplikasi KulaPOS:</div>
                <div style="font-size:13px; line-height:1.8;">
                    <div><strong>URL Login Web:</strong> <code>{{ $baseUrl }}/admin/login</code></div>
                    <div><strong>Email:</strong> <code>{{ $cm['email'] }}</code></div>
                    <div><strong>Password:</strong> <code>{{ $cm['password'] }}</code></div>
                    <div><strong>API Key Merchant:</strong> <code>{{ $cm['api_key'] }}</code></div>
                </div>
            </div>
        @endif

        {{-- Ringkasan --}}
        <div class="grid-3" style="margin-bottom:16px;">
            <div class="kpi">
                <div class="kpi-label">Total Merchant Terdaftar</div>
                <div class="kpi-value" style="color:var(--primary);">{{ $totalMerchants }}</div>
            </div>
            <div class="kpi">
                <div class="kpi-label">Merchant Aktif</div>
                <div class="kpi-value" style="color:var(--success);">{{ $activeMerchants }}</div>
            </div>
            <div class="kpi">
                <div class="kpi-label">Merchant Nonaktif</div>
                <div class="kpi-value" style="color:var(--danger);">{{ $totalMerchants - $activeMerchants }}</div>
            </div>
        </div>

        {{-- Form Daftarkan Merchant Baru --}}
        <div class="card">
            <h3 class="card-title">Daftarkan Merchant Baru</h3>
            <form method="POST" action="{{ route('admin.merchants.store') }}">
                @csrf
                <div class="grid-3" style="margin-bottom:12px;">
                    <div>
                        <label class="muted" style="display:block; margin-bottom:4px;">Nama Usaha / Merchant *</label>
                        <input type="text" name="merchant_name" class="input" value="{{ old('merchant_name') }}" placeholder="Contoh: Warung Bu Siti" required>
                    </div>
                    <div>
                        <label class="muted" style="display:block; margin-bottom:4px;">Nama Pemilik *</label>
                        <input type="text" name="owner_name" class="input" value="{{ old('owner_name') }}" placeholder="Contoh: Siti Aminah" required>
                    </div>
                    <div>
                        <label class="muted" style="display:block; margin-bottom:4px;">No. Telepon (opsional)</label>
                        <input type="text" name="phone" class="input" value="{{ old('phone') }}" placeholder="0812xxxxxxxx">
                    </div>
                </div>
                <div class="grid-3" style="margin-bottom:14px;">
                    <div>
                        <label class="muted" style="display:block; margin-bottom:4px;">Email Login Web *</label>
                        <input type="email" name="email" class="input" value="{{ old('email') }}" placeholder="siti@merchant.com" required>
                    </div>
                    <div>
                        <label class="muted" style="display:block; margin-bottom:4px;">Password Awal (min 6 karakter) *</label>
                        <input type="text" name="password" class="input" value="{{ old('password') }}" placeholder="Minimal 6 karakter" required minlength="6">
                    </div>
                    <div>
                        <label class="muted" style="display:block; margin-bottom:4px;">Alamat (opsional)</label>
                        <input type="text" name="address" class="input" value="{{ old('address') }}" placeholder="Jl. Contoh No. 1">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">+ Daftarkan Merchant &amp; Buat API Key</button>
            </form>
        </div>

        {{-- Daftar Merchant --}}
        <div class="card">
            <div class="card-title">
                <span>Daftar Merchant</span>
                <form method="GET" action="{{ route('admin.merchants.index') }}" style="display:flex; gap:8px;">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / email / telepon..." class="input" style="width:220px; padding:7px 10px; font-size:13px;">
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                    @if($search !== '')
                        <a href="{{ route('admin.merchants.index') }}" class="btn btn-outline btn-sm">Reset</a>
                    @endif
                </form>
            </div>

            @if($merchants->isEmpty())
                <div class="muted">Belum ada merchant terdaftar. Gunakan form di atas untuk mendaftarkan merchant pertama.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Merchant</th>
                                <th>Akun Login Web</th>
                                <th>Status</th>
                                <th>API Key (untuk KulaPOS)</th>
                                <th class="text-right">Laporan</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($merchants as $m)
                                <tr>
                                    <td>
                                        <div style="font-weight:700;">{{ $m->name }}</div>
                                        <div class="muted">{{ $m->phone ?: '-' }}</div>
                                    </td>
                                    <td>
                                        <div style="font-weight:600;">{{ $m->user?->name ?? '-' }}</div>
                                        <div class="muted">{{ $m->user?->email ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <span class="pill {{ $m->is_active ? 'pill-success' : 'pill-warning' }}">
                                            {{ $m->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:6px;">
                                            <code style="font-size:11px; background:#F8FAFC; padding:3px 6px; border-radius:6px; border:1px solid var(--border);">{{ substr($m->api_key, 0, 14) }}…</code>
                                            <button type="button" class="btn btn-outline btn-sm" onclick="navigator.clipboard?.writeText('{{ $m->api_key }}').then(() => alert('API Key {{ $m->name }} disalin!'))">Salin</button>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.dashboard', ['merchant_id' => $m->id]) }}" class="pill pill-primary">{{ $m->reports_count }} data</a>
                                    </td>
                                    <td class="text-right" style="white-space:nowrap;">
                                        <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('edit-row-{{ $m->id }}').style.display = document.getElementById('edit-row-{{ $m->id }}').style.display === 'none' ? 'table-row' : 'none'">Edit</button>
                                        <form method="POST" action="{{ route('admin.merchants.toggle', $m) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-outline btn-sm">{{ $m->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.merchants.regenerate-key', $m) }}" style="display:inline;" onsubmit="return confirm('Buat ulang API Key? Aplikasi KulaPOS merchant ini harus diperbarui dengan key yang baru.')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline btn-sm">Reset Key</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.merchants.destroy', $m) }}" style="display:inline;" onsubmit="return confirm('Hapus merchant {{ $m->name }} beserta akun dan seluruh laporannya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                <tr id="edit-row-{{ $m->id }}" style="display:none; background:#F8FAFC;">
                                    <td colspan="6">
                                        <form method="POST" action="{{ route('admin.merchants.update', $m) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid-3" style="margin-bottom:10px;">
                                                <div>
                                                    <label class="muted">Nama Usaha *</label>
                                                    <input type="text" name="merchant_name" class="input" value="{{ $m->name }}" required>
                                                </div>
                                                <div>
                                                    <label class="muted">Nama Pemilik *</label>
                                                    <input type="text" name="owner_name" class="input" value="{{ $m->user?->name }}" required>
                                                </div>
                                                <div>
                                                    <label class="muted">Email Login *</label>
                                                    <input type="email" name="email" class="input" value="{{ $m->user?->email }}" required>
                                                </div>
                                            </div>
                                            <div class="grid-3" style="margin-bottom:10px;">
                                                <div>
                                                    <label class="muted">Telepon</label>
                                                    <input type="text" name="phone" class="input" value="{{ $m->phone }}">
                                                </div>
                                                <div>
                                                    <label class="muted">Alamat</label>
                                                    <input type="text" name="address" class="input" value="{{ $m->address }}">
                                                </div>
                                                <div>
                                                    <label class="muted">Reset Password (kosongkan jika tidak ubah)</label>
                                                    <input type="text" name="password" class="input" placeholder="Password baru (min 6)">
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                            <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('edit-row-{{ $m->id }}').style.display='none'">Batal</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </main>
@endsection
