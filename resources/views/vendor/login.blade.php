@extends('layouts.vendor')

@section('content')
<section class="hero-grid" style="grid-template-columns: 0.85fr 1.15fr;">
    <div class="panel panel-pad">
        <span class="status neutral">Login Tenant Kantin</span>
        <h1 class="title-xl" style="margin-top: 16px;">Masuk ke panel pengelolaan kantin</h1>
        <p class="lead">Setelah login, vendor bisa mengelola menu, melihat pesanan yang sudah dibayar, dan membuka riwayat transaksi.</p>
        <div class="summary-card">
            <h4>Contoh akun</h4>
            <p>Email: vendor@kantin.test</p>
            <p>Password: vendor123</p>
        </div>
    </div>

    <div class="panel panel-pad stack">
        <form method="POST" action="{{ route('vendor.login.store') }}" class="stack">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="vendor@kantin.test" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" value="vendor123" required>
            </div>

            <button type="submit" class="btn">Masuk Dashboard</button>
        </form>
    </div>
</section>
@endsection
