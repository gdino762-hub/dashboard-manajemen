<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use App\Models\Presensi;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;


class IzinController extends Controller
{
    /**
     * Menampilkan halaman pengajuan izin sesuai role pengguna.
     */
    public function index()
    {
        $izin = Auth::user()->jabatan === 'Admin'
            ? Izin::with('user')->latest()->get()
            : Izin::where('user_id', Auth::id())->latest()->get();

        return view('izin.index', [
            'title' => 'Pengajuan Izin',
            'izin' => $izin,
        ]);
    }

    /**
     * Menyimpan pengajuan izin baru beserta lampiran opsional.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_izin' => 'required|in:Sakit,Izin,Cuti',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'required|string',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'jenis_izin.required' => 'Jenis izin wajib dipilih.',
            'jenis_izin.in' => 'Jenis izin tidak valid.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'keterangan.required' => 'Alasan atau keterangan izin wajib diisi.',
            'bukti.file' => 'Lampiran harus berupa berkas yang valid.',
            'bukti.mimes' => 'Format lampiran harus JPG, JPEG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran lampiran maksimal 2MB.',
        ]);

        $namaBukti = null;
        if ($request->hasFile('bukti')) {
            $uploadDir = public_path('uploads/izin');
            File::ensureDirectoryExists($uploadDir, 0755, true);

            $file = $request->file('bukti');
            $namaBukti = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $namaBukti);
        }

        Izin::create([
            'user_id' => Auth::id(),
            'jenis_izin' => $request->jenis_izin,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'keterangan' => $request->keterangan,
            'bukti' => $namaBukti,
            'status' => 'menunggu',
        ]);

        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil dikirim.');
    }

    /**
     * Memperbarui status persetujuan pengajuan izin (khusus Admin).
     */
    public function updateStatus(Request $request, $id)
    {
        if (Auth::user()->jabatan !== 'Admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:255',
        ], [
            'status.required' => 'Status keputusan wajib dipilih.',
            'status.in' => 'Status keputusan tidak valid.',
            'catatan_admin.max' => 'Catatan admin maksimal 255 karakter.',
        ]);

        $izin = Izin::findOrFail($id);
        $izin->status = $request->status;
        $izin->catatan_admin = $request->catatan_admin;
        $izin->save();

        if ($izin->status === 'disetujui') {
            $keteranganPresensi = $izin->jenis_izin . ' - ' . $izin->keterangan;

            foreach (CarbonPeriod::create($izin->tanggal_mulai, $izin->tanggal_selesai) as $tanggal) {
                Presensi::updateOrCreate(
                    [
                        'user_id' => $izin->user_id,
                        'tanggal' => $tanggal->toDateString(),
                    ],
                    [
                        'status' => 'Izin',
                        'keterangan' => $keteranganPresensi,
                    ]
                );
            }
        }

        $referer = (string) $request->headers->get('referer', '');
        if ($request->input('redirect_to') === 'dashboard' || str_contains($referer, '/dashboard')) {
            return $referer !== ''
                ? redirect()->back()->with('success', 'Status pengajuan izin berhasil diperbarui.')
                : redirect()->route('dashboard')->with('success', 'Status pengajuan izin berhasil diperbarui.');
        }

        return redirect()->route('izin.index')->with('success', 'Status pengajuan izin berhasil diperbarui.');
    }

    /**
     * Menghapus pengajuan izin beserta berkas lampiran jika ada.
     */
    public function destroy($id)
    {
        $izin = Izin::findOrFail($id);

        $isAdmin = Auth::user()->jabatan === 'Admin';
        $isOwnerPending = $izin->user_id === Auth::id() && $izin->status === 'menunggu';

        if (! $isAdmin && ! $isOwnerPending) {
            abort(403);
        }

        if ($izin->bukti) {
            $filePath = public_path('uploads/izin/' . $izin->bukti);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $izin->delete();

        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil dihapus.');
    }
}
