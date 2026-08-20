<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        $userId = auth()->id();
        $today = Carbon::today()->toDateString();
        $now = Carbon::now()->toTimeString();

        // 1. Simpan Gambar Selfie ke Storage Public
        $img = $request->image;
        $folderPath = "public/absensi/";
        $image_parts = explode(";base64,", $img);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = $userId . '_' . time() . '.' . $image_type;
        $file = $folderPath . $fileName;

        Storage::put($file, $image_base64);

        // 2. Cek Record Absensi Hari Ini
        $attendance = Attendance::where('user_id', $userId)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            // ALUR 1: ABSEN MASUK
            Attendance::create([
                'user_id' => $userId,
                'date' => $today,
                'time_in' => $now,
                'lat_in' => $request->latitude,
                'long_in' => $request->longitude,
                'photo_in' => $fileName,
                'status' => $now > '08:00:00' ? 'terlambat' : 'hadir', // Toleransi jam 08:00
            ]);

            return response()->json(['success' => true, 'message' => 'Berhasil Absen Masuk!']);
        } elseif ($attendance->time_out == null) {
            // ALUR 2: ABSEN PULANG
            $attendance->update([
                'time_out' => $now,
                'lat_out' => $request->latitude,
                'long_out' => $request->longitude,
                'photo_out' => $fileName,
            ]);

            return response()->json(['success' => true, 'message' => 'Berhasil Absen Pulang! Selamat beristirahat.']);
        } else {
            // ALUR 3: SUDAH ABSEN LENGKAP
            return response()->json(['success' => false, 'message' => 'Anda sudah melakukan Absen Masuk dan Pulang hari ini.'], 400);
        }
    }
}