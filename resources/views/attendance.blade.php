<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Digital - Jl. Moh. Yamin Palu</title>
    
    <!-- Meta Tag PWA -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#4f46e5">

    <style>
        body { font-family: sans-serif; background: #f3f4f6; margin: 0; padding: 20px; display: flex; justify-content: center; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        video, canvas { width: 100%; border-radius: 8px; background: #000; margin-top: 10px; }
        button { width: 100%; padding: 12px; margin-top: 10px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .btn-gps { background: #3b82f6; color: white; }
        .btn-snap { background: #10b981; color: white; }
        .btn-submit { background: #4f46e5; color: white; }
        .alert { padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 14px; text-align: left; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<div class="card">
    <h2>Absensi Kantor</h2>
    <p style="font-size: 12px; color: #6b7280;">Jl. Moh. Yamin, Palu (WITA)</p>

    <!-- Notifikasi Laravel -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Preview Kamera -->
    <video id="webcam" autoplay playsinline></video>
    <canvas id="canvas" style="display:none;"></canvas>

    <!-- Status GPS -->
    <p id="gps-status" style="font-size: 13px; font-weight: bold; color: #ef4444; margin-top: 10px;">
        Status GPS: Belum Dikunci
    </p>

    <form action="{{ route('absen.store') }}" method="POST">
        @csrf
        <input type="hidden" id="latitude" name="latitude">
        <input type="hidden" id="longitude" name="longitude">
        <input type="hidden" id="photo" name="photo">

        <button type="button" class="btn-gps" onclick="getLokasi()">1. Dapatkan Lokasi GPS</button>
        <button type="button" class="btn-snap" onclick="ambilFoto()">2. Ambil Foto Selfie</button>
        <button type="submit" class="btn-submit" id="btn-kirim" disabled>3. Kirim Absen</button>
    </form>
</div>

<script>
    // Registrasi Service Worker PWA
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js');
    }

    // Akses Kamera
    const video = document.getElementById('webcam');
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })
        .then((stream) => { video.srcObject = stream; })
        .catch((err) => { alert('Gagal mengakses kamera: ' + err.message); });

    // Dapatkan Koordinat GPS
    function getLokasi() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((position) => {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                
                const status = document.getElementById('gps-status');
                status.innerText = "Status GPS: Terkunci (" + position.coords.latitude.toFixed(4) + ", " + position.coords.longitude.toFixed(4) + ")";
                status.style.color = "#10b981";
                
                cekKesiapanForm();
            }, (error) => {
                alert('Gagal mengambil lokasi. Pastikan GPS HP/Browser diaktifkan!');
            });
        } else {
            alert('Browser Anda tidak mendukung Geolocation.');
        }
    }

    // Ambil Foto Canvas Base64
    function ambilFoto() {
        const canvas = document.getElementById('canvas');
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        const photoBase64 = canvas.toDataURL('image/png');
        document.getElementById('photo').value = photoBase64;
        
        alert('Foto berhasil diambil!');
        cekKesiapanForm();
    }

    // Aktifkan Tombol Kirim Jika GPS dan Foto Sudah Terisi
    function cekKesiapanForm() {
        const lat = document.getElementById('latitude').value;
        const photo = document.getElementById('photo').value;
        if (lat && photo) {
            document.getElementById('btn-kirim').disabled = false;
        }
    }
</script>

</body>
</html>