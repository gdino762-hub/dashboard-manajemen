<?php

namespace App\Http\Controllers;

use App\Models\Sop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SopController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Panduan & SOP Kerja',
            'sop' => Sop::orderByDesc('is_penting')->orderByDesc('created_at')->get(),
        );

        return view('sop.index', $data);
    }

    public function store(Request $request)
    {
        if (Auth::user()->jabatan != 'Admin') {
            abort(403);
        }

        $request->validate([
            'judul' => 'required|max:255',
            'kategori' => 'required|in:Aturan Tugas,Standar Pelaporan,Tata Tertib',
            'isi' => 'required',
        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'judul.max' => 'Judul maksimal 255 karakter',
            'kategori.required' => 'Kategori harus dipilih',
            'kategori.in' => 'Kategori tidak valid',
            'isi.required' => 'Isi panduan tidak boleh kosong',
        ]);

        Sop::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'isi' => $request->isi,
            'is_penting' => $request->boolean('is_penting'),
        ]);

        return redirect()->route('sop.index')->with('success', 'Data SOP berhasil disimpan');
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->jabatan != 'Admin') {
            abort(403);
        }

        $request->validate([
            'judul' => 'required|max:255',
            'kategori' => 'required|in:Aturan Tugas,Standar Pelaporan,Tata Tertib',
            'isi' => 'required',
        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'judul.max' => 'Judul maksimal 255 karakter',
            'kategori.required' => 'Kategori harus dipilih',
            'kategori.in' => 'Kategori tidak valid',
            'isi.required' => 'Isi panduan tidak boleh kosong',
        ]);

        $sop = Sop::findOrFail($id);
        $sop->judul = $request->judul;
        $sop->kategori = $request->kategori;
        $sop->isi = $request->isi;
        $sop->is_penting = $request->boolean('is_penting');
        $sop->save();

        return redirect()->route('sop.index')->with('success', 'Data SOP berhasil diubah');
    }

    public function destroy($id)
    {
        if (Auth::user()->jabatan != 'Admin') {
            abort(403);
        }

        $sop = Sop::findOrFail($id);
        $sop->delete();

        return redirect()->route('sop.index')->with('success', 'Data SOP berhasil dihapus');
    }
}
