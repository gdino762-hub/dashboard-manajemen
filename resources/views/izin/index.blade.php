@extends('layouts.app')

@push('styles')
    @include('izin.styles')
@endpush

@section('content')
<div class="container-fluid">
    <div class="app-page-header">
        <div class="app-page-heading">
            <span class="app-page-header-icon mr-3"><i class="fas fa-calendar-minus"></i></span>
            <div>
                <h1 class="app-page-title">{{ $title }}</h1>
                <small class="app-page-subtitle">Ajukan izin dan pantau status persetujuan pengajuan Anda.</small>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show izin-alert" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger izin-alert" role="alert">
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card izin-stat-card izin-stat-card--total h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="izin-stat-label">Total Pengajuan</div>
                            <div class="izin-stat-value">{{ $izin->count() }}</div>
                        </div>
                        <div class="izin-stat-icon izin-stat-icon--total">
                            <i class="fas fa-calendar"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card izin-stat-card izin-stat-card--menunggu h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="izin-stat-label">Menunggu</div>
                            <div class="izin-stat-value">{{ $izin->where('status', 'menunggu')->count() }}</div>
                        </div>
                        <div class="izin-stat-icon izin-stat-icon--menunggu">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card izin-stat-card izin-stat-card--disetujui h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="izin-stat-label">Disetujui</div>
                            <div class="izin-stat-value">{{ $izin->where('status', 'disetujui')->count() }}</div>
                        </div>
                        <div class="izin-stat-icon izin-stat-icon--disetujui">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card izin-stat-card izin-stat-card--ditolak h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="izin-stat-label">Ditolak</div>
                            <div class="izin-stat-value">{{ $izin->where('status', 'ditolak')->count() }}</div>
                        </div>
                        <div class="izin-stat-icon izin-stat-icon--ditolak">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (Auth::user()->jabatan === 'Karyawan')
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card izin-panel izin-form-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold izin-panel-title d-flex align-items-center flex-wrap">
                            <span class="izin-header-icon"><i class="fas fa-paper-plane"></i></span>
                            <span>Form Pengajuan Izin</span>
                        </h6>
                        <p class="izin-panel-subtitle mb-0 mt-2">Lengkapi detail izin di bawah ini</p>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('izin.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row izin-form-grid">
                                <div class="col-md-4 form-group mb-3">
                                    <label for="jenis_izin" class="izin-label">Jenis Izin</label>
                                    <select name="jenis_izin" id="jenis_izin" class="izin-input" required>
                                        <option value="Sakit" {{ old('jenis_izin') === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                        <option value="Izin" {{ old('jenis_izin') === 'Izin' ? 'selected' : '' }}>Izin</option>
                                        <option value="Cuti" {{ old('jenis_izin') === 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                    </select>
                                </div>

                                <div class="col-md-4 form-group mb-3">
                                    <label for="tanggal_mulai" class="izin-label">Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="izin-input" value="{{ old('tanggal_mulai') }}" required>
                                </div>

                                <div class="col-md-4 form-group mb-3">
                                    <label for="tanggal_selesai" class="izin-label">Tanggal Selesai</label>
                                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="izin-input" value="{{ old('tanggal_selesai') }}" required>
                                </div>
                            </div>

                            <div class="row izin-form-grid align-items-end">
                                <div class="col-md-7 form-group mb-3 mb-md-0">
                                    <label for="keterangan" class="izin-label">Alasan / Keterangan</label>
                                    <textarea name="keterangan" id="keterangan" rows="2" class="izin-input" placeholder="Tuliskan alasan pengajuan izin..." required>{{ old('keterangan') }}</textarea>
                                </div>

                                <div class="col-md-5 form-group mb-0">
                                    <label for="bukti" class="izin-label">Lampiran Bukti (Opsional)</label>
                                    <div class="izin-upload-box">
                                        <i class="fas fa-paperclip izin-upload-icon mr-2"></i>
                                        <input type="file" name="bukti" id="bukti" class="izin-file-input" accept=".jpg,.jpeg,.png,.pdf">
                                        <small class="izin-file-hint">JPG, PNG, atau PDF (maks. 2MB).</small>
                                    </div>
                                </div>
                            </div>

                            <div class="izin-form-actions d-flex justify-content-end">
                                <button type="submit" class="izin-btn-submit">
                                    <i class="fas fa-paper-plane mr-2"></i>Kirim Pengajuan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card izin-panel">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold izin-panel-title d-flex align-items-center flex-wrap">
                            <span class="izin-header-icon"><i class="fas fa-history"></i></span>
                            <span>Riwayat Pengajuan Saya</span>
                            <span class="izin-count-badge">{{ $izin->count() }} Data</span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive izin-table-wrap">
                            <table class="table izin-table izin-table--karyawan mb-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Jenis</th>
                                        <th>Tanggal</th>
                                        <th>Keterangan &amp; Bukti</th>
                                        <th>Status &amp; Catatan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($izin as $item)
                                        <tr class="izin-row izin-row--{{ $item->status === 'menunggu' ? 'menunggu' : ($item->status === 'disetujui' ? 'disetujui' : 'ditolak') }}">
                                            <td><span class="izin-num">{{ $loop->iteration }}</span></td>
                                            <td>
                                                <span class="izin-jenis-badge izin-jenis-badge--{{ strtolower($item->jenis_izin) }}">
                                                    @if ($item->jenis_izin === 'Sakit')
                                                        <i class="fas fa-briefcase-medical mr-1"></i>
                                                    @elseif ($item->jenis_izin === 'Izin')
                                                        <i class="fas fa-info-circle mr-1"></i>
                                                    @else
                                                        <i class="fas fa-umbrella-beach mr-1"></i>
                                                    @endif
                                                    {{ $item->jenis_izin }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="izin-date-cell">
                                                    <i class="far fa-calendar-alt mr-1 izin-date-icon"></i>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}
                                                    @if ($item->tanggal_mulai !== $item->tanggal_selesai)
                                                        <span class="izin-date-range"> - {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y') }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div>{{ $item->keterangan }}</div>
                                                @if ($item->bukti)
                                                    <a href="{{ asset('uploads/izin/' . $item->bukti) }}" target="_blank" rel="noopener noreferrer" class="izin-bukti-link">
                                                        <i class="fas fa-paperclip mr-1"></i>Lihat Bukti
                                                    </a>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->status === 'menunggu')
                                                    <span class="izin-status-badge izin-status-badge--menunggu"><i class="fas fa-clock mr-1"></i>Menunggu</span>
                                                @elseif ($item->status === 'disetujui')
                                                    <span class="izin-status-badge izin-status-badge--disetujui"><i class="fas fa-check-circle mr-1"></i>Disetujui</span>
                                                @else
                                                    <span class="izin-status-badge izin-status-badge--ditolak"><i class="fas fa-times-circle mr-1"></i>Ditolak</span>
                                                @endif

                                                @if ($item->catatan_admin)
                                                    <small class="d-block izin-catatan mt-1">{{ $item->catatan_admin }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->status === 'menunggu')
                                                    <form action="{{ route('izin.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan izin ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="izin-btn-cancel"><i class="fas fa-times mr-1"></i>Batalkan</button>
                                                    </form>
                                                @else
                                                    <span class="izin-muted small">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6">
                                                <div class="izin-empty">
                                                    <span class="izin-empty-icon"><i class="fas fa-folder-open"></i></span>
                                                    <span class="izin-empty-title">Belum ada pengajuan izin</span>
                                                    <span class="izin-empty-text">Pengajuan izin Anda akan tampil di sini.</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card izin-panel mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold izin-panel-title d-flex align-items-center flex-wrap">
                    <span class="izin-header-icon"><i class="fas fa-clipboard-check"></i></span>
                    <span>Monitoring Semua Izin Karyawan</span>
                    <span class="izin-count-badge">{{ $izin->count() }} Data</span>
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive izin-table-wrap">
                    <table class="table izin-table izin-table--admin mb-0" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th class="sticky-col-name">Nama Karyawan</th>
                                <th>Jenis</th>
                                <th>Tanggal &amp; Durasi</th>
                                <th>Keterangan &amp; Bukti</th>
                                <th>Status &amp; Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($izin as $item)
                                @php
                                    $durasi = \Carbon\Carbon::parse($item->tanggal_mulai)->diffInDays(\Carbon\Carbon::parse($item->tanggal_selesai)) + 1;
                                @endphp
                                <tr class="izin-row izin-row--{{ $item->status === 'menunggu' ? 'menunggu' : ($item->status === 'disetujui' ? 'disetujui' : 'ditolak') }}">
                                    <td><span class="izin-num">{{ $loop->iteration }}</span></td>
                                    <td class="sticky-col-name">
                                        <div class="izin-person">
                                            <span class="izin-avatar">{{ strtoupper(substr($item->user->nama ?? 'U', 0, 1)) }}</span>
                                            <span class="izin-person-name">{{ $item->user->nama ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="izin-jenis-badge izin-jenis-badge--{{ strtolower($item->jenis_izin) }}">
                                            @if ($item->jenis_izin === 'Sakit')
                                                <i class="fas fa-briefcase-medical mr-1"></i>
                                            @elseif ($item->jenis_izin === 'Izin')
                                                <i class="fas fa-info-circle mr-1"></i>
                                            @else
                                                <i class="fas fa-umbrella-beach mr-1"></i>
                                            @endif
                                            {{ $item->jenis_izin }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="izin-date-cell">
                                            <i class="far fa-calendar-alt mr-1 izin-date-icon"></i>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}
                                            @if ($item->tanggal_mulai !== $item->tanggal_selesai)
                                                <span class="izin-date-range"> - {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y') }}</span>
                                            @endif
                                        </div>
                                        <span class="izin-durasi-badge">{{ $durasi }} hari</span>
                                    </td>
                                    <td>
                                        <div>{{ $item->keterangan }}</div>
                                        @if ($item->bukti)
                                            <a href="{{ asset('uploads/izin/' . $item->bukti) }}" target="_blank" rel="noopener noreferrer" class="izin-bukti-link">
                                                <i class="fas fa-paperclip mr-1"></i>Lihat Bukti
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status === 'menunggu')
                                            <span class="izin-status-badge izin-status-badge--menunggu"><i class="fas fa-clock mr-1"></i>Menunggu</span>
                                        @elseif ($item->status === 'disetujui')
                                            <span class="izin-status-badge izin-status-badge--disetujui"><i class="fas fa-check-circle mr-1"></i>Disetujui</span>
                                        @else
                                            <span class="izin-status-badge izin-status-badge--ditolak"><i class="fas fa-times-circle mr-1"></i>Ditolak</span>
                                        @endif

                                        @if ($item->catatan_admin)
                                            <small class="d-block izin-catatan mt-1">{{ $item->catatan_admin }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="izin-action-group">
                                            <button type="button" class="izin-btn-proses btn-sm" data-toggle="modal" data-target="#modalProses{{ $item->id }}">
                                                <i class="fas fa-tasks mr-1"></i>Proses
                                            </button>

                                            <form action="{{ route('izin.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data izin ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="izin-btn-cancel"><i class="fas fa-trash mr-1"></i>Hapus</button>
                                            </form>
                                        </div>

                                        <div class="modal fade" id="modalProses{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="modalProsesLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content izin-modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title izin-modal-title" id="modalProsesLabel{{ $item->id }}">Proses Pengajuan Izin</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="{{ route('izin.status', $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="modal-body text-left">
                                                            <p class="izin-modal-person mb-3">
                                                                <strong>{{ $item->user->nama ?? '-' }}</strong> &mdash; {{ $item->jenis_izin }} ({{ $durasi }} hari)
                                                            </p>
                                                            <div class="form-group">
                                                                <label for="status{{ $item->id }}" class="izin-label">Status Keputusan</label>
                                                                <select name="status" id="status{{ $item->id }}" class="izin-input" required>
                                                                    <option value="disetujui" {{ $item->status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                                                    <option value="ditolak" {{ $item->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group mb-0">
                                                                <label for="catatan_admin{{ $item->id }}" class="izin-label">Catatan Admin (Opsional)</label>
                                                                <input type="text" name="catatan_admin" id="catatan_admin{{ $item->id }}" class="izin-input" maxlength="255" value="{{ $item->catatan_admin }}" placeholder="Tambahkan catatan singkat...">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="izin-btn-cancel" data-dismiss="modal">Batal</button>
                                                            <button type="submit" class="izin-btn-proses btn-sm">Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
