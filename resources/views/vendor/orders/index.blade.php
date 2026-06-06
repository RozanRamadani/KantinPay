@extends('layouts.vendor')

@section('content')
<section class="stack">
    <div class="panel panel-pad">
        <span class="status neutral">Daftar Pesanan Lunas</span>
        <h1 class="title-xl" style="margin-top: 16px;">{{ $vendor->name }}</h1>
        <p class="lead">Halaman ini khusus untuk transaksi yang sudah dibayar agar mudah diproses oleh vendor kantin.</p>
        <div style="margin-top: 14px;">
            <a href="{{ route('vendor.orders.history') }}" class="btn btn-ghost">Lihat Semua Riwayat Transaksi</a>
        </div>
    </div>

    <div class="panel panel-pad">
        <div class="stack">
            @forelse ($orders as $order)
                <div class="summary-card">
                    <div style="display:flex; justify-content:space-between; gap: 16px; align-items:center; flex-wrap: wrap;">
                        <div>
                            <h4>{{ $order->order_number }}</h4>
                            <p>{{ $order->customer_name }} - {{ strtoupper($order->payment_status) }} - {{ strtoupper($order->payment_method ?? '-') }}</p>
                        </div>
                        <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                    </div>
                    <div class="muted" style="margin-top: 8px;">Items: {{ $order->items->count() }} | Referensi: {{ $order->payment_reference ?? '-' }}</div>
                </div>
            @empty
                <div class="summary-card">
                    <h4>Belum ada order</h4>
                    <p>Pesanan lunas akan tampil di halaman ini setelah customer menyelesaikan pembayaran.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
