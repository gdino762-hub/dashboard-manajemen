<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index(){
        $data = [
            'title' => 'Profile',
            'menuProfile' => 'active',
            'user' => Auth::user(),
        ];

        return view('profile.index', $data);
    }


    public function update(Request $request){
        $user = User::findOrFail(Auth::id());

        $request->validate([
            'nama' => 'required|string|max:225',
            'email' => 'required|email|unique:users,email,'. $user->id,
            'password' => 'nullable|min:8',
        ], [
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan. Coba lagi',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        $user->nama = $request->nama;
        $user->email = $request->email;

        if($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile.index')->with('success', 'Data profile berhasil diperbarui');
    }
}
