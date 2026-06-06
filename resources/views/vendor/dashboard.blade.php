@extends('layouts.vendor')

@section('content')
<section class="stack">
    <div class="panel panel-pad">
        <span class="status neutral">Dashboard Tenant</span>
        <h1 class="title-xl" style="margin-top: 16px;">{{ $vendor->name }}</h1>
        <p class="lead">Kelola menu kantin, pantau transaksi masuk, dan cek status pembayaran customer dalam satu tampilan ringkas.</p>
    </div>

    <div class="grid-3">
        <div class="panel panel-pad stat">
            Menu Tersedia
            <strong>{{ $menuCount }}</strong>
        </div>
        <div class="panel panel-pad stat">
            Menunggu Bayar
            <strong>{{ $pendingOrderCount }}</strong>
        </div>
        <div class="panel panel-pad stat">
            Sudah Lunas
            <strong>{{ $paidOrderCount }}</strong>
        </div>
    </div>

    <div class="grid-2">
        <div class="panel panel-pad">
            <div style="display:flex; align-items:center; justify-content:space-between; gap: 12px; flex-wrap: wrap;">
                <h2 class="title-lg">Menu Master</h2>
                <a href="{{ route('vendor.menus.index') }}" class="btn btn-ghost">Kelola Menu</a>
            </div>
            <div class="divider"></div>
            <p class="lead" style="margin:0;">Tambahkan menu harian dan atur status aktif agar item langsung muncul di halaman pemesanan customer.</p>
        </div>

        <div class="panel panel-pad">
            <div style="display:flex; align-items:center; justify-content:space-between; gap: 12px; flex-wrap: wrap;">
                <h2 class="title-lg">Transaksi</h2>
                <div style="display:flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('vendor.orders.scanner') }}" class="btn" style="background:#4CAF50; color:white; border:none;">Scanner QR</a>
                    <a href="{{ route('vendor.orders.index') }}" class="btn">Daftar Lunas</a>
                    <a href="{{ route('vendor.orders.history') }}" class="btn btn-ghost">Riwayat Transaksi</a>
                </div>
            </div>
            <div class="divider"></div>
            <p class="lead" style="margin:0;">Lihat transaksi berdasarkan status untuk memudahkan rekap pesanan di kantin.</p>
        </div>
    </div>

    <div class="panel panel-pad">
        <h2 class="title-lg">5 transaksi terbaru</h2>
        <div class="divider"></div>
        <div class="stack">
            @forelse ($latestOrders as $order)
                <div class="summary-card" style="display:flex; justify-content:space-between; gap: 16px; align-items:center;">
                    <div>
                        <h4>{{ $order->order_number }}</h4>
                        <p>{{ $order->customer_name }} - {{ strtoupper($order->payment_status) }}</p>
                    </div>
                    <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                </div>
            @empty
                <div class="summary-card">
                    <h4>Belum ada pesanan</h4>
                    <p>Customer akan muncul di sini setelah membuat order dari halaman utama.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
