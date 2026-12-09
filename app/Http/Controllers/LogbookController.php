<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Logbook Harian';
        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        if (Auth::user()->jabatan === 'Admin') {
            $tanggalFilter = $request->tanggal ?? $hariIni;
            $logbooks = Logbook::with('user')
                ->whereDate('tanggal', $tanggalFilter)
                ->latest()
                ->get();

            return view('logbook.index', compact('title', 'logbooks', 'tanggalFilter'));
        }

        $logbookHariIni = Logbook::where('user_id', Auth::id())
            ->whereDate('tanggal', $hariIni)
            ->first();

        $riwayatLogbook = Logbook::where('user_id', Auth::id())
            ->orderByDesc('tanggal')
            ->get();

        return view('logbook.index', compact('title', 'logbookHariIni', 'riwayatLogbook'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kegiatan'       => 'required|string',
            'kendala'        => 'nullable|string',
            'status_progres' => 'required|in:Selesai,Berlanjut',
        ], [
            'kegiatan.required' => 'Ringkasan pekerjaan hari ini wajib diisi.',
        ]);

        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

        $cekAda = Logbook::where('user_id', Auth::id())
            ->whereDate('tanggal', $hariIni)
            ->first();

        if ($cekAda) {
            $cekAda->update([
                'kegiatan'       => $request->kegiatan,
                'kendala'        => $request->kendala,
                'status_progres' => $request->status_progres,
            ]);

            return redirect()->route('logbook.index')->with('success', 'Logbook hari ini berhasil diperbarui.');
        }

        Logbook::create([
            'user_id'        => Auth::id(),
            'tanggal'        => $hariIni,
            'kegiatan'       => $request->kegiatan,
            'kendala'        => $request->kendala,
            'status_progres' => $request->status_progres,
        ]);

        return redirect()->route('logbook.index')->with('success', 'Logbook berhasil disimpan. Sekarang Anda sudah bisa melakukan presensi pulang.');
    }
}