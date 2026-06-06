@extends('layouts.customer')

@section('content')
<section class="hero-grid">
    <div class="panel panel-pad" style="grid-column: span 2">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h1 class="title-lg">Data Customer</h1>
            <div>
                <a href="{{ route('customers.create.blob') }}" class="btn">+ Customer 1 (Blob)</a>
                <a href="{{ route('customers.create.file') }}" class="btn btn-secondary">+ Customer 2 (File)</a>
            </div>
        </div>

        @if(session('success'))
            <p style="color:green; margin-top:10px;">{{ session('success') }}</p>
        @endif

        <div style="margin-top:24px; overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="padding:12px; border-bottom:1px solid #ccc; text-align:left;">Nama</th>
                        <th style="padding:12px; border-bottom:1px solid #ccc; text-align:left;">Alamat</th>
                        <th style="padding:12px; border-bottom:1px solid #ccc; text-align:left;">Provinsi</th>
                        <th style="padding:12px; border-bottom:1px solid #ccc; text-align:left;">Kota</th>
                        <th style="padding:12px; border-bottom:1px solid #ccc; text-align:left;">Foto (Blob/Base64)</th>
                        <th style="padding:12px; border-bottom:1px solid #ccc; text-align:left;">Foto (File Path)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $c->nama }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $c->alamat }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $c->provinsi }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $c->kota }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            @if($c->foto_blob)
                                <img src="{{ $c->foto_blob }}" style="width:50px; height:50px; object-fit:cover; border-radius:4px;">
                            @else
                                -
                            @endif
                        </td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">
                            @if($c->foto_path)
                                <img src="{{ asset('storage/'.$c->foto_path) }}" style="width:50px; height:50px; object-fit:cover; border-radius:4px;">
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding:12px; text-align:center;">Belum ada customer.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
