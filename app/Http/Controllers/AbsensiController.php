<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    // Halaman utama (Dashboard)
    public function index()
    {
        // Dapatkan siswa yang sedang login
        $student = Auth::guard('student')->user();
        $today = now()->toDateString();

        // Cek absensi hari ini untuk siswa tsb
        $sedangAktif = Absensi::where('student_id', $student->id)
                              ->where('tanggal', $today)
                              ->whereNull('waktu_pulang')
                              ->first();

        // Ambil semua riwayat absensi milik siswa tsb
        $riwayatAbsensi = Absensi::where('student_id', $student->id)
                                 ->orderBy('tanggal', 'desc')
                                 ->get();

        return view('welcome', compact('sedangAktif', 'riwayatAbsensi'));
    }

    // Proses Check-in
    public function checkIn(Request $request)
    {
        $student = Auth::guard('student')->user();
        $today = now()->toDateString();

        // Cek apakah sudah check-in hari ini
        $existingAbsensi = Absensi::where('student_id', $student->id)
                                  ->where('tanggal', $today)
                                  ->first();

        if ($existingAbsensi) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absen masuk hari ini.');
        }

        Absensi::create([
            'student_id' => $student->id,
            'tanggal' => $today,
            'waktu_masuk' => now()->toTimeString(),
        ]);

        return redirect()->back()->with('success', 'Berhasil melakukan Absen Masuk.');
    }

    // Proses Check-out
    public function checkOut()
    {
        $student = Auth::guard('student')->user();
        $today = now()->toDateString();

        $absensi = Absensi::where('student_id', $student->id)
                          ->where('tanggal', $today)
                          ->whereNull('waktu_pulang')
                          ->first();

        if (!$absensi) {
            return redirect()->back()->with('error', 'Tidak ada data absensi untuk di-checkout.');
        }

        $absensi->update(['waktu_pulang' => now()->toTimeString()]);

        return redirect()->back()->with('success', 'Berhasil melakukan Absen Pulang.');
    }
}