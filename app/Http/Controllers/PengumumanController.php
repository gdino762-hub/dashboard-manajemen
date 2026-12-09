<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $kategoriAktif = $request->kategori;

        $query = Pengumuman::with('user')
            ->orderByDesc('is_penting')
            ->latest();

        if ($kategoriAktif && $kategoriAktif !== 'Semua') {
            $query->where('kategori', $kategoriAktif);
        }

        $pengumumans = $query->get();

        $totalPengumuman = Pengumuman::count();
        $totalPenting = Pengumuman::where('is_penting', true)->count();
        $totalRapat = Pengumuman::where('kategori', 'Rapat')->count();

        $title = 'Pengumuman Tim';

        return view('pengumuman.index', compact(
            'pengumumans',
            'kategoriAktif',
            'title',
            'totalPengumuman',
            'totalPenting',
            'totalRapat'
        ));
    }

    public function store(Request $request)
    {
        if (Auth::user()->jabatan !== 'Admin') {
            abort(403);
        }

        $request->validate([
            'judul'    => 'required|string|max:150',
            'kategori' => 'required|in:Rapat,Info Libur,Tenggat Proyek,Umum',
            'isi'      => 'required|string',
        ], [
            'judul.required'    => 'Judul pengumuman wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'isi.required'      => 'Isi pengumuman tidak boleh kosong.',
        ]);

        Pengumuman::create([
            'user_id'    => Auth::id(),
            'judul'      => $request->judul,
            'kategori'   => $request->kategori,
            'isi'        => $request->isi,
            'is_penting' => $request->has('is_penting'),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->jabatan !== 'Admin') {
            abort(403);
        }

        $request->validate([
            'judul'    => 'required|string|max:150',
            'kategori' => 'required|in:Rapat,Info Libur,Tenggat Proyek,Umum',
            'isi'      => 'required|string',
        ], [
            'judul.required'    => 'Judul pengumuman wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'isi.required'      => 'Isi pengumuman tidak boleh kosong.',
        ]);

        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->update([
            'judul'      => $request->judul,
            'kategori'   => $request->kategori,
            'isi'        => $request->isi,
            'is_penting' => $request->has('is_penting'),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (Auth::user()->jabatan !== 'Admin') {
            abort(403);
        }

        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->delete();

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}