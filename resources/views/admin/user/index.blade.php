@extends('layouts.app')
@section('content')
<div class="container-fluid">
  <div class="app-page-header">
    <div class="app-page-heading">
      <span class="app-page-header-icon mr-3"><i class="fas fa-user"></i></span>
      <div>
        <h1 class="app-page-title">{{ $title }}</h1>
        <small class="app-page-subtitle">Kelola akun pengguna, hak akses jabatan, dan status penugasan karyawan.</small>
      </div>
    </div>
  </div>

  @push('styles')
  <link href="{{ asset('css/data-user.css') }}" rel="stylesheet">
  @endpush

  @php $avatarColors = ['avatar-blue', 'avatar-emerald', 'avatar-amber', 'avatar-coral', 'avatar-rose']; @endphp

  <div class="card border-0 shadow-sm mb-4 user-card user-table-card">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-0">
      <div class="mb-2 mb-sm-0">
        <a href="{{ route('userCreate') }}" class="btn btn-sm btn-primary">
          <i class="fas fa-plus mr-1"></i>
          Tambah Data
        </a>
      </div>
      <div>
        <a href="{{ route('userExcel') }}" class="btn btn-sm btn-outline-success mr-2">
          <i class="fas fa-file-excel mr-1"></i>
          Export Excel
        </a>
        <a href="{{ route('userPdf') }}" class="btn btn-sm btn-outline-danger" target="___blank">
          <i class="fas fa-file-pdf mr-1"></i>
          Export PDF
        </a>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 user-table" id="dataTable" width="100%" cellspacing="0">
          <thead>
            <tr class="text-center">
              <th>Nomor</th>
              <th class="sticky-col-name">Nama</th>
              <th>Email</th>
              <th>Jabatan</th>
              <th>Status</th>
              <th class="text-center" data-orderable="false" style="width: 1%; white-space: nowrap;">
                <i class="fas fa-cog"></i>
              </th>
            </tr>
          </thead>
          <tbody>
            @foreach ($user as $item)
            <tr>
              <td class="text-center">{{ $loop->iteration }}</td>
              <td class="sticky-col-name">
                <div class="user-identity">
                  <span class="user-avatar {{ $avatarColors[$loop->index % 5] }}">{{ strtoupper(substr($item->nama, 0, 2)) }}</span>
                  <span class="user-name">{{ $item->nama }}</span>
                </div>
              </td>
              <td>
                <span class="user-email">
                  <i class="fas fa-envelope mr-2 text-muted"></i>{{ $item->email }}
                </span>
              </td>
              <td class="text-center">
                @if ($item->jabatan=='Admin')
                  <span class="user-badge user-badge-admin">{{ $item->jabatan }}</span>
                @else
                  <span class="user-badge user-badge-karyawan">{{ $item->jabatan }}</span>
                @endif
              </td>
              <td class="text-center">
                @if ($item->is_tugas == false)
                  <span class="user-badge user-badge-pending">Belum ditugaskan</span>
                @else
                  <span class="user-badge user-badge-done">Sudah ditugaskan</span>
                @endif
              </td>
              <td class="text-center align-middle" style="white-space: nowrap;">
                <div class="d-inline-flex align-items-center justify-content-center" style="gap: 6px; flex-wrap: nowrap;">
                  <a href="{{ route('userEdit', $item->id) }}" class="btn btn-sm btn-outline-primary user-action" title="Edit data {{ $item->nama }}">
                    <i class="fas fa-edit"></i>
                  </a>
                  <button class="btn btn-sm btn-outline-danger user-action" data-toggle="modal" data-target="#exampleModal{{ $item->id }}" title="Hapus data {{ $item->nama }}">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
                @include('admin/user/modal')
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  @php
    $totalUser = $user->count();
    $totalAdmin = $user->where('jabatan', 'Admin')->count();
    $totalKaryawan = $user->where('jabatan', 'Karyawan')->count();
    $sudahTugas = $user->where('jabatan', 'Karyawan')->where('is_tugas', true)->count();
    $belumTugas = $user->where('jabatan', 'Karyawan')->where('is_tugas', false)->count();
    $rasioTugas = $totalKaryawan > 0 ? round(($sudahTugas / $totalKaryawan) * 100) : 0;
    $karyawanStandby = $user->where('jabatan', 'Karyawan')->where('is_tugas', false);
  @endphp

  <div class="row">
    <div class="col-lg-5 mb-4">
      <div class="card border-0 shadow-sm h-100 user-card">
        <div class="card-header bg-white py-3 border-0">
          <h6 class="m-0 font-weight-bold text-gray-800">Ringkasan Komposisi & Rasio Penugasan</h6>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-6 mb-3">
              <div class="user-metric" style="--metric-accent: #2563eb;">
                <span>Total Akun</span>
                <strong>{{ $totalUser }}</strong>
              </div>
            </div>
            <div class="col-6 mb-3">
              <div class="user-metric" style="--metric-accent: #10b981;">
                <span>Admin</span>
                <strong>{{ $totalAdmin }}</strong>
              </div>
            </div>
            <div class="col-6">
              <div class="user-metric" style="--metric-accent: #f59e0b;">
                <span>Karyawan Aktif</span>
                <strong>{{ $totalKaryawan }}</strong>
              </div>
            </div>
            <div class="col-6">
              <div class="user-metric" style="--metric-accent: #ef4444;">
                <span>Belum Ditugaskan</span>
                <strong>{{ $belumTugas }}</strong>
              </div>
            </div>
          </div>

          <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-muted small">Rasio penugasan karyawan</span>
              <strong style="color: #10b981;">{{ $rasioTugas }}%</strong>
            </div>
            <div class="user-progress" role="progressbar" aria-valuenow="{{ $rasioTugas }}" aria-valuemin="0" aria-valuemax="100">
              <div class="user-progress-bar" style="width: {{ $rasioTugas }}%;"></div>
            </div>
            <div class="d-flex flex-wrap justify-content-between mt-2 small text-muted">
              <span>{{ $sudahTugas }} karyawan sudah ditugaskan</span>
              <span>{{ $belumTugas }} karyawan standby</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-7 mb-4">
      <div class="card border-0 shadow-sm h-100 user-card user-standby-panel">
        <div class="card-header py-3 d-flex justify-content-between align-items-center border-0">
          <h6 class="m-0 font-weight-bold">Karyawan Siap Ditugaskan</h6>
          <span class="user-badge user-badge-standby">{{ $karyawanStandby->count() }} Orang</span>
        </div>
        <div class="card-body">
          @if ($karyawanStandby->isNotEmpty())
            <div class="standby-scroll">
              @foreach ($karyawanStandby->take(5) as $karyawan)
                <div class="standby-row">
                  <span class="user-avatar {{ $avatarColors[$loop->index % 5] }}">{{ strtoupper(substr($karyawan->nama, 0, 2)) }}</span>
                  <div class="standby-copy mr-auto">
                    <strong>{{ $karyawan->nama }}</strong>
                    <small><i class="fas fa-envelope mr-1"></i>{{ $karyawan->email }}</small>
                  </div>
                  <a href="{{ route('tugasCreate') }}" class="btn btn-sm btn-primary" title="Beri tugas kepada {{ $karyawan->nama }}">
                    <i class="fas fa-plus mr-1"></i>
                    Beri Tugas
                  </a>
                </div>
              @endforeach
            </div>
            @if ($karyawanStandby->count() > 5)
              <p class="text-muted small mt-3 mb-0">Menampilkan 5 dari {{ $karyawanStandby->count() }} karyawan siap ditugaskan.</p>
            @endif
          @else
            <div class="text-center py-5">
              <i class="fas fa-check-circle fa-3x mb-3" style="color: #10b981;"></i>
              <p class="text-muted mb-0">Semua karyawan saat ini sudah memiliki tugas aktif.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
