@extends('layouts.app')

@section('content')
@push('styles')
    @include('logbook.styles')
@endpush

<div class="container-fluid">
    <div class="app-page-header">
        <div class="app-page-heading">
            <span class="app-page-header-icon mr-3"><i class="fas fa-book"></i></span>
            <div>
                <h1 class="app-page-title">Logbook Aktivitas Harian</h1>
                <small class="app-page-subtitle">Catat ringkasan pekerjaan hari ini sebelum melakukan presensi pulang.</small>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (Auth::user()->jabatan === 'Admin')
        {{-- Tampilan Pantauan Admin --}}
        <div class="lb-card shadow-sm">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 10px;">
                <h6 class="font-weight-bold mb-0" style="color: #0f766e;">Rekap Logbook Karyawan</h6>
                <form action="{{ route('logbook.index') }}" method="GET" class="d-flex align-items-center" style="gap: 8px;">
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ $tanggalFilter }}">
                    <button type="submit" class="btn lb-btn-teal btn-sm">Filter</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table lb-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px; text-align: center;">NO</th>
                            <th class="sticky-col-name">KARYAWAN</th>
                            <th>KEGIATAN DIKERJAKAN</th>
                            <th>KENDALA</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logbooks as $item)
                            <tr>
                                <td style="text-align: center;">{{ $loop->iteration }}</td>
                                <td class="sticky-col-name" style="white-space: nowrap; font-weight: 600;">{{ $item->user->nama ?? '-' }}</td>
                                <td>{!! nl2br(e($item->kegiatan)) !!}</td>
                                <td>{{ $item->kendala ?: '-' }}</td>
                                <td style="white-space: nowrap;">
                                    <span class="{{ $item->status_progres === 'Selesai' ? 'lb-badge-selesai' : 'lb-badge-lanjut' }}">
                                        {{ $item->status_progres }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada catatan logbook pada tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Form Logbook Hari Ini (Karyawan) --}}
        <div class="lb-card shadow-sm mb-4" style="border-top: 4px solid #0d9488;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="font-weight-bold mb-0" style="color: #0f766e;">
                    Catatan Kerja Hari Ini ({{ \Carbon\Carbon::now()->translatedFormat('d M Y') }})
                </h6>
                @if ($logbookHariIni)
                    <span class="lb-badge-selesai"><i class="fas fa-check mr-1"></i> Sudah Diisi (Bisa Absen Pulang)</span>
                @else
                    <span class="lb-badge-lanjut"><i class="fas fa-clock mr-1"></i> Wajib Diisi Sebelum Pulang</span>
                @endif
            </div>

            <form action="{{ route('logbook.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="font-weight-bold">Ringkasan Pekerjaan Hari Ini</label>
                    <textarea name="kegiatan" rows="3" class="form-control" placeholder="Tuliskan apa saja yang sudah dikerjakan hari ini..." required>{{ old('kegiatan', $logbookHariIni->kegiatan ?? '') }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-8 form-group">
                        <label class="font-weight-bold">Kendala / Hambatan (Opsional)</label>
                        <input type="text" name="kendala" class="form-control" placeholder="Kosongkan jika tidak ada kendala" value="{{ old('kendala', $logbookHariIni->kendala ?? '') }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="font-weight-bold">Status Progres</label>
                        <select name="status_progres" class="form-control">
                            <option value="Selesai" {{ ($logbookHariIni->status_progres ?? '') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Berlanjut" {{ ($logbookHariIni->status_progres ?? '') === 'Berlanjut' ? 'selected' : '' }}>Berlanjut Besok</option>
                        </select>
                    </div>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn lb-btn-teal">
                        <i class="fas fa-save mr-1"></i> {{ $logbookHariIni ? 'Perbarui Logbook' : 'Simpan Logbook' }}
                    </button>
                </div>
            </form>
        </div>

        {{-- Riwayat Logbook Pribadi --}}
        <div class="lb-card shadow-sm">
            <h6 class="font-weight-bold mb-3" style="color: #0f766e;">Riwayat Logbook Saya</h6>
            <div class="table-responsive">
                <table class="table lb-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px; text-align: center;">NO</th>
                            <th>TANGGAL</th>
                            <th>KEGIATAN</th>
                            <th>KENDALA</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatLogbook as $item)
                            <tr>
                                <td style="text-align: center;">{{ $loop->iteration }}</td>
                                <td style="white-space: nowrap;">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>{!! nl2br(e($item->kegiatan)) !!}</td>
                                <td>{{ $item->kendala ?: '-' }}</td>
                                <td style="white-space: nowrap;">
                                    <span class="{{ $item->status_progres === 'Selesai' ? 'lb-badge-selesai' : 'lb-badge-lanjut' }}">
                                        {{ $item->status_progres }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat logbook.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection