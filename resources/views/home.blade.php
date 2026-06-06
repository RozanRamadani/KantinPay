@extends('layouts.customer')

@section('content')
<section style="margin-bottom: 24px;">
    <div class="panel panel-pad" style="border: none; background: transparent; box-shadow: none; padding: 0;">
        <h1 class="title-xl" style="margin-bottom: 8px;">Pesan Makan Siang</h1>
        <p class="lead" style="max-width: 80ch;">Pilih tenant favoritmu, klik menu yang kamu mau, dan bayar praktis lewat VA atau QRIS. Simpel dan bebas antre!</p>

        <div style="margin-top: 16px; margin-bottom: 12px;">
            <p style="font-weight: 700; margin: 0 0 10px; color: #5c412f;">1. Pilih Tenant Kantin</p>
            <div class="vendor-scroll" id="vendor-list">
                @foreach ($vendors as $vendor)
                    <button type="button" class="vendor-pill" data-id="{{ $vendor->id }}" data-name="{{ $vendor->name }}" data-menu-endpoint="{{ route('vendors.menus', $vendor->id) }}">
                        {{ $vendor->name }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="hero-grid">
    <!-- Left: Menu Grid -->
    <div class="stack">
        <div class="panel panel-pad" style="min-height: 400px;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <h2 class="title-lg" id="menu-section-title">Semua Menu</h2>
            </div>

            <div id="menu-loading" class="menu-grid" style="display: none;">
                @for ($i=0; $i<4; $i++)
                    <div class="food-card">
                        <div class="skeleton" style="width: 100%; aspect-ratio: 4/3; border-radius: 24px 24px 0 0;"></div>
                        <div class="food-card-content">
                            <div class="skeleton" style="width: 80%; height: 20px; margin-bottom: 8px;"></div>
                            <div class="skeleton" style="width: 50%; height: 16px;"></div>
                        </div>
                    </div>
                @endfor
            </div>

            <div id="menu-empty" style="padding: 40px 0; text-align: center; color: var(--muted);">
                <div style="font-size: 40px; margin-bottom: 12px;">🍽️</div>
                <h4 style="font-size: 18px; margin: 0 0 6px; color: var(--text);">Pilih tenant terlebih dahulu</h4>
                <p style="margin: 0;">Menu dari tenant tersebut akan muncul di sini.</p>
            </div>

            <div id="menu-container" class="menu-grid" style="display: none;">
                <!-- Menu cards injected here via JS -->
            </div>
        </div>
    </div>

    <!-- Right: Order Panel -->
    <div>
        <div class="panel panel-pad order-panel stack">
            <span class="status pending">Rincian Pesanan</span>
            <h2 class="title-lg" style="margin-top: 8px;">Checkout</h2>
            <div class="divider" style="margin: 12px 0;"></div>

            <form method="POST" action="{{ route('orders.store') }}" id="order-form" class="stack">
                @csrf
                <input type="hidden" name="vendor_id" id="input_vendor_id" required>
                <input type="hidden" name="menu_id" id="input_menu_id" required>

                <div id="selected-menu-preview" class="summary-card" style="display: none; background: #fff; border-color: var(--accent);">
                    <h4 id="preview-name" style="margin: 0; color: var(--accent);">Nama Menu</h4>
                    <p id="preview-price" style="font-weight: 700; margin-top: 4px; color: #3b2818;">Rp 0</p>
                </div>

                <div id="no-menu-prompt" class="summary-card" style="border-style: dashed; text-align: center;">
                    Buka menu dan pilih item untuk melanjutkan pesanan.
                </div>

                <div class="grid-2" style="margin-top: 8px;">
                    <div class="field">
                        <label for="qty">Jumlah (Porsi)</label>
                        <input id="qty" type="number" name="qty" min="1" value="1" required disabled>
                    </div>
                    <div class="field">
                        <label for="total_hint">Subtotal</label>
                        <input id="total_hint" type="text" value="Rp 0" disabled style="background: #fdf6f0; font-weight: 700; border-color: transparent;">
                    </div>
                </div>

                <div class="field">
                    <label for="note">Catatan Tambahan (Opsional)</label>
                    <input id="note" type="text" name="note" placeholder="Cth: Nasi setengah, kuah dipisah" disabled>
                </div>

                <button type="submit" class="btn" id="btn-submit" disabled style="padding: 16px; font-size: 16px; margin-top: 4px;">Pesan Sekarang</button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const vendorPills = document.querySelectorAll('.vendor-pill');
    const menuLoading = document.getElementById('menu-loading');
    const menuEmpty = document.getElementById('menu-empty');
    const menuContainer = document.getElementById('menu-container');
    const menuSectionTitle = document.getElementById('menu-section-title');

    const inputVendor = document.getElementById('input_vendor_id');
    const inputMenu = document.getElementById('input_menu_id');
    const inputQty = document.getElementById('qty');
    const inputNote = document.getElementById('note');
    const textTotal = document.getElementById('total_hint');
    const btnSubmit = document.getElementById('btn-submit');

    const previewBox = document.getElementById('selected-menu-preview');
    const noMenuPrompt = document.getElementById('no-menu-prompt');
    const previewName = document.getElementById('preview-name');
    const previewPrice = document.getElementById('preview-price');

    let currentMenuPrice = 0;

    const formatRupiah = (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val);

    const calcTotal = () => {
        const qty = parseInt(inputQty.value) || 0;
        textTotal.value = formatRupiah(currentMenuPrice * qty);
    };

    inputQty.addEventListener('input', calcTotal);

    const selectMenu = (menuId, menuName, menuPrice, cardEl) => {
        // Highlight logic
        menuContainer.querySelectorAll('.food-card').forEach(c => c.classList.remove('selected'));
        cardEl.classList.add('selected');

        // Form logic
        inputMenu.value = menuId;
        currentMenuPrice = menuPrice;

        previewName.textContent = menuName;
        previewPrice.textContent = formatRupiah(menuPrice);

        noMenuPrompt.style.display = 'none';
        previewBox.style.display = 'block';

        inputQty.disabled = false;
        inputNote.disabled = false;
        btnSubmit.disabled = false;

        // Auto focus Qty
        inputQty.focus();
        calcTotal();
    };

    vendorPills.forEach(pill => {
        pill.addEventListener('click', async () => {
            // Reset state
            vendorPills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            inputVendor.value = pill.dataset.id;

            // Reset form
            inputMenu.value = '';
            currentMenuPrice = 0;
            previewBox.style.display = 'none';
            noMenuPrompt.style.display = 'block';
            inputQty.disabled = true;
            inputNote.disabled = true;
            btnSubmit.disabled = true;
            inputQty.value = 1;
            textTotal.value = 'Rp 0';

            menuSectionTitle.textContent = `Menu ${pill.dataset.name}`;

            // Show loading
            menuEmpty.style.display = 'none';
            menuContainer.style.display = 'none';
            menuContainer.innerHTML = '';
            menuLoading.style.display = 'grid';

            try {
                const response = await fetch(pill.dataset.menuEndpoint, { headers: { Accept: 'application/json' } });
                const payload = await response.json();

                menuLoading.style.display = 'none';

                if (!payload.menus || payload.menus.length === 0) {
                    menuEmpty.querySelector('h4').textContent = 'Tenant belum punya menu aktif';
                    menuEmpty.querySelector('p').textContent = 'Silakan pilih tenant kantin lainnya.';
                    menuEmpty.style.display = 'block';
                    return;
                }

                payload.menus.forEach(menu => {
                    const card = document.createElement('div');
                    card.className = 'food-card';
                    card.innerHTML = `
                        <img src="${menu.image_url || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60'}" class="food-card-img" alt="${menu.name}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60'">
                        <div class="food-card-content stack" style="gap: 4px;">
                            <h3 class="food-card-title">${menu.name}</h3>
                            <div class="food-card-price">${formatRupiah(menu.price)}</div>
                            ${menu.description ? `<p style="margin:4px 0 0; font-size:13px; color:var(--muted);">${menu.description}</p>` : ''}
                        </div>
                    `;
                    card.addEventListener('click', () => selectMenu(menu.id, menu.name, parseFloat(menu.price), card));
                    menuContainer.appendChild(card);
                });

                menuContainer.style.display = 'grid';
            } catch (err) {
                console.error(err);
                menuLoading.style.display = 'none';
                menuEmpty.querySelector('h4').textContent = 'Gagal memuat menu';
                menuEmpty.style.display = 'block';
            }
        });
    });
});
</script>
@endpush
