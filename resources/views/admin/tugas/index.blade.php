@extends('layouts/app')
@section('content')
<div class="container-fluid">

@push('styles')
<link rel="stylesheet" href="{{ asset('css/data-tugas.css') }}">
@endpush

@php
    $totalTugas = $tugas->count();
    $tugasProses = $tugas->where('status', 'proses')->count();
    $tugasSelesai = $tugas->where('status', 'selesai')->count();
    $tugasMendesak = $tugas->where('status', 'proses')->where('tanggal_selesai', '<=', now()->addDays(2)->toDateString())->count();
    $deadlineTerdekat = $tugas->where('status', 'proses')->sortBy('tanggal_selesai')->take(4);
@endphp

<div class="app-page-header mb-4">
    <div class="app-page-heading">
        <span class="app-page-header-icon mr-3"><i class="fas fa-tasks"></i></span>
        <div>
            <h1 class="app-page-title">{{ $title }}</h1>
            <small class="app-page-subtitle">Atur pembagian tugas karyawan, pantau tenggat waktu, dan unduh laporan pekerjaan.</small>
        </div>
    </div>

    <div class="d-flex flex-wrap">
        <a href="{{ route('tugasCreate') }}" class="tugas-btn tugas-btn-primary mr-2 mb-2">
            <i class="fas fa-plus"></i>
            Tambah Data
        </a>
        <a href="{{ route('tugasExcel') }}" class="tugas-btn tugas-btn-excel mr-2 mb-2">
            <i class="fas fa-file-excel"></i>
            Excel
        </a>
        <a href="{{ route('tugasPdf') }}" class="tugas-btn tugas-btn-pdf mb-2" target="___blank">
            <i class="fas fa-file-pdf"></i>
            PDF
        </a>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="kpi-card kpi-teal p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Total Tugas</div>
                    <div class="kpi-value">{{ $totalTugas }}</div>
                </div>
                <div class="kpi-icon teal">
                    <i class="fas fa-clipboard-list"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="kpi-card kpi-amber p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Sedang Dikerjakan</div>
                    <div class="kpi-value">{{ $tugasProses }}</div>
                </div>
                <div class="kpi-icon amber">
                    <i class="fas fa-spinner"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="kpi-card kpi-emerald p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Tugas Selesai</div>
                    <div class="kpi-value">{{ $tugasSelesai }}</div>
                </div>
                <div class="kpi-icon emerald">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="kpi-card kpi-rose p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">Tenggat Mendesak / Lewat</div>
                    <div class="kpi-value">{{ $tugasMendesak }}</div>
                </div>
                <div class="kpi-icon rose">
                    <i class="fas fa-bell"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card tugas-card mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 tugas-table" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th class="sticky-col-name">Nama Karyawan</th>
                        <th>Tugas</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>
                            <i class="fas fa-cog"></i>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tugas as $item)
                        @php
                            $avatarStyles = [
                                ['background-color' => '#ccfbf1', 'color' => '#0f766e'],
                                ['background-color' => '#d1fae5', 'color' => '#047857'],
                                ['background-color' => '#fef3c7', 'color' => '#b45309'],
                                ['background-color' => '#ffe3dc', 'color' => '#c2410c'],
                                ['background-color' => '#f0fdfa', 'color' => '#0d9488'],
                            ];
                            $avatarStyle = $avatarStyles[$loop->index % 5];
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td class="sticky-col-name">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="tugas-avatar mr-2" style="background-color: {{ $avatarStyle['background-color'] }}; color: {{ $avatarStyle['color'] }};">
                                        {{ strtoupper(substr($item->user->nama, 0, 2)) }}
                                    </div>
                                    <span class="tugas-name">{{ $item->user->nama }}</span>
                                </div>
                            </td>

                            <td>
                                <div class="tugas-text">{{ $item->tugas }}</div>
                                @if ($item->status == 'selesai')
                                    <span class="soft-pill pill-done">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Selesai
                                    </span>
                                @else
                                    <span class="soft-pill pill-progress">
                                        <i class="fas fa-spinner mr-1"></i>
                                        Proses
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <span class="soft-pill pill-start">
                                    <i class="far fa-calendar-alt mr-1"></i>
                                    {{ $item->tanggal_mulai }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if ($item->status == 'selesai')
                                    <span class="soft-pill pill-finish">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        {{ $item->tanggal_selesai }}
                                    </span>
                                @elseif ($item->tanggal_selesai < now()->toDateString())
                                    <span class="soft-pill pill-late">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        {{ $item->tanggal_selesai }}
                                    </span>
                                @else
                                    <span class="soft-pill pill-planned">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        {{ $item->tanggal_selesai }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="tugas-actions">
                                    <button class="tugas-action show" data-toggle="modal" data-target="#modalTugasShow{{ $item->id }}" title="Lihat detail {{ $item->tugas }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="{{ route('tugasEdit', $item->id) }}" class="tugas-action edit" title="Edit {{ $item->tugas }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="tugas-action destroy" data-toggle="modal" data-target="#modalTugasDestroy{{ $item->id }}" title="Hapus {{ $item->tugas }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                @include('admin/tugas/modal')
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mb-3">
    <h6 class="m-0 font-weight-bold text-gray-800">Prioritas Tenggat Terdekat</h6>
    <span class="text-muted small">Maksimal 4 tugas proses dengan tenggat paling dekat.</span>
</div>

<div class="row">
    @forelse ($deadlineTerdekat as $item)
        @php
            $tenggat = now()->parse($item->tanggal_selesai)->startOfDay();
            $sisaHari = now()->startOfDay()->diffInDays($tenggat, false);
        @endphp
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="deadline-item {{ $sisaHari < 0 ? 'deadline-late' : ($sisaHari <= 1 ? 'deadline-soon' : 'deadline-planned') }}">
                <div class="deadline-name">
                    <i class="fas fa-user mr-1"></i>
                    {{ $item->user->nama }}
                </div>
                <div class="deadline-task">{{ Str::limit($item->tugas, 46) }}</div>
                @if ($sisaHari < 0)
                    <span class="soft-pill pill-late">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Lewat {{ abs($sisaHari) }} hari
                    </span>
                @elseif ($sisaHari <= 1)
                    <span class="soft-pill pill-progress">
                        <i class="fas fa-clock mr-1"></i>
                        {{ $sisaHari == 0 ? 'Tenggat hari ini' : 'Tenggat besok' }}
                    </span>
                @else
                    <span class="soft-pill pill-start">
                        <i class="far fa-calendar-alt mr-1"></i>
                        {{ $sisaHari }} hari lagi
                    </span>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="deadline-empty">
                <i class="fas fa-check-circle mr-1"></i>
                Semua tugas sudah selesai. Tidak ada tenggat yang perlu dipantau.
            </div>
        </div>
    @endforelse
</div>
</div>
@endsection
