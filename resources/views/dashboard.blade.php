@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="app-page-header">
        <div class="app-page-heading">
            <span class="app-page-header-icon mr-3"><i class="fas fa-tachometer-alt"></i></span>
            <div>
                <h1 class="app-page-title">{{ $title }}</h1>
                <small class="app-page-subtitle">Ringkasan aktivitas dan kinerja tim Anda.</small>
            </div>
        </div>
    </div>

    @push('styles')
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
    @include('dashboard.filter_styles')
    @endpush

    @php
        $namaBulanAktif = $bulan === 'semua' ? 'Semua Bulan' : ($daftarBulan[(int) $bulan] ?? 'Semua Bulan');
        $namaKaryawanAktif = 'Semua Karyawan';
        if (auth()->user()->jabatan === 'Admin' && !empty($userId)) {
            $karyawanTerpilih = collect($daftarKaryawan)->firstWhere('id', (int) $userId);
            $namaKaryawanAktif = $karyawanTerpilih ? $karyawanTerpilih->nama : 'Karyawan Terpilih';
        }
    @endphp

    <div class="card dashboard-filter-card shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-3" style="gap: .75rem;">
                <div>
                    <h6 class="mb-1 font-weight-bold text-gray-800"><i class="fas fa-filter mr-2" style="color:#0d9488;"></i>Filter &amp; Ekspor Laporan Dashboard</h6>
                    <div class="dashboard-filter-active">Filter Aktif: <strong>Tahun {{ $tahun }}</strong> • <strong>{{ $namaBulanAktif }}</strong>@if(auth()->user()->jabatan === 'Admin') • <strong>{{ $namaKaryawanAktif }}</strong>@endif</div>
                </div>
                @php
                    $exportQueryParams = array_filter([
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'user_id' => !empty($userId) ? $userId : null,
                    ], fn ($v) => $v !== null && $v !== '');
                @endphp
                <div class="d-flex flex-wrap" style="gap: .5rem;">
                    <a id="btnExportExcel"
                       href="{{ route('dashboard.export.excel', $exportQueryParams) }}"
                       class="btn btn-sm font-weight-bold px-3 py-2"
                       style="background-color: #10b981; border-color: #10b981; color: #ffffff; border-radius: 8px;">
                        <i class="fas fa-file-excel mr-1"></i> Unduh Excel
                    </a>
                    <a id="btnExportPdf"
                       href="{{ route('dashboard.export.pdf', $exportQueryParams) }}"
                       target="_blank"
                       class="btn btn-sm font-weight-bold px-3 py-2"
                       style="background-color: #ff6b4a; border-color: #ff6b4a; color: #ffffff; border-radius: 8px;">
                        <i class="fas fa-file-pdf mr-1"></i> Unduh PDF
                    </a>
                </div>
            </div>

            <form method="GET" action="{{ route('dashboard') }}">
                <div class="row align-items-end">
                    <div class="col-sm-6 col-lg-3 mb-3 mb-lg-0">
                        <label for="filterBulan" class="form-label-sm">Periode Bulan</label>
                        <select name="bulan" id="filterBulan" class="form-control">
                            <option value="semua" {{ $bulan === 'semua' ? 'selected' : '' }}>Semua Bulan</option>
                            @foreach($daftarBulan as $num => $nama)
                                <option value="{{ $num }}" {{ (string) $bulan === (string) $num ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2 mb-3 mb-lg-0">
                        <label for="filterTahun" class="form-label-sm">Tahun</label>
                        <select name="tahun" id="filterTahun" class="form-control">
                            @foreach($daftarTahun as $th)
                                <option value="{{ $th }}" {{ (int) $tahun === (int) $th ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if(auth()->user()->jabatan === 'Admin')
                    <div class="col-sm-6 col-lg-4 mb-3 mb-lg-0">
                        <label for="filterKaryawan" class="form-label-sm">Karyawan</label>
                        <select name="user_id" id="filterKaryawan" class="form-control">
                            <option value="">Semua Karyawan</option>
                            @foreach($daftarKaryawan as $karyawan)
                                <option value="{{ $karyawan->id }}" {{ (string) $userId === (string) $karyawan->id ? 'selected' : '' }}>{{ $karyawan->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-sm-6 col-lg-3 mb-0">
                        <div class="d-flex" style="gap:.5rem;">
                            <button type="submit" class="btn dashboard-filter-btn flex-fill"><i class="fas fa-filter mr-1"></i>Terapkan</button>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary dashboard-filter-reset flex-fill">Reset</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('sbadmin2/vendor/chart.js/Chart.min.js') }}"></script>

    @if (auth()->user()->jabatan == 'Admin')
        @include('dashboard.admin')
    @elseif (auth()->user()->jabatan == 'Karyawan')
        @include('dashboard.karyawan')
    @endif

    @php
        $dashboardSharedData = [
            'rekapHadirBulanan' => $rekapHadirBulanan,
            'rekapTerlambatBulanan' => $rekapTerlambatBulanan,
            'rekapIzinBulanan' => $rekapIzinBulanan,
            'labelBulan' => $labelBulan,
            'tugasSelesaiBulanan' => $tugasSelesaiBulanan,
            'tugasBelumSelesaiBulanan' => $tugasBelumSelesaiBulanan,
            'totalLogbookTerisi' => (int) $totalLogbookTerisi,
            'belumIsiLogbook' => (int) $belumIsiLogbook,
            'exportExcelUrl' => route('dashboard.export.excel'),
            'exportPdfUrl' => route('dashboard.export.pdf'),
        ];
    @endphp
    <script>
        window.dashboardSharedData = @json($dashboardSharedData);
    </script>
    <script src="{{ asset('js/dashboard-shared.js') }}"></script>
</div>
@endsection