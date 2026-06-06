@extends('layouts.customer')

@section('content')
<section class="hero-grid">
    <div class="panel panel-pad stack">
        <div>
            <span class="status pending">Pembayaran Pesanan</span>
            <h1 class="title-xl" style="margin-top: 16px;">Pilih metode bayar untuk {{ $order->order_number }}</h1>
            <p class="lead">Gunakan metode pembayaran yang tersedia. Jika Midtrans aktif, checkout Snap akan terbuka otomatis. Jika belum, sistem tetap berjalan dengan mode simulasi.</p>
        </div>

        <div class="summary-card">
            <h4>Ringkasan</h4>
            <p>Vendor: {{ $order->vendor->name }}</p>
            <p>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</p>
            <p>Status: {{ strtoupper($order->payment_status) }}</p>
        </div>

        <form method="POST" action="{{ route('orders.pay', $order) }}" class="grid-2">
            @csrf
            <button type="submit" name="method" value="va" class="btn btn-secondary">Bayar dengan Virtual Account</button>
            <button type="submit" name="method" value="qris" class="btn">Bayar dengan QRIS</button>
        </form>

        @if ($snapToken)
            <div class="summary-card">
                <h4>Midtrans Snap</h4>
                <p>Checkout akan dibuka otomatis. Jika pop-up diblokir, gunakan tombol di bawah.</p>
                <div class="divider"></div>
                <button type="button" class="btn btn-secondary" id="open-snap">Buka Checkout Midtrans</button>
            </div>
        @elseif ($midtransEnabled)
            <div class="summary-card">
                <h4>Midtrans aktif</h4>
                <p>Pilih metode pembayaran di atas untuk membuat Snap token.</p>
            </div>
        @else
            <div class="summary-card">
                <h4>Mode fallback</h4>
                <p>Belum ada kredensial Midtrans di environment, jadi alur masih simulasi internal.</p>
            </div>
        @endif
    </div>

    <div class="cards">
        <div class="panel panel-pad">
            <span class="status neutral">VA</span>
            <div class="divider"></div>
            <p class="lead" style="margin:0;">Virtual Account cocok untuk alur transfer bank otomatis pada transaksi pemesanan kantin.</p>
        </div>

        <div class="panel panel-pad">
            <span class="status neutral">QRIS</span>
            <div class="divider"></div>
            <p class="lead" style="margin:0;">QRIS cocok untuk skenario pembayaran cepat saat jam istirahat atau jam sibuk kantin.</p>
        </div>
    </div>
</section>

@if ($snapToken)
    <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const token = @json($snapToken);
            const redirectUrl = @json(route('orders.show', $order));
            const openSnap = () => {
                if (window.snap) {
                    window.snap.pay(token, {
                        onSuccess: () => window.location.href = redirectUrl,
                        onPending: () => window.location.href = redirectUrl,
                        onError: () => window.location.href = redirectUrl,
                        onClose: () => window.location.href = redirectUrl,
                    });
                }
            };

            document.getElementById('open-snap')?.addEventListener('click', openSnap);
            openSnap();
        });
    </script>
@endif
@endsection
