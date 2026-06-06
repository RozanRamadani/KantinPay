@extends('layouts.customer')

@section('content')
<section class="hero-grid">
    <div class="panel panel-pad stack">
        <div>
            <span class="status {{ $order->payment_status === 'paid' ? 'paid' : ($order->payment_status === 'failed' ? 'failed' : 'pending') }}">{{ strtoupper($order->payment_status) }}</span>
            <h1 class="title-xl" style="margin-top: 16px;">{{ $order->order_number }}</h1>
            <p class="lead">Pesanan ini dibuat untuk tenant {{ $order->vendor->name }}. Setelah pembayaran berhasil, status transaksi akan berubah menjadi lunas.</p>
        </div>

        <div class="grid-2">
            <div class="summary-card">
                <h4>Customer</h4>
                <p>{{ $order->customer_name }}</p>
                <p>{{ $order->customer_email ?? '-' }}</p>
            </div>
            <div class="summary-card">
                <h4>Payment</h4>
                <p>Metode: {{ $order->payment_method ? strtoupper($order->payment_method) : 'Belum dipilih' }}</p>
                <p>Referensi: {{ $order->payment_reference ?? '-' }}</p>
            </div>
        </div>

        <div class="summary-card">
            <h4>Rincian Item</h4>
            <div class="divider"></div>
            @foreach ($order->items as $item)
                <div style="display:flex; justify-content:space-between; gap: 16px; margin-bottom: 10px;">
                    <div>
                        <strong>{{ $item->product_name }}</strong>
                        <div class="muted">Qty {{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                    </div>
                    <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                </div>
            @endforeach
        </div>
    </div>

    <div class="cards">
        <div class="panel panel-pad">
            <span class="status neutral">Total</span>
            <h2 class="title-lg" style="margin-top: 12px;">Rp {{ number_format($order->total, 0, ',', '.') }}</h2>
            <p class="muted">Transaksi akan tetap pending sampai ada konfirmasi pembayaran dari Midtrans atau mode simulasi.</p>

            <div class="divider"></div>

            @if ($order->payment_status !== 'paid')
                <a href="{{ route('orders.payment', $order) }}" class="btn btn-secondary">Pilih Metode Bayar</a>
            @else
                @php
                    $qrContent = $order->id;
                @endphp

                {{-- Order Status Tracking --}}
                @if ($order->order_status && $order->order_status !== 'SELESAI')
                    <div style="margin-bottom: 16px;">
                        <span class="status {{ $order->order_status === 'SIAP_DIAMBIL' ? 'paid' : ($order->order_status === 'DIPROSES' ? 'neutral' : 'pending') }}" style="font-size: 14px;">
                            🍽️ {{ $order->getStatusLabel() }}
                        </span>
                        <div style="margin-top: 12px;">
                            <a href="{{ route('orders.track', $order) }}" class="btn btn-secondary">📡 Track Pesanan Realtime</a>
                        </div>
                    </div>
                    <div class="divider"></div>
                @elseif ($order->order_status === 'SELESAI')
                    <div style="margin-bottom: 16px;">
                        <span class="status" style="background: #f0f0f0; color: #666; font-size: 14px;">✅ Pesanan Selesai</span>
                    </div>
                    <div class="divider"></div>
                @endif

                <div class="status paid">Sudah lunas pada {{ optional($order->paid_at)->format('d M Y H:i') }}</div>
                <div style="margin-top: 16px; text-align: center;">
                    <p class="muted">Tunjukkan QR Code ini pada kasir saat pengambilan pesanan:</p>
                    <div style="margin: 12px auto; background: #fff; padding: 12px; display: inline-block; border-radius: 8px;">
                        {!! QrCode::encoding('UTF-8')->errorCorrection('H')->size(200)->generate($qrContent) !!}
                    </div>
                </div>
            @endif
        </div>

        <div class="panel panel-pad">
            <span class="status neutral">Aksi Lanjutan</span>
            <div class="divider"></div>
            <p class="lead" style="margin:0;">Buat pesanan baru, cek riwayat transaksi customer, atau masuk ke panel vendor untuk memantau order masuk.</p>
            <div style="margin-top: 18px; display:flex; gap: 12px; flex-wrap: wrap;">
                <a href="{{ route('home') }}" class="btn btn-ghost">Buat Pesanan Baru</a>
                <a href="{{ route('orders.history') }}" class="btn btn-ghost">Riwayat Saya</a>
                <a href="{{ route('vendor.dashboard') }}" class="btn">Dashboard Vendor</a>
            </div>
        </div>
    </div>
</section>
@endsection
