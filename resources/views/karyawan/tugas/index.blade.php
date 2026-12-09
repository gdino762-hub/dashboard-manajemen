@extends('layouts/app')
@section('content')
<div class="container-fluid">
    @push('styles')
    <link href="{{ asset('css/karyawan-tugas.css') }}" rel="stylesheet">
        @include('karyawan.tugas.styles')
    @endpush

    <div class="kt-page">
        <div class="app-page-header">
            <div class="app-page-heading">
                <span class="app-page-header-icon mr-3"><i class="fas fa-tasks"></i></span>
                <div>
                    <h1 class="app-page-title">{{ $title }}</h1>
                    <small class="app-page-subtitle">Ringkasan tugas dan jadwal penyelesaian Anda.</small>
                </div>
            </div>

            @if (auth()->user()->is_tugas == true)
                <a href="{{ route('tugasPdf') }}" class="kt-pdf-btn" target="_blank">
                    <i class="fas fa-file-pdf"></i>
                    Unduh / Cetak PDF
                </a>
            @endif
        </div>

        @if (auth()->user()->is_tugas == true)
            @php
                $tugasStatus = $tugas->status ?? 'proses';
                $isSelesai = $tugasStatus == 'selesai';
                $today = \Carbon\Carbon::today();
                $deadline = \Carbon\Carbon::parse($tugas->tanggal_selesai)->startOfDay();
                $sisaHari = (int) $today->diffInDays($deadline, false);
            @endphp

            <div class="kt-card tugas-main-card">
                <div class="kt-top-meta">
                    <span class="kt-badge kt-badge-active">
                        <i class="fas {{ $isSelesai ? 'fa-check-circle' : 'fa-circle' }}" style="font-size: 0.65rem;"></i>
                        {{ $isSelesai ? 'Tugas Selesai' : 'Tugas Aktif' }}
                    </span>

                    @if ($isSelesai)
                        <span class="kt-badge kt-deadline-badge">Pekerjaan Rampung</span>
                    @elseif ($sisaHari > 0)
                        <span class="kt-badge kt-deadline-badge">Sisa {{ $sisaHari }} hari lagi</span>
                    @elseif ($sisaHari === 0)
                        <span class="kt-badge kt-deadline-badge">Tenggat hari ini</span>
                    @else
                        <span class="kt-badge kt-deadline-badge">Terlambat {{ abs($sisaHari) }} hari</span>
                    @endif
                </div>

                <div class="kt-task-box tugas-highlight-box">
                    <div class="kt-section-label">TUGAS YANG DIBERIKAN</div>
                    <p class="kt-task-text">{{ $tugas->tugas }}</p>
                </div>

                <div class="kt-info-grid">
                    <div class="kt-info-item kt-info-item--start">
                        <div class="kt-info-head">
                            <i class="far fa-calendar-alt kt-info-icon kt-info-icon--start"></i>
                            <div class="kt-info-label">Tanggal Mulai</div>
                        </div>
                        <div class="kt-info-value">{{ $tugas->tanggal_mulai }}</div>
                    </div>

                    <div class="kt-info-item kt-info-item--deadline">
                        <div class="kt-info-head">
                            <i class="far fa-calendar-check kt-info-icon kt-info-icon--deadline"></i>
                            <div class="kt-info-label">Tenggat Selesai</div>
                        </div>
                        <div class="kt-info-value">{{ $tugas->tanggal_selesai }}</div>
                    </div>

                    <div class="kt-info-item kt-info-item--penerima">
                        <div class="kt-info-head">
                            <i class="far fa-user kt-info-icon kt-info-icon--penerima"></i>
                            <div class="kt-info-label">Nama Penerima</div>
                        </div>
                        <div class="kt-info-value">{{ $tugas->user->nama }}</div>
                    </div>

                    <div class="kt-info-item kt-info-item--email">
                        <div class="kt-info-head">
                            <i class="far fa-envelope kt-info-icon kt-info-icon--email"></i>
                            <div class="kt-info-label">Email</div>
                        </div>
                        <div class="kt-info-value">{{ $tugas->user->email }}</div>
                    </div>
                </div>
            </div>
        @else
            <div class="kt-empty">
                <div class="kt-empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <span class="kt-badge kt-badge-neutral">Belum Ditugaskan</span>
                <h2 class="kt-empty-title">Belum Ada Tugas Aktif</h2>
                <p class="kt-empty-desc">
                    Penugasan baru dari Admin akan otomatis muncul di halaman ini.
                </p>
                <a href="{{ route('dashboard') }}" class="tugas-empty-btn">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
