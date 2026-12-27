@extends('layouts.kulapos')

@section('title', 'Laporan Online - ' . ($report->store_name ?: 'KulaPOS'))

@section('body')
    <header class="topbar no-print">
        <div class="topbar-inner">
            <div class="brand">
                <span class="brand-badge">K</span>
                <span>KulaPOS <span class="muted" style="font-weight:500;">Laporan Online</span></span>
            </div>
            <div>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Login Admin</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container">
        @include('reports._report_body', ['report' => $report])
        <p class="muted" style="text-align:center; margin-top:24px;">
            Dihasilkan oleh KulaPOS • Smart Point of Sale untuk UMKM
        </p>
    </main>
@endsection
