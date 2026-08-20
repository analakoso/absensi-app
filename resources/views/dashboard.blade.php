<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Absensi Pegawai') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-md mx-auto px-4">
        <div class="bg-white p-6 rounded-2xl shadow-sm text-center">
            <!-- Preview Kamera -->
            <div id="my_camera" class="w-full h-64 bg-gray-200 rounded-xl mb-4 overflow-hidden flex items-center justify-center">
                <span class="text-gray-400">Kamera belum aktif</span>
            </div>

            <!-- Tombol Absen -->
            <button onclick="take_snapshot()" class="w-full py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-md hover:bg-indigo-700 transition">
                Hadir / Absen Sekarang
            </button>
        </div>
    </div>
</x-app-layout>