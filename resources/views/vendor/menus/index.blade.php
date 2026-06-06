@extends('layouts.vendor')

@section('content')
<section class="stack">
    <div class="panel panel-pad">
        <div style="display:flex; align-items:center; justify-content:space-between; gap: 12px; flex-wrap: wrap;">
            <div>
                <span class="status neutral">Menu Kantin</span>
                <h1 class="title-xl" style="margin-top: 16px;">{{ $vendor->name }}</h1>
            </div>
            <a href="{{ route('vendor.menus.create') }}" class="btn">Tambah Menu</a>
        </div>
    </div>

    <div class="panel panel-pad">
        <div class="stack">
            @forelse ($menus as $menu)
                <div class="summary-card" style="display:flex; justify-content:space-between; gap: 16px; align-items:start;">
                    <div>
                        <h4>{{ $menu->name }}</h4>
                        <p>{{ $menu->description ?: 'Tanpa deskripsi' }}</p>
                        <p class="muted">{{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                    </div>
                    <strong>Rp {{ number_format($menu->price, 0, ',', '.') }}</strong>
                </div>
            @empty
                <div class="summary-card">
                    <h4>Belum ada menu</h4>
                    <p>Tambahkan menu pertama agar customer bisa mulai memesan dari halaman utama.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
