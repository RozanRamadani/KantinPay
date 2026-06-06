@extends('layouts.vendor')

@section('content')
<section class="hero-grid" style="grid-template-columns: 0.9fr 1.1fr;">
    <div class="panel panel-pad">
        <span class="status neutral">Tambah Menu Kantin</span>
        <h1 class="title-xl" style="margin-top: 16px;">Buat menu baru untuk tenant</h1>
        <p class="lead">Menu yang ditandai aktif akan muncul otomatis di halaman pemesanan customer.</p>
    </div>

    <div class="panel panel-pad stack">
        <form method="POST" action="{{ route('vendor.menus.store') }}" class="stack">
            @csrf
            <div class="field">
                <label for="name">Nama Menu</label>
                <input id="name" type="text" name="name" required>
            </div>

            <div class="field">
                <label for="description">Deskripsi</label>
                <input id="description" type="text" name="description" placeholder="Contoh: nasi ayam crispy + es teh">
            </div>

            <div class="grid-2">
                <div class="field">
                    <label for="price">Harga</label>
                    <input id="price" type="number" name="price" min="1000" required>
                </div>

                <div class="field">
                    <label for="image_url">Gambar</label>
                    <input id="image_url" type="url" name="image_url" placeholder="https://...">
                </div>
            </div>

            <button type="submit" class="btn">Simpan Menu Baru</button>
        </form>
    </div>
</section>
@endsection
