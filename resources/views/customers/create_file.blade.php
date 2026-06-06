@extends('layouts.customer')

@section('content')
<section class="hero-grid">
    <div class="panel panel-pad" style="grid-column: span 2; max-width: 600px; margin: 0 auto;">
        <h1 class="title-lg">Tambah Customer 2 (File)</h1>
        <p class="muted">Simpan gambar customer ke storage dan simpan path di database.</p>

        <form action="{{ route('customers.store.file') }}" method="POST" style="margin-top:20px; display:flex; flex-direction:column; gap:16px;">
            @csrf

            <div style="display:flex; flex-direction:column;">
                <label>Nama</label>
                <input type="text" name="nama" required style="padding:8px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <div style="display:flex; flex-direction:column;">
                <label>Alamat</label>
                <input type="text" name="alamat" required style="padding:8px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <div style="display:flex; flex-direction:column;">
                <label>Provinsi</label>
                <input type="text" name="provinsi" style="padding:8px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <div style="display:flex; flex-direction:column;">
                <label>Kota</label>
                <input type="text" name="kota" style="padding:8px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <div style="display:flex; flex-direction:column;">
                <label>Kecamatan</label>
                <input type="text" name="kecamatan" style="padding:8px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <div style="display:flex; flex-direction:column;">
                <label>Kodepos / Kelurahan</label>
                <input type="text" name="kodepos" style="padding:8px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <!-- Kamera section -->
            <div style="display:flex; flex-direction:column;">
                <label>Foto (Kamera)</label>
                <div style="border:1px dashed #ccc; padding:16px; border-radius:4px;">
                    <video id="videoElement" autoplay playsinline style="width:100%; max-height:240px; background:#000; border-radius:4px; display:block;"></video>
                    <canvas id="canvasElement" style="display:none;"></canvas>
                    <img id="fotoPreview" style="display:none; width:100%; max-height:240px; object-fit:cover; margin-top:10px; border-radius:4px;">

                    <input type="hidden" name="foto" id="fotoInput" required>

                    <div style="margin-top:12px; display:flex; gap:10px;">
                        <button type="button" id="startCamBtn" class="btn btn-secondary">Mulai Kamera</button>
                        <button type="button" id="snapshotBtn" class="btn" style="display:none;">Ambil Foto</button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn" style="align-self:flex-start;">Simpan Data</button>
        </form>
    </div>
</section>

<script>
    const video = document.getElementById('videoElement');
    const canvas = document.getElementById('canvasElement');
    const fotoPreview = document.getElementById('fotoPreview');
    const fotoInput = document.getElementById('fotoInput');
    const startCamBtn = document.getElementById('startCamBtn');
    const snapshotBtn = document.getElementById('snapshotBtn');

    let stream = null;

    startCamBtn.addEventListener('click', async () => {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = stream;
            snapshotBtn.style.display = 'inline-block';
            startCamBtn.style.display = 'none';
        } catch (err) {
            alert('Tidak bisa mengakses kamera: ' + err.message);
        }
    });

    snapshotBtn.addEventListener('click', () => {
        if (!stream) return;

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        const dataURL = canvas.toDataURL('image/png');
        fotoPreview.src = dataURL;
        fotoInput.value = dataURL;

        fotoPreview.style.display = 'block';
        video.style.display = 'none';
        snapshotBtn.style.display = 'none';

        // Stop stream
        stream.getTracks().forEach(track => track.stop());
    });
</script>
@endsection
