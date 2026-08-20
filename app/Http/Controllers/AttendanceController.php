<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Office;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        return view('attendance');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'latitude'  => 'required',
            'longitude' => 'required',
            'photo'     => 'required',  
        ]);

        // 2. Ambil Data Kantor Pertama
        $office = Office::first();
        if (!$office) {
            return back()->with('error', 'Data kantor tidak ditemukan! Jalankan db:seed.');
        }

        // 3. Hitung Jarak Geofencing (Haversine Formula)
        $earthRadius = 6371000; // Jarak dalam meter
        $latDiff = deg2rad($request->latitude - $office->latitude);
        $lngDiff = deg2rad($request->longitude - $office->longitude);

        $a = sin($latDiff / 2) * sin($latDiff / 2) +
            cos(deg2rad($office->latitude)) * cos(deg2rad($request->latitude)) *
            sin($lngDiff / 2) * sin($lngDiff / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        // 4. Cek Radius Kantor
        if ($distance > $office->radius_meters) {
            return back()->with('error', 'Gagal Absen! Anda berada di luar radius kantor (' . round($distance) . ' meter).');
        }

        // 5. Olah & Simpan Foto Base64
        $imageParts = explode(";base64,", $request->photo);
        $imageBase64 = base64_decode($imageParts[1]);
        $fileName = 'absensi_' . time() . '_' . uniqid() . '.png';
        
        Storage::disk('public')->put('absensi/' . $fileName, $imageBase64);

        // 6. Simpan Data ke Database
        Attendance::create([
            'user_id'    => auth()->id() ?? 1,
            'latitude'   => $request->latitude,
            'longitude'  => $request->longitude,
            'photo_path' => 'absensi/' . $fileName,
            'status'     => date('H:i') > '08:00' ? 'terlambat' : 'hadir',
        ]);

        return back()->with('success', 'Berhasil melakukan absensi!');
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}