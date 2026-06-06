@extends('layouts.vendor')

@section('content')
<section class="stack">
    {{-- Header --}}
    <div class="panel panel-pad">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
            <div>
                <span class="status neutral">🍳 Dapur</span>
                <h1 class="title-xl" style="margin-top: 16px;">Dashboard Dapur</h1>
                <p class="lead">Kelola pesanan masuk secara realtime. Status pesanan akan otomatis ter-update di semua client tanpa refresh.</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('display.index') }}" class="btn btn-secondary" target="_blank">📺 Buka Display</a>
                <div id="sse-status" class="sse-indicator">
                    <span class="sse-dot"></span>
                    <span class="sse-text">Menghubungkan...</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid-3" id="stats-panel" style="display:none;">
        <div class="panel panel-pad stat" id="stat-pending">
            <span class="status pending">PENDING</span>
            <strong id="count-pending">0</strong>
        </div>
        <div class="panel panel-pad stat" id="stat-diproses">
            <span class="status" style="background:#e0f0ff; color:#1a6fcf;">DIPROSES</span>
            <strong id="count-diproses">0</strong>
        </div>
        <div class="panel panel-pad stat" id="stat-siap">
            <span class="status paid">SIAP DIAMBIL</span>
            <strong id="count-siap">0</strong>
        </div>
    </div>

    {{-- Orders Grid --}}
    <div id="orders-container" class="kitchen-orders-grid">
        {{-- Initial server-rendered orders --}}
        @forelse ($orders as $order)
            <div class="panel panel-pad kitchen-card" data-order-id="{{ $order->id }}" data-status="{{ $order->order_status }}">
                <div class="kitchen-card-header">
                    <div>
                        <span class="order-status-pill {{ $order->getStatusBadgeClass() }}">{{ $order->getStatusLabel() }}</span>
                        <h3 class="kitchen-order-number">{{ $order->order_number }}</h3>
                        <p class="kitchen-customer">{{ $order->customer_name }}</p>
                    </div>
                    <div class="kitchen-time muted">
                        {{ $order->created_at->diffForHumans() }}
                    </div>
                </div>

                <div class="divider"></div>

                {{-- Items --}}
                <div class="kitchen-items">
                    @foreach ($order->items as $item)
                        <div class="kitchen-item">
                            <span class="kitchen-item-qty">{{ $item->qty }}x</span>
                            <span class="kitchen-item-name">{{ $item->product_name }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Actions --}}
                @if ($order->getNextStatus())
                    <div class="kitchen-actions" style="margin-top: 16px;">
                        <button
                            class="btn kitchen-status-btn"
                            data-order-id="{{ $order->id }}"
                            data-next-status="{{ $order->getNextStatus() }}"
                            onclick="updateOrderStatus({{ $order->id }}, '{{ $order->getNextStatus() }}')"
                        >
                            @if ($order->order_status === 'PENDING')
                                🔥 Mulai Proses
                            @elseif ($order->order_status === 'DIPROSES')
                                ✅ Siap Diambil
                            @elseif ($order->order_status === 'SIAP_DIAMBIL')
                                📦 Selesai
                            @endif
                        </button>
                    </div>
                @else
                    <div class="kitchen-actions" style="margin-top: 16px;">
                        <span class="status" style="background:#f0f0f0; color:#888;">✓ Pesanan Selesai</span>
                    </div>
                @endif
            </div>
        @empty
            <div class="panel panel-pad" id="empty-state">
                <div class="summary-card">
                    <h4>Belum ada pesanan</h4>
                    <p>Pesanan yang sudah dibayar akan muncul di sini secara realtime.</p>
                </div>
            </div>
        @endforelse
    </div>
</section>

<style>
    .kitchen-orders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 16px;
    }

    .kitchen-card {
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .kitchen-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        border-radius: 22px 0 0 22px;
        transition: background 0.3s ease;
    }
    .kitchen-card[data-status="PENDING"]::before { background: #d48806; }
    .kitchen-card[data-status="DIPROSES"]::before { background: #1a6fcf; }
    .kitchen-card[data-status="SIAP_DIAMBIL"]::before { background: #1f9d65; }
    .kitchen-card[data-status="SELESAI"]::before { background: #999; }

    .kitchen-card.flash-update {
        animation: card-flash 0.6s ease;
    }

    @keyframes card-flash {
        0%, 100% { box-shadow: var(--shadow); }
        50% { box-shadow: 0 0 0 4px rgba(231, 111, 47, 0.3), 0 18px 45px rgba(231, 111, 47, 0.15); }
    }

    .kitchen-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
    }

    .kitchen-order-number {
        margin: 8px 0 4px;
        font-family: 'Fredoka', system-ui, sans-serif;
        font-size: 20px;
        color: #3d2b1f;
    }

    .kitchen-customer {
        margin: 0;
        color: var(--muted);
        font-weight: 600;
    }

    .kitchen-time {
        font-size: 12px;
        white-space: nowrap;
    }

    .kitchen-items {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .kitchen-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 10px;
        background: var(--surface-soft);
        border-radius: 10px;
    }
    .kitchen-item-qty {
        font-weight: 800;
        color: var(--accent);
        min-width: 30px;
    }
    .kitchen-item-name {
        font-weight: 600;
        color: #433024;
    }

    .kitchen-status-btn {
        width: 100%;
        font-size: 15px;
        padding: 13px 16px;
    }
    .kitchen-status-btn:active {
        transform: scale(0.97);
    }

    .order-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }
    .status-pending { background: #fff3dd; color: #d48806; }
    .status-diproses { background: #e0f0ff; color: #1a6fcf; }
    .status-siap { background: #e6f8ef; color: #1f9d65; }
    .status-selesai { background: #f0f0f0; color: #666; }

    .sse-indicator {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        background: #fdf8f2;
        border: 1px solid #f0ddc6;
        font-size: 12px;
        color: #8a7560;
    }
    .sse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #d48806;
        animation: sse-blink 1.5s infinite;
    }
    .sse-indicator.connected .sse-dot { background: #1f9d65; animation: none; }
    .sse-indicator.error .sse-dot { background: #c94b4b; animation: none; }

    @keyframes sse-blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    @media (max-width: 700px) {
        .kitchen-orders-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@push('scripts')
<script>
(function() {
    let sseSource = null;
    let allOrders = [];
    let reconnectAttempts = 0;
    const MAX_RECONNECT_DELAY = 30000;

    const statusLabels = {
        'PENDING': 'Menunggu',
        'DIPROSES': 'Diproses',
        'SIAP_DIAMBIL': 'Siap Diambil',
        'SELESAI': 'Selesai'
    };

    const statusButtons = {
        'PENDING': '🔥 Mulai Proses',
        'DIPROSES': '✅ Siap Diambil',
        'SIAP_DIAMBIL': '📦 Selesai',
    };

    const nextStatus = {
        'PENDING': 'DIPROSES',
        'DIPROSES': 'SIAP_DIAMBIL',
        'SIAP_DIAMBIL': 'SELESAI',
    };

    const badgeClasses = {
        'PENDING': 'status-pending',
        'DIPROSES': 'status-diproses',
        'SIAP_DIAMBIL': 'status-siap',
        'SELESAI': 'status-selesai',
    };

    // Sort order: DIPROSES first, then PENDING, then SIAP_DIAMBIL
    const sortOrder = { 'DIPROSES': 0, 'PENDING': 1, 'SIAP_DIAMBIL': 2, 'SELESAI': 3 };

    /**
     * Update order status via POST (button click).
     */
    window.updateOrderStatus = function(orderId, newStatus) {
        const btn = document.querySelector(`button[data-order-id="${orderId}"]`);
        if (btn) {
            btn.disabled = true;
            btn.textContent = '⏳ Memproses...';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
            || '{{ csrf_token() }}';

        fetch(`/dapur/orders/${orderId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ status: newStatus }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const card = document.querySelector(`.kitchen-card[data-order-id="${orderId}"]`);
                if (card) {
                    card.classList.add('flash-update');
                    setTimeout(() => card.classList.remove('flash-update'), 700);
                }
            }
        })
        .catch(err => {
            console.error('Update failed:', err);
            if (btn) {
                btn.disabled = false;
                btn.textContent = 'Coba Lagi';
            }
        });
    };

    /**
     * Update stats counters (surgical, no DOM rebuild).
     */
    function updateStats(orders) {
        const statsPanel = document.getElementById('stats-panel');
        statsPanel.style.display = '';
        document.getElementById('count-pending').textContent = orders.filter(o => o.order_status === 'PENDING').length;
        document.getElementById('count-diproses').textContent = orders.filter(o => o.order_status === 'DIPROSES').length;
        document.getElementById('count-siap').textContent = orders.filter(o => o.order_status === 'SIAP_DIAMBIL').length;
    }

    /**
     * Build HTML for a single order card.
     */
    function buildCardHTML(order) {
        const badge = badgeClasses[order.order_status] || 'status-pending';
        const label = statusLabels[order.order_status] || 'Menunggu';
        const next = nextStatus[order.order_status];
        const btnLabel = statusButtons[order.order_status];

        let itemsHtml = '';
        if (order.items && order.items.length) {
            itemsHtml = order.items.map(item => `
                <div class="kitchen-item">
                    <span class="kitchen-item-qty">${item.qty}x</span>
                    <span class="kitchen-item-name">${item.product_name}</span>
                </div>
            `).join('');
        }

        let actionsHtml = '';
        if (next) {
            actionsHtml = `
                <div class="kitchen-actions" style="margin-top: 16px;">
                    <button class="btn kitchen-status-btn"
                        data-order-id="${order.id}"
                        data-next-status="${next}"
                        onclick="updateOrderStatus(${order.id}, '${next}')">
                        ${btnLabel}
                    </button>
                </div>`;
        } else {
            actionsHtml = `
                <div class="kitchen-actions" style="margin-top: 16px;">
                    <span class="status" style="background:#f0f0f0; color:#888;">✓ Pesanan Selesai</span>
                </div>`;
        }

        return `
            <div class="panel panel-pad kitchen-card" data-order-id="${order.id}" data-status="${order.order_status}">
                <div class="kitchen-card-header">
                    <div>
                        <span class="order-status-pill ${badge}">${label}</span>
                        <h3 class="kitchen-order-number">${order.order_number}</h3>
                        <p class="kitchen-customer">${order.customer_name}</p>
                    </div>
                    <div class="kitchen-time muted">${order.vendor_name || ''}</div>
                </div>
                <div class="divider"></div>
                <div class="kitchen-items">${itemsHtml}</div>
                ${actionsHtml}
            </div>`;
    }

    /**
     * DIFF-BASED RENDER: Only update what changed.
     * - New orders: insert card
     * - Changed status: update badge, button, data-attribute
     * - Removed orders: fade out and remove
     */
    function renderOrdersDiff(newOrders) {
        const container = document.getElementById('orders-container');

        // Sort orders
        newOrders.sort((a, b) => (sortOrder[a.order_status] ?? 9) - (sortOrder[b.order_status] ?? 9));

        // Build lookup of current cards
        const existingCards = {};
        container.querySelectorAll('.kitchen-card[data-order-id]').forEach(card => {
            existingCards[card.dataset.orderId] = card;
        });

        // Build lookup of new orders
        const newOrderMap = {};
        newOrders.forEach(o => { newOrderMap[o.id] = o; });

        // Remove empty state if we have orders
        const emptyState = document.getElementById('empty-state');
        if (emptyState && newOrders.length > 0) {
            emptyState.remove();
        }

        // Handle empty state
        if (newOrders.length === 0) {
            if (!document.getElementById('empty-state')) {
                container.innerHTML = `
                    <div class="panel panel-pad" id="empty-state">
                        <div class="summary-card">
                            <h4>Belum ada pesanan</h4>
                            <p>Pesanan yang sudah dibayar akan muncul di sini secara realtime.</p>
                        </div>
                    </div>`;
            }
            updateStats([]);
            return;
        }

        // 1. Remove cards that no longer exist in new data
        for (const [orderId, card] of Object.entries(existingCards)) {
            if (!newOrderMap[orderId]) {
                card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                card.style.opacity = '0';
                card.style.transform = 'scale(0.95)';
                setTimeout(() => card.remove(), 300);
            }
        }

        // 2. Update existing cards or add new ones
        newOrders.forEach((order, index) => {
            const existingCard = existingCards[order.id];

            if (existingCard) {
                // Card exists — check if status changed
                const currentStatus = existingCard.dataset.status;
                if (currentStatus !== order.order_status) {
                    // Update data-status attribute
                    existingCard.dataset.status = order.order_status;

                    // Update status badge
                    const pill = existingCard.querySelector('.order-status-pill');
                    if (pill) {
                        pill.className = 'order-status-pill ' + (badgeClasses[order.order_status] || 'status-pending');
                        pill.textContent = statusLabels[order.order_status] || 'Menunggu';
                    }

                    // Update action button
                    const actionsDiv = existingCard.querySelector('.kitchen-actions');
                    if (actionsDiv) {
                        const next = nextStatus[order.order_status];
                        if (next) {
                            actionsDiv.innerHTML = `
                                <button class="btn kitchen-status-btn"
                                    data-order-id="${order.id}"
                                    data-next-status="${next}"
                                    onclick="updateOrderStatus(${order.id}, '${next}')">
                                    ${statusButtons[order.order_status]}
                                </button>`;
                        } else {
                            actionsDiv.innerHTML = `
                                <span class="status" style="background:#f0f0f0; color:#888;">✓ Pesanan Selesai</span>`;
                        }
                    }

                    // Flash animation
                    existingCard.classList.add('flash-update');
                    setTimeout(() => existingCard.classList.remove('flash-update'), 700);
                }
            } else {
                // New card — insert it
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = buildCardHTML(order);
                const newCard = tempDiv.firstElementChild;
                newCard.style.animation = 'card-arrive 0.4s ease-out';
                container.appendChild(newCard);
            }
        });

        // 3. Re-order cards to match sorted order
        newOrders.forEach(order => {
            const card = container.querySelector(`.kitchen-card[data-order-id="${order.id}"]`);
            if (card) {
                container.appendChild(card);
            }
        });

        // Update stats
        updateStats(newOrders);
    }

    /**
     * Connect to SSE with proper cleanup and backoff.
     */
    function connectSSE() {
        const sseStatus = document.getElementById('sse-status');
        const sseText = sseStatus.querySelector('.sse-text');

        if (!window.EventSource) {
            sseStatus.classList.add('error');
            sseText.textContent = 'Browser tidak mendukung realtime';
            return;
        }

        // Close existing connection before creating new one
        if (sseSource) {
            sseSource.close();
            sseSource = null;
        }

        sseSource = new EventSource('/sse/orders');

        sseSource.addEventListener('order-update', function(event) {
            try {
                const data = JSON.parse(event.data);
                if (data.orders) {
                    allOrders = data.orders;
                    renderOrdersDiff(data.orders);
                }
            } catch(e) {
                console.error('SSE parse error:', e);
            }
        });

        sseSource.addEventListener('order-changed', function(event) {
            // Delta event — small payload, just notification
            // The full data will follow in order-update event
            try {
                const data = JSON.parse(event.data);
                console.log('Order changed:', data.order_number, '→', data.order_status);
            } catch(e) {}
        });

        sseSource.onopen = function() {
            sseStatus.classList.remove('error');
            sseStatus.classList.add('connected');
            sseText.textContent = 'Realtime aktif';
            reconnectAttempts = 0;
        };

        sseSource.onerror = function() {
            sseStatus.classList.remove('connected');
            sseStatus.classList.add('error');
            sseText.textContent = 'Terputus...';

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

    // Initialize
    connectSSE();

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
    @keyframes card-arrive {
        from { opacity: 0; transform: translateY(20px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
</style>
@endpush
