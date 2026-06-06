@extends('layouts.customer')

@section('content')
<section class="stack">
    <div class="panel panel-pad">
        <span class="status neutral">Riwayat Customer</span>
        <h1 class="title-xl" style="margin-top: 16px;">{{ $customerName }}</h1>
        <p class="lead">Semua transaksi dari sesi browser ini akan tampil di sini. Status pending akan disinkronkan otomatis saat halaman dibuka.</p>
    </div>

    <div class="panel panel-pad">
        <div class="stack">
            @forelse ($orders as $order)
                <div class="summary-card">
                    <div style="display:flex; justify-content:space-between; gap: 16px; align-items:center; flex-wrap: wrap;">
                        <div>
                            <h4>{{ $order->order_number }}</h4>
                            <p>{{ $order->vendor->name }} - {{ strtoupper($order->payment_status) }} - {{ strtoupper($order->payment_method ?? '-') }}</p>
                        </div>
                        <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                    </div>

                    <div class="muted" style="margin-top: 8px;">{{ $order->created_at->format('d M Y H:i') }} | Item: {{ $order->items->count() }} | Ref: {{ $order->payment_reference ?? '-' }}</div>

                    <div style="margin-top: 12px;">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-ghost">Lihat Detail</a>
                    </div>
                </div>
            @empty
                <div class="summary-card">
                    <h4>Belum ada transaksi</h4>
                    <p>Belum ada order pada sesi ini. Buat pesanan dari halaman utama agar riwayat customer mulai terisi.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
