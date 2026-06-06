@extends('layouts.vendor')

@section('content')
<section class="stack">
    <div class="panel panel-pad" style="text-align: center;">
        <span class="status neutral">Scanner Pesanan</span>
        <h1 class="title-xl" style="margin-top: 16px;">Scan QR Code Customer</h1>
        <p class="lead">Arahkan kamera ke QR Code yang ditampilkan oleh customer untuk melihat detail dan status pesanan.</p>
    </div>

    <div class="panel panel-pad">
        <div id="scanner-container" style="max-width: 500px; margin: 0 auto;">
            <div id="reader" width="100%"></div>
        </div>

        <div id="result-container" style="display: none; margin-top: 20px;">
            <div class="summary-card">
                <h4 id="res-order-number" style="margin-bottom: 8px;"></h4>
                <p><strong>Customer:</strong> <span id="res-customer-name"></span></p>
                <p><strong>Status:</strong> <span id="res-status" class="status"></span></p>

                <h4 style="margin-top: 16px;">Menu yang dipesan:</h4>
                <div class="divider"></div>
                <div id="res-items" style="margin-bottom: 16px;"></div>

                <div style="display:flex; justify-content:space-between; gap: 16px; margin-bottom: 10px;">
                    <strong>Total</strong>
                    <strong id="res-total"></strong>
                </div>

                <div style="margin-top: 20px; text-align: center;">
                    <button class="btn" onclick="startScanner()">Scan Lagi</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Include html5-qrcode -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    let html5QrcodeScanner;

    function playBeep() {
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            const oscillator = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();

            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(800, audioCtx.currentTime); // 800 Hz
            gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);

            oscillator.connect(gainNode);
            gainNode.connect(audioCtx.destination);

            oscillator.start();
            setTimeout(function() {
                oscillator.stop();
            }, 150); // 150ms beep
        } catch (e) {
            console.error("Audio Web API not supported", e);
        }
    }

    function onScanSuccess(decodedText, decodedResult) {
        // 1. Dikeluarkan bunyi "beep" pendek
        playBeep();

        // 2. Scanner berhenti scan
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear().then(() => {
                document.getElementById('scanner-container').style.display = 'none';

                // 3. Menampilkan order dari order_id (decodedText)
                fetchOrderDetails(decodedText);
            }).catch(error => {
                console.error('Failed to clear scanner.', error);
                document.getElementById('scanner-container').style.display = 'none';
                fetchOrderDetails(decodedText);
            });
        }
    }

    function onScanFailure(error) {
        // ignore scan failure
    }

    function startScanner() {
        document.getElementById('result-container').style.display = 'none';
        document.getElementById('scanner-container').style.display = 'block';

        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { fps: 10, qrbox: {width: 250, height: 250} },
            /* verbose= */ false
        );
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    }

    function fetchOrderDetails(orderId) {
        fetch('{{ route('vendor.orders.scan') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ order_id: orderId })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('result-container').style.display = 'block';
            if (data.success) {
                const order = data.order;
                document.getElementById('res-order-number').textContent = order.order_number;
                document.getElementById('res-customer-name').textContent = order.customer_name;

                const statusEl = document.getElementById('res-status');
                statusEl.textContent = order.payment_status.toUpperCase();
                statusEl.className = 'status ' + (order.payment_status === 'paid' ? 'paid' : (order.payment_status === 'failed' ? 'failed' : 'pending'));

                document.getElementById('res-total').textContent = 'Rp ' + order.total.toLocaleString('id-ID');

                const itemsContainer = document.getElementById('res-items');
                itemsContainer.innerHTML = '';
                order.items.forEach(item => {
                    const subtotal = item.qty * item.price;
                    itemsContainer.innerHTML += `
                        <div style="display:flex; justify-content:space-between; gap: 16px; margin-bottom: 8px;">
                            <div>
                                <div>${item.product_name}</div>
                                <div class="muted">Qty: ${item.qty} x Rp ${item.price.toLocaleString('id-ID')}</div>
                            </div>
                            <div>Rp ${subtotal.toLocaleString('id-ID')}</div>
                        </div>
                    `;
                });
            } else {
                document.getElementById('res-order-number').textContent = 'Pesanan Tidak Ditemukan';
                document.getElementById('res-customer-name').textContent = '-';
                document.getElementById('res-status').textContent = '-';
                document.getElementById('res-status').className = 'status failed';
                document.getElementById('res-items').innerHTML = '<p class="muted">Vendor ini tidak memiliki akses ke pesanan tersebut.</p>';
                document.getElementById('res-total').textContent = 'Rp 0';
            }
        })
        .catch(error => {
            console.error('Error fetching order details:', error);
            alert('Terjadi kesalahan saat mengambil detail pesanan.');
        });
    }

    // Initialize scanner on page load
    document.addEventListener("DOMContentLoaded", () => {
        startScanner();
    });
</script>
@endsection
