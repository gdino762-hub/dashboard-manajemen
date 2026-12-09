@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="app-page-header">
        <div class="app-page-heading">
            <span class="app-page-header-icon mr-3"><i class="fas fa-edit"></i></span>
            <div>
                <h1 class="app-page-title">{{ $title }}</h1>
                <small class="app-page-subtitle">Perbarui detail penugasan karyawan.</small>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-warning">
            <a href="{{ route('tugas') }}" class="btn btn-sm btn-success">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('tugasUpdate', $tugas->id) }}" method="post">
                @csrf

                <div class="row mb-2">
                    <div class="col-xl-12 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Nama
                        </label>
                        <input type="text" value="{{ $tugas->user->nama }}" class="form-control" disabled>
                    </div>
                </div>


                <!-- Baris 1: Nama & Email -->
                <div class="row mb-2">
                    <div class="col-xl-12 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Tugas
                        </label>
                        <textarea name="tugas" rows="5" class="form-control @error('tugas') is-invalid @enderror">{{ $tugas->tugas }}</textarea>
                        @error('tugas')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-xl-6 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Tanggal Mulai
                        </label>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ $tugas->tanggal_mulai }}">
                        @error('tanggal_mulai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-xl-6 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Tanggal Selesai
                        </label>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ $tugas->tanggal_selesai }}">
                        @error('tanggal_selesai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit mr-1"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection