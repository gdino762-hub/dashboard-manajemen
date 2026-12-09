@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="app-page-header">
        <div class="app-page-heading">
            <span class="app-page-header-icon mr-3"><i class="fas fa-edit"></i></span>
            <div>
                <h1 class="app-page-title">{{ $title }}</h1>
                <small class="app-page-subtitle">Perbarui data pengguna dan hak akses jabatan.</small>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-warning">
            <a href="{{ route('user') }}" class="btn btn-sm btn-success">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('userUpdate', $user->id) }}" method="post">
                @csrf

                <!-- Baris 1: Nama & Email -->
                <div class="row mb-2">
                    <div class="col-xl-6 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Nama
                        </label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ $user->nama }}" required>
                        @error('nama')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-xl-6 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Email
                        </label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $user->email }}" required>
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Baris 2: Jabatan (Full Width) -->
                <div class="row mb-2">
                    <div class="col-xl-12 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Jabatan
                        </label>
                        <select name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" required>
                            <option value="" selected disabled>-- Pilih Jabatan --</option>
                            <option value="Admin" {{ $user->jabatan == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Karyawan" {{ $user->jabatan == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                        </select>
                        @error('jabatan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Baris 3: Password & Password Konfirmasi (Bersebelahan) -->
                <div class="row mb-3">
                    <div class="col-xl-6 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Password
                        </label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-xl-6 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Password Konfirmasi
                        </label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit mr-2"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection