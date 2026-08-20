<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Absensi Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-md mx-auto px-4">
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 text-center">
            <h3 class="text-lg font-bold text-gray-800 mb-1">Presensi Kehadiran</h3>
            <p class="text-xs text-gray-500 mb-4">Pastikan izin Kamera dan Lokasi (GPS) diaktifkan</p>

            <!-- Preview Kamera -->
            <div class="relative w-full h-64 bg-gray-100 rounded-2xl overflow-hidden mb-4 border border-gray-200 flex items-center justify-center">
                <div id="my_camera" class="w-full h-full"></div>
            </div>

            <!-- Indicator Koordinat -->
            <div id="location-info" class="text-xs text-gray-400 mb-4 bg-gray-50 py-2 px-3 rounded-lg">
                Mendeteksi lokasi GPS...
            </div>

            <!-- Tombol Absen -->
            <button onclick="take_snapshot()" class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-md transition duration-200">
                Ambil Foto & Absen
            </button>
        </div>
    </div>

    <!-- Script Library CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let userLat = null;
        let userLong = null;

        // 1. Inisialisasi Kamera
        Webcam.set({
            width: 320,
            height: 240,
            image_format: 'jpeg',
            jpeg_quality: 80
        });
        Webcam.attach('#my_camera');

        // 2. Geolocation (Ambil Lokasi GPS)
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    userLat = position.coords.latitude;
                    userLong = position.coords.longitude;
                    document.getElementById('location-info').innerText = `Lat: ${userLat.toFixed(5)}, Long: ${userLong.toFixed(5)}`;
                    document.getElementById('location-info').classList.replace('text-gray-400', 'text-emerald-600');
                },
                (error) => {
                    document.getElementById('location-info').innerText = 'Gagal mengambil lokasi. Harap izinkan GPS!';
                    document.getElementById('location-info').classList.replace('text-gray-400', 'text-rose-500');
                }
            );
        } else {
            alert('Browser Anda tidak mendukung Geolocation.');
        }

        // 3. Fungsi Ambil Snap & Kirim data via AJAX
        function take_snapshot() {
            if (!userLat || !userLong) {
                Swal.fire('Lokasi Belum Terdeteksi', 'Pastikan GPS sudah aktif dan izin lokasi diberikan.', 'warning');
                return;
            }

            Webcam.snap(function(data_uri) {
                fetch("{{ route('attendance.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        image: data_uri,
                        latitude: userLat,
                        longitude: userLong
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Berhasil!', data.message, 'success');
                    } else {
                        Swal.fire('Gagal!', data.message, 'error');
                    }
                })
                .catch(error => {
                    Swal.fire('Error!', 'Terjadi kesalahan sistem.', 'error');
                });
            });
        }
    </script>
</x-app-layout>