@extends('layouts.kulapos')

@section('title', 'Login Admin - KulaPOS')

@section('body')
    <div style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;">
        <div class="card" style="width:100%; max-width:420px; padding:28px;">
            <div style="text-align:center; margin-bottom:22px;">
                <div class="brand-badge" style="width:52px; height:52px; font-size:24px; border-radius:16px; margin:0 auto 12px;">K</div>
                <h1 style="margin:0; font-size:22px; font-weight:800;">KulaPOS Admin</h1>
                <p class="muted" style="margin:4px 0 0;">Pantau laporan penjualan &amp; belanja dari perangkat mana saja</p>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div style="margin-bottom:14px;">
                    <label for="email" style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:var(--muted);">Email Admin</label>
                    <input id="email" type="email" name="email" class="input" value="{{ old('email') }}" placeholder="admin@kulapos.com" required autofocus>
                </div>

                <div style="margin-bottom:14px;">
                    <label for="password" style="display:block; font-size:12px; font-weight:600; margin-bottom:6px; color:var(--muted);">Password</label>
                    <input id="password" type="password" name="password" class="input" placeholder="Masukkan password" required>
                </div>

                <div style="margin-bottom:18px; display:flex; align-items:center; gap:8px;">
                    <input id="remember" type="checkbox" name="remember" value="1">
                    <label for="remember" class="muted" style="cursor:pointer;">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:12px;">Masuk Dashboard</button>
            </form>
        </div>
    </div>
@endsection
