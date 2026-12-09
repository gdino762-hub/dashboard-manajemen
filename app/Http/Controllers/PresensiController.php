<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        if ($user->jabatan == 'Admin') {
            $tanggal = $request->tanggal ?? $hariIni;
            $dataPresensi = Presensi::with('user')
                ->whereDate('tanggal', $tanggal)
                ->latest()
                ->get();

            $totalHadir = $dataPresensi->where('status', 'Hadir')->count();
            $totalTerlambat = $dataPresensi->where('status', 'Terlambat')->count();
            $totalIzin = $dataPresensi->where('status', 'Izin')->count();

            $title = 'Presensi Harian';

            return view('presensi.index', compact(
                'title',
                'dataPresensi',
                'tanggal',
                'totalHadir',
                'totalTerlambat',
                'totalIzin'
            ));
        }

        $presensiHariIni = Presensi::where('user_id', $user->id)
            ->whereDate('tanggal', $hariIni)
            ->first();

        $sudahIsiLogbook = Logbook::where('user_id', $user->id)
            ->whereDate('tanggal', $hariIni)
            ->exists();

        $riwayatPresensi = Presensi::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalHadir = $riwayatPresensi->where('status', 'Hadir')->count();
        $totalTerlambat = $riwayatPresensi->where('status', 'Terlambat')->count();
        $totalIzin = $riwayatPresensi->where('status', 'Izin')->count();

        $title = 'Presensi Harian';

        return view('presensi.index', compact(
            'title',
            'presensiHariIni',
            'sudahIsiLogbook',
            'riwayatPresensi',
            'totalHadir',
            'totalTerlambat',
            'totalIzin'
        ));
    }

    public function masuk()
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $tanggal = $sekarang->toDateString();
        $jam = $sekarang->format('H:i:s');

        $cekPresensi = Presensi::where('user_id', Auth::id())
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($cekPresensi) {
            if ($cekPresensi->status == 'Izin') {
                return redirect()->back()->with('error', 'Anda tercatat sedang izin pada hari ini.');
            }
            return redirect()->back()->with('error', 'Anda sudah melakukan presensi masuk hari ini.');
        }

        $status = $jam > '08:00:00' ? 'Terlambat' : 'Hadir';

        Presensi::create([
            'user_id' => Auth::id(),
            'tanggal' => $tanggal,
            'jam_masuk' => $jam,
            'status' => $status,
        ]);

        return redirect()->back()->with('success', 'Presensi masuk berhasil dicatat');
    }

    public function pulang()
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $tanggal = $sekarang->toDateString();
        $jam = $sekarang->format('H:i:s');

        $presensi = Presensi::where('user_id', Auth::id())
            ->whereDate('tanggal', $tanggal)
            ->first();

        if (! $presensi) {
            return redirect()->back()->with('error', 'Anda belum melakukan presensi masuk hari ini.');
        }

        if ($presensi->status == 'Izin') {
            return redirect()->back()->with('error', 'Status Anda hari ini adalah izin.');
        }

        if ($presensi->jam_pulang) {
            return redirect()->back()->with('error', 'Anda sudah melakukan presensi pulang hari ini.');
        }

        $sudahIsiLogbook = Logbook::where('user_id', Auth::id())
            ->whereDate('tanggal', $tanggal)
            ->exists();

        if (! $sudahIsiLogbook) {
            return redirect()->back()->with('error', 'Anda harus mengisi Logbook Harian terlebih dahulu sebelum melakukan presensi pulang.');
        }

        $presensi->update([
            'jam_pulang' => $jam,
        ]);

        return redirect()->back()->with('success', 'Presensi pulang berhasil dicatat.');
    }
}