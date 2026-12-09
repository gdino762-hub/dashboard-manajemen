<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(){
        return view('auth/login');
    }
    public function loginProses(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required|min:8',
        ],[
            'email.required' => 'email tidak boleh kosong',
            'password.required' => 'password tidak boleh kosong',
            'password.min' => 'password minimal 8 karakter',
        ]);

        $data = array(
            'email' => $request->email,
            'password' => $request->password,
        );
        if(Auth::attempt($data)){
            return redirect()->route('dashboard')->with('success', 'Anda berhasil Login');
        } else{
            return redirect()->back()->with('error', 'Email atau Password salah');
        }
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('login')->with('success', 'Anda berhasil Logout');
    }

    public function register(){
        $data = [
            'title' => 'Registrasi',
        ];
        return view('auth.register', $data);
    }

    public function registerProses(Request $request){
        $request->validate([
            'nama' => 'required|string|max:225',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'nama.required' => 'Nama tidak boleh kosong',
            'email.required' => 'Email Harus Diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email Sudah terdaftar, silahkan gunakan email yang lain',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'jabatan' => 'Karyawan',
            'password' => Hash::make($request->password),
            'is_tugas' => false,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silahkan login dengan akun yang sudah ada');
    }
}
