<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Display Kantin - KantinPay</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fredoka:500,600,700|nunito:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        :root {
            --bg: #0f1923;
            --bg-card: #1a2a3a;
            --bg-card-ready: #0d2e1f;
            --accent: #e76f2f;
            --accent-glow: rgba(231, 111, 47, 0.3);
            --green: #22c55e;
            --green-glow: rgba(34, 197, 94, 0.25);
            --blue: #3b82f6;
            --blue-glow: rgba(59, 130, 246, 0.2);
            --text: #f0ebe4;
            --muted: #7a8c9e;
            --border: rgba(255,255,255,0.06);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(231, 111, 47, 0.08), transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(34, 197, 94, 0.06), transparent 40%);
            pointer-events: none;
            z-index: 0;
        }

        .display-shell {
            position: relative;
            z-index: 1;
            padding: 30px 40px;
            min-height: 100vh;
        }

        /* Header */
        .display-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .display-title {
            font-family: 'Fredoka', system-ui, sans-serif;
            font-size: clamp(32px, 5vw, 56px);
            color: #fff;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        .display-subtitle {
            font-size: 16px;
            color: var(--muted);
            font-weight: 600;
        }

        .display-clock {
            font-family: 'Fredoka', system-ui, sans-serif;
            font-size: 22px;
            color: var(--accent);
            margin-top: 8px;
        }

        /* SSE Status */
        .sse-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 999px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            font-size: 12px;
            color: var(--muted);
            margin-top: 12px;
        }
        .sse-badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #d48806;
            animation: blink 1.5s infinite;
        }
        .sse-badge.connected .sse-badge-dot { background: var(--green); animation: none; }
        .sse-badge.error .sse-badge-dot { background: #ef4444; animation: none; }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        /* Sections */
        .display-section {
            margin-bottom: 40px;
        }

        .section-label {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding: 12px 20px;
            border-radius: 16px;
            font-family: 'Fredoka', system-ui, sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .section-label.ready {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(34, 197, 94, 0.05));
            border: 1px solid rgba(34, 197, 94, 0.2);
            color: var(--green);
        }

        .section-label.processing {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(59, 130, 246, 0.05));
            border: 1px solid rgba(59, 130, 246, 0.2);
            color: var(--blue);
        }

        .section-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 800;
        }

        .section-label.ready .section-count {
            background: var(--green);
            color: #fff;
        }

        .section-label.processing .section-count {
            background: var(--blue);
            color: #fff;
        }

        /* Order Grid */
        .order-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
        }

        /* Order Card */
        .display-card {
            padding: 24px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .display-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            border-radius: 20px 20px 0 0;
        }

        .display-card.ready {
            background: var(--bg-card-ready);
            border: 1px solid rgba(34, 197, 94, 0.2);
            box-shadow: 0 8px 30px var(--green-glow);
        }
        .display-card.ready::before { background: var(--green); }

        .display-card.processing {
            background: var(--bg-card);
            border: 1px solid rgba(59, 130, 246, 0.15);
            box-shadow: 0 8px 30px var(--blue-glow);
        }
        .display-card.processing::before { background: var(--blue); }

        .display-card.new-arrival {
            animation: card-arrive 0.6s ease-out;
        }

        @keyframes card-arrive {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .display-card-number {
            font-family: 'Fredoka', system-ui, sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
        }

        .display-card-name {
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .display-card.ready .display-card-name { color: var(--green); }
        .display-card.processing .display-card-name { color: var(--blue); }

        .display-card-vendor {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
        }

        /* Pulse animation for ready cards */
        .display-card.ready {
            animation: pulse-ready 3s ease-in-out infinite;
        }

        @keyframes pulse-ready {
            0%, 100% { box-shadow: 0 8px 30px var(--green-glow); }
            50% { box-shadow: 0 8px 40px rgba(34, 197, 94, 0.35), 0 0 60px rgba(34, 197, 94, 0.1); }
        }

        /* Empty state */
        .empty-display {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
            font-size: 18px;
        }

        .empty-display-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        @media (max-width: 600px) {
            .display-shell { padding: 20px; }
            .order-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
            .display-card { padding: 16px; }
            .display-card-number { font-size: 20px; }
            .display-card-name { font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="display-shell">
        {{-- Header --}}
        <div class="display-header">
            <h1 class="display-title">🍽️ KantinPay</h1>
            <p class="display-subtitle">Sistem Pesanan Realtime</p>
            <div class="display-clock" id="clock"></div>
            <div class="sse-badge" id="sse-status">
                <span class="sse-badge-dot"></span>
                <span id="sse-text">Menghubungkan...</span>
            </div>
        </div>

        {{-- Ready Orders Section --}}
        <div class="display-section" id="ready-section">
            <div class="section-label ready">
                ✅ Pesanan Siap Diambil
                <span class="section-count" id="ready-count">{{ $readyOrders->count() }}</span>
            </div>
            <div class="order-grid" id="ready-grid">
                @forelse ($readyOrders as $order)
                    <div class="display-card ready" data-order-id="{{ $order->id }}">
                        <div class="display-card-number">{{ $order->order_number }}</div>
                        <div class="display-card-name">{{ $order->customer_name }}</div>
                        <div class="display-card-vendor">{{ $order->vendor->name ?? '' }}</div>
                    </div>
                @empty
                    <div class="empty-display" id="empty-ready">
                        <div class="empty-display-icon">📋</div>
                        <p>Belum ada pesanan siap diambil</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Processing Orders Section --}}
        <div class="display-section" id="processing-section">
            <div class="section-label processing">
                🔥 Sedang Diproses
                <span class="section-count" id="processing-count">{{ $processingOrders->count() }}</span>
            </div>
            <div class="order-grid" id="processing-grid">
                @forelse ($processingOrders as $order)
                    <div class="display-card processing" data-order-id="{{ $order->id }}">
                        <div class="display-card-number">{{ $order->order_number }}</div>
                        <div class="display-card-name">{{ $order->customer_name }}</div>
                    </div>
                @empty
                    <div class="empty-display" id="empty-processing">
                        <div class="empty-display-icon">⏳</div>
                        <p>Belum ada pesanan sedang diproses</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
    (function() {
        let sseSource = null;
        let previousReadyIds = new Set();
        let reconnectAttempts = 0;
        const MAX_RECONNECT_DELAY = 30000;

        // Initialize previous ready order IDs
        @foreach ($readyOrders as $order)
            previousReadyIds.add({{ $order->id }});
        @endforeach

        // Clock
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const dateStr = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            document.getElementById('clock').textContent = timeStr + ' — ' + dateStr;
        }
        setInterval(updateClock, 1000);
        updateClock();

        /**
         * Build a single display card HTML.
         */
        function buildCardHTML(order, type, isNew) {
            return `
                <div class="display-card ${type} ${isNew ? 'new-arrival' : ''}" data-order-id="${order.id}" data-status="${order.order_status}">
                    <div class="display-card-number">${order.order_number}</div>
                    <div class="display-card-name">${order.customer_name}</div>
                    ${order.vendor_name ? `<div class="display-card-vendor">${order.vendor_name}</div>` : ''}
                </div>`;
        }

        /**
         * DIFF-BASED render for a grid section.
         * Only add/remove cards that changed.
         */
        function renderCardsDiff(orders, type) {
            const grid = document.getElementById(type + '-grid');
            const countEl = document.getElementById(type + '-count');

            const filtered = type === 'ready'
                ? orders.filter(o => o.order_status === 'SIAP_DIAMBIL')
                : orders.filter(o => o.order_status === 'DIPROSES');

            countEl.textContent = filtered.length;

            // Build lookup of current cards in this grid
            const existingCards = {};
            grid.querySelectorAll('.display-card[data-order-id]').forEach(card => {
                existingCards[card.dataset.orderId] = card;
            });

            // Build lookup of new filtered orders
            const newOrderMap = {};
            filtered.forEach(o => { newOrderMap[o.id] = o; });

            // Remove empty state if we have items
            const emptyDisplay = grid.querySelector('.empty-display');
            if (emptyDisplay && filtered.length > 0) {
                emptyDisplay.remove();
            }

            // Handle empty state
            if (filtered.length === 0) {
                if (!grid.querySelector('.empty-display')) {
                    const icon = type === 'ready' ? '📋' : '⏳';
                    const msg = type === 'ready' ? 'Belum ada pesanan siap diambil' : 'Belum ada pesanan sedang diproses';
                    grid.innerHTML = `<div class="empty-display"><div class="empty-display-icon">${icon}</div><p>${msg}</p></div>`;
                }
                return;
            }

            // 1. Remove cards that no longer belong here
            for (const [orderId, card] of Object.entries(existingCards)) {
                if (!newOrderMap[orderId]) {
                    card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.9)';
                    setTimeout(() => card.remove(), 300);
                }
            }

            // 2. Add new cards (cards not currently in the grid)
            filtered.forEach(order => {
                if (!existingCards[order.id]) {
                    const isNew = type === 'ready' && !previousReadyIds.has(order.id);
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = buildCardHTML(order, type, isNew);
                    const newCard = tempDiv.firstElementChild;
                    grid.appendChild(newCard);
                }
            });
        }

        function playReadyNotification(newReadyOrders) {
            if (newReadyOrders.length === 0) return;

            // Play audio
            try {
                const audio = new Audio('/audio/notification.mp3');
                audio.volume = 0.8;
                audio.play().catch(e => console.warn('Audio play failed:', e));
            } catch(e) {
                console.warn('Audio error:', e);
            }

            // TTS for each new ready order
            setTimeout(() => {
                if ('speechSynthesis' in window) {
                    newReadyOrders.forEach((order, idx) => {
                        setTimeout(() => {
                            const msg = new SpeechSynthesisUtterance(
                                'Pesanan ' + order.order_number + ' atas nama ' + order.customer_name + ' sudah siap diambil'
                            );
                            msg.lang = 'id-ID';
                            msg.rate = 0.85;
                            msg.pitch = 1;
                            msg.volume = 1;
                            speechSynthesis.speak(msg);
                        }, idx * 4000); // Stagger announcements
                    });
                }
            }, 1500);
        }

        function connectSSE() {
            const sseStatus = document.getElementById('sse-status');
            const sseText = document.getElementById('sse-text');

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
                    const orders = data.orders || [];

                    // Check for new SIAP_DIAMBIL orders
                    const currentReadyOrders = orders.filter(o => o.order_status === 'SIAP_DIAMBIL');
                    const newReady = currentReadyOrders.filter(o => !previousReadyIds.has(o.id));

                    if (newReady.length > 0) {
                        playReadyNotification(newReady);
                    }

                    // Update previous IDs
                    previousReadyIds = new Set(currentReadyOrders.map(o => o.id));

                    // Diff-based render (not full innerHTML rebuild)
                    renderCardsDiff(orders, 'ready');
                    renderCardsDiff(orders, 'processing');

                } catch(e) {
                    console.error('SSE parse error:', e);
                }
            });

            sseSource.onopen = function() {
                sseStatus.classList.remove('error');
                sseStatus.classList.add('connected');
                sseText.textContent = 'Live';
                reconnectAttempts = 0;
            };

            sseSource.onerror = function() {
                sseStatus.classList.remove('connected');
                sseStatus.classList.add('error');
                sseText.textContent = 'Offline';

                // Close the broken connection
                if (sseSource) {
                    sseSource.close();
                    sseSource = null;
                }

                // Exponential backoff reconnect
                reconnectAttempts++;
                const delay = Math.min(1000 * Math.pow(2, reconnectAttempts), MAX_RECONNECT_DELAY);
                sseText.textContent = `Offline — retry ${Math.round(delay/1000)}s`;

                setTimeout(() => connectSSE(), delay);
            };
        }

        connectSSE();

        window.addEventListener('beforeunload', function() {
            if (sseSource) {
                sseSource.close();
                sseSource = null;
            }
        });
    })();
    </script>
</body>
</html>
