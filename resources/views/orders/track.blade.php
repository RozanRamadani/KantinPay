@extends('layouts.customer')

@section('content')
<section class="stack">
    {{-- Header --}}
    <div class="panel panel-pad">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
            <div>
                <span class="status {{ $order->payment_status === 'paid' ? 'paid' : 'pending' }}">{{ strtoupper($order->payment_status) }}</span>
                <h1 class="title-xl" style="margin-top: 16px;">{{ $order->order_number }}</h1>
                <p class="lead">Pantau status pesanan Anda secara realtime. Status akan otomatis berubah tanpa perlu refresh halaman.</p>
            </div>
            <div>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-ghost">← Detail Pesanan</a>
            </div>
        </div>
    </div>

    {{-- Realtime Status Tracker --}}
    <div class="panel panel-pad" id="tracking-panel">
        <h2 class="title-lg" style="margin-bottom: 20px;">Status Pesanan</h2>

        {{-- Order Status Badge --}}
        <div id="status-badge-container" style="margin-bottom: 24px;">
            <span id="order-status-badge" class="order-status-badge {{ $order->getStatusBadgeClass() }}">
                {{ $order->getStatusLabel() }}
            </span>
        </div>

        {{-- Progress Bar --}}
        <div class="tracking-progress">
            <div class="tracking-progress-bar" id="progress-bar" style="width: {{ $order->getStatusProgress() }}%;"></div>
        </div>

        {{-- Status Steps --}}
        <div class="tracking-steps">
            <div class="tracking-step {{ in_array($order->order_status, ['PENDING','DIPROSES','SIAP_DIAMBIL','SELESAI']) ? 'active' : '' }}" data-step="PENDING">
                <div class="tracking-step-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>
                </div>
                <div class="tracking-step-label">Menunggu</div>
                <div class="tracking-step-desc">Pesanan masuk</div>
            </div>
            <div class="tracking-step {{ in_array($order->order_status, ['DIPROSES','SIAP_DIAMBIL','SELESAI']) ? 'active' : '' }}" data-step="DIPROSES">
                <div class="tracking-step-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <div class="tracking-step-label">Diproses</div>
                <div class="tracking-step-desc">Sedang dibuat</div>
            </div>
            <div class="tracking-step {{ in_array($order->order_status, ['SIAP_DIAMBIL','SELESAI']) ? 'active' : '' }}" data-step="SIAP_DIAMBIL">
                <div class="tracking-step-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div class="tracking-step-label">Siap Diambil</div>
                <div class="tracking-step-desc">Silakan ambil</div>
            </div>
            <div class="tracking-step {{ $order->order_status === 'SELESAI' ? 'active' : '' }}" data-step="SELESAI">
                <div class="tracking-step-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h7v7H3z"/><path d="M14 3h7v7h-7z"/><path d="M14 14h7v7h-7z"/><path d="M3 14h7v7H3z"/></svg>
                </div>
                <div class="tracking-step-label">Selesai</div>
                <div class="tracking-step-desc">Terima kasih!</div>
            </div>
        </div>

        {{-- SSE Connection Status --}}
        <div id="sse-status" class="sse-indicator">
            <span class="sse-dot"></span>
            <span class="sse-text">Menghubungkan...</span>
        </div>
    </div>

    {{-- Order Details --}}
    <div class="panel panel-pad">
        <h2 class="title-lg" style="margin-bottom: 16px;">Detail Pesanan</h2>
        <div class="grid-2">
            <div class="summary-card">
                <h4>Customer</h4>
                <p>{{ $order->customer_name }}</p>
            </div>
            <div class="summary-card">
                <h4>Vendor</h4>
                <p>{{ $order->vendor->name ?? '-' }}</p>
            </div>
        </div>
        <div class="summary-card" style="margin-top: 14px;">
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
            <div class="divider"></div>
            <div style="display:flex; justify-content:space-between; gap: 16px;">
                <strong>Total</strong>
                <strong style="font-size: 18px; color: var(--accent);">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>
</section>

<style>
    .order-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 999px;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        transition: all 0.4s ease;
    }
    .status-pending { background: #fff3dd; color: #d48806; }
    .status-diproses { background: #e0f0ff; color: #1a6fcf; }
    .status-siap { background: #e6f8ef; color: #1f9d65; animation: pulse-badge 1.5s infinite; }
    .status-selesai { background: #f0f0f0; color: #666; }

    @keyframes pulse-badge {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(31, 157, 101, 0.3); }
        50% { transform: scale(1.03); box-shadow: 0 0 0 8px rgba(31, 157, 101, 0); }
    }

    .tracking-progress {
        width: 100%;
        height: 8px;
        background: #f0e6d9;
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .tracking-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #e76f2f, #f18f46, #2a9d8f);
        border-radius: 999px;
        transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .tracking-steps {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
    }
    .tracking-step {
        text-align: center;
        padding: 16px 8px;
        border-radius: 16px;
        background: #fdf8f2;
        border: 2px solid transparent;
        transition: all 0.4s ease;
        opacity: 0.45;
    }
    .tracking-step.active {
        opacity: 1;
        background: #fff;
        border-color: #f0ddc6;
        box-shadow: 0 4px 15px rgba(231, 111, 47, 0.08);
    }
    .tracking-step.current {
        border-color: var(--accent);
        background: #fff7ee;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(231, 111, 47, 0.15);
    }
    .tracking-step-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        margin: 0 auto 10px;
        border-radius: 50%;
        background: #f5ede4;
        color: #b09278;
        transition: all 0.4s ease;
    }
    .tracking-step.active .tracking-step-icon {
        background: #ffecd6;
        color: var(--accent);
    }
    .tracking-step.current .tracking-step-icon {
        background: var(--accent);
        color: #fff;
    }
    .tracking-step-label {
        font-weight: 800;
        font-size: 13px;
        color: #8a7560;
        margin-bottom: 4px;
    }
    .tracking-step.active .tracking-step-label { color: #3d2b1f; }
    .tracking-step-desc {
        font-size: 11px;
        color: #b09278;
    }

    .sse-indicator {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        padding: 8px 14px;
        border-radius: 999px;
        background: #fdf8f2;
        border: 1px solid #f0ddc6;
        font-size: 12px;
        color: #8a7560;
        width: fit-content;
    }
    .sse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #d48806;
        animation: sse-blink 1.5s infinite;
    }
    .sse-indicator.connected .sse-dot {
        background: #1f9d65;
        animation: none;
    }
    .sse-indicator.error .sse-dot {
        background: #c94b4b;
        animation: none;
    }

    @keyframes sse-blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    @media (max-width: 600px) {
        .tracking-steps { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endsection

@push('scripts')
<script>
(function() {
    const orderId = @json($order->id);
    const orderNumber = @json($order->order_number);
    const customerName = @json($order->customer_name);
    let currentStatus = @json($order->order_status);
    let sseSource = null;
    let reconnectAttempts = 0;
    const MAX_RECONNECT_DELAY = 30000;

    const statusMap = {
        'PENDING': { label: 'Menunggu', badge: 'status-pending', progress: 25 },
        'DIPROSES': { label: 'Diproses', badge: 'status-diproses', progress: 50 },
        'SIAP_DIAMBIL': { label: 'Siap Diambil', badge: 'status-siap', progress: 75 },
        'SELESAI': { label: 'Selesai', badge: 'status-selesai', progress: 100 },
    };

    const statusOrder = ['PENDING', 'DIPROSES', 'SIAP_DIAMBIL', 'SELESAI'];

    /**
     * Update only the changed UI elements (surgical update, no DOM rebuild).
     */
    function updateUI(newStatus) {
        if (newStatus === currentStatus) return;

        const oldStatus = currentStatus;
        currentStatus = newStatus;
        const info = statusMap[newStatus] || statusMap['PENDING'];

        // Update badge (only className and text)
        const badge = document.getElementById('order-status-badge');
        badge.className = 'order-status-badge ' + info.badge;
        badge.textContent = info.label;

        // Update progress bar (only width)
        document.getElementById('progress-bar').style.width = info.progress + '%';

        // Update steps (only classList changes)
        const steps = document.querySelectorAll('.tracking-step');
        const currentIdx = statusOrder.indexOf(newStatus);
        steps.forEach((step, idx) => {
            step.classList.remove('active', 'current');
            if (idx <= currentIdx) {
                step.classList.add('active');
            }
            if (idx === currentIdx) {
                step.classList.add('current');
            }
        });

        // Notification for SIAP_DIAMBIL
        if (newStatus === 'SIAP_DIAMBIL' && oldStatus !== 'SIAP_DIAMBIL') {
            playNotification();
        }
    }

    function playNotification() {
        // Play audio
        try {
            const audio = new Audio('/audio/notification.mp3');
            audio.volume = 0.7;
            audio.play().catch(e => console.warn('Audio play failed:', e));
        } catch(e) {
            console.warn('Audio error:', e);
        }

        // TTS - Web Speech API
        setTimeout(() => {
            if ('speechSynthesis' in window) {
                const msg = new SpeechSynthesisUtterance(
                    'Pesanan ' + orderNumber + ' atas nama ' + customerName + ' sudah siap diambil'
                );
                msg.lang = 'id-ID';
                msg.rate = 0.9;
                msg.pitch = 1;
                speechSynthesis.speak(msg);
            }
        }, 1500);

        // Visual alert
        const panel = document.getElementById('tracking-panel');
        panel.style.animation = 'none';
        panel.offsetHeight; // trigger reflow
        panel.style.animation = 'flash-green 0.6s ease 3';
    }

    /**
     * Connect to single-order SSE endpoint.
     * Only receives status for THIS specific order (~100 bytes per event).
     */
    function connectSSE() {
        const sseStatus = document.getElementById('sse-status');
        const sseDot = sseStatus.querySelector('.sse-dot');
        const sseText = sseStatus.querySelector('.sse-text');

        if (!window.EventSource) {
            sseStatus.classList.add('error');
            sseText.textContent = 'Browser tidak mendukung realtime';
            return;
        }

        // If order is already SELESAI, don't connect
        if (currentStatus === 'SELESAI') {
            sseStatus.classList.add('connected');
            sseText.textContent = 'Pesanan selesai';
            return;
        }

        // Close existing connection before creating new one
        if (sseSource) {
            sseSource.close();
            sseSource = null;
        }

        // Connect to single-order SSE endpoint (very lightweight)
        sseSource = new EventSource('/sse/orders/' + orderId);

        // Listen for order status updates
        sseSource.addEventListener('order-status', function(event) {
            try {
                const data = JSON.parse(event.data);
                if (data.order_status) {
                    updateUI(data.order_status);
                }
            } catch(e) {
                console.error('SSE parse error:', e);
            }
        });

        // Listen for order completion (server tells us to close)
        sseSource.addEventListener('order-completed', function(event) {
            sseStatus.classList.remove('error');
            sseStatus.classList.add('connected');
            sseText.textContent = 'Pesanan selesai';

            // Close SSE — no more updates needed
            if (sseSource) {
                sseSource.close();
                sseSource = null;
            }
        });

        sseSource.onopen = function() {
            sseStatus.classList.remove('error');
            sseStatus.classList.add('connected');
            sseText.textContent = 'Terhubung - Update realtime aktif';
            reconnectAttempts = 0;
        };

        sseSource.onerror = function() {
            sseStatus.classList.remove('connected');
            sseStatus.classList.add('error');

            // Close the broken connection
            if (sseSource) {
                sseSource.close();
                sseSource = null;
            }

            // Exponential backoff reconnect
            reconnectAttempts++;
            const delay = Math.min(1000 * Math.pow(2, reconnectAttempts), MAX_RECONNECT_DELAY);
            sseText.textContent = `Terputus — reconnect dalam ${Math.round(delay/1000)}s...`;

            setTimeout(() => connectSSE(), delay);
        };
    }

    // Initialize SSE
    connectSSE();

    // Highlight current step on load
    const currentIdx = statusOrder.indexOf(currentStatus);
    document.querySelectorAll('.tracking-step').forEach((step, idx) => {
        if (idx === currentIdx) {
            step.classList.add('current');
        }
    });

    // Cleanup on page leave
    window.addEventListener('beforeunload', function() {
        if (sseSource) {
            sseSource.close();
            sseSource = null;
        }
    });
})();
</script>
<style>
    @keyframes flash-green {
        0%, 100% { box-shadow: var(--shadow); }
        50% { box-shadow: 0 0 0 6px rgba(31, 157, 101, 0.2), 0 18px 45px rgba(31, 157, 101, 0.15); }
    }
</style>
@endpush
