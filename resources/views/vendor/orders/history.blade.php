@extends('layouts.vendor')

@section('content')
<section class="stack">
    <div class="panel panel-pad">
        <span class="status neutral">Riwayat Transaksi Vendor</span>
        <h1 class="title-xl" style="margin-top: 16px;">{{ $vendor->name }}</h1>
        <p class="lead">Gunakan filter status untuk memantau seluruh transaksi kantin: pending, paid, dan failed.</p>
    </div>

    <div class="panel panel-pad">
        <div style="display:flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('vendor.orders.history') }}" class="btn {{ in_array($status, ['pending', 'paid', 'failed'], true) ? 'btn-ghost' : '' }}">Semua</a>
            <a href="{{ route('vendor.orders.history', ['status' => 'pending']) }}" class="btn {{ $status === 'pending' ? '' : 'btn-ghost' }}">Menunggu</a>
            <a href="{{ route('vendor.orders.history', ['status' => 'paid']) }}" class="btn {{ $status === 'paid' ? '' : 'btn-ghost' }}">Lunas</a>
            <a href="{{ route('vendor.orders.history', ['status' => 'failed']) }}" class="btn {{ $status === 'failed' ? '' : 'btn-ghost' }}">Gagal</a>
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

                    <div class="muted" style="margin-top: 8px;">{{ $order->created_at->format('d M Y H:i') }} | Item: {{ $order->items->count() }} | Ref: {{ $order->payment_reference ?? '-' }}</div>

                    <div style="margin-top: 12px;">
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-ghost">Lihat Detail</a>
                    </div>
                </div>
            @empty
                <div class="summary-card">
                    <h4>Belum ada transaksi</h4>
                    <p>Transaksi vendor akan tampil di halaman ini setelah customer membuat pesanan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
