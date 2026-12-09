@extends('layouts.app')

@section('content')
@push('styles')
    @include('pengumuman.styles')
@endpush

<div class="container-fluid">
    {{-- Header Halaman --}}
    <div class="app-page-header">
        <div class="app-page-heading">
            <span class="app-page-header-icon mr-3">
                <i class="fas fa-bullhorn"></i>
            </span>
            <div>
                <h1 class="app-page-title">Pengumuman Tim</h1>
                <small class="app-page-subtitle">Informasi rapat, jadwal libur, dan pengingat penting untuk seluruh tim.</small>
            </div>
        </div>

        @if (Auth::user()->jabatan === 'Admin')
            <button type="button" class="btn pg-btn-tambah mt-3 mt-sm-0" data-toggle="modal" data-target="#modalTambahPengumuman">
                <i class="fas fa-plus mr-1"></i> Buat Pengumuman
            </button>
        @endif
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Kartu Statistik --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-4">
            <div class="pg-stat-card pg-stat--total shadow-sm h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #0f766e;">Total Pengumuman</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalPengumuman }}</div>
                </div>
                <div class="pg-stat-icon pg-icon--total">
                    <i class="fas fa-bullhorn"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="pg-stat-card pg-stat--penting shadow-sm h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #ff6b4a;">Ditandai Penting</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalPenting }}</div>
                </div>
                <div class="pg-stat-icon pg-icon--penting">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="pg-stat-card pg-stat--rapat shadow-sm h-100 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #0d9488;">Agenda Rapat</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalRapat }}</div>
                </div>
                <div class="pg-stat-icon pg-icon--rapat">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Kategori --}}
    @php
        $daftarKategori = ['Semua', 'Rapat', 'Info Libur', 'Tenggat Proyek', 'Umum'];
        $aktif = $kategoriAktif ?: 'Semua';
    @endphp
    <div class="pg-filter-bar mb-4">
        @foreach ($daftarKategori as $kat)
            <a href="{{ $kat === 'Semua' ? route('pengumuman.index') : route('pengumuman.index', ['kategori' => $kat]) }}"
               class="pg-filter-btn {{ $aktif === $kat ? 'active' : '' }}">
                {{ $kat }}
            </a>
        @endforeach
    </div>

    {{-- Daftar Pengumuman --}}
    @forelse ($pengumumans as $item)
        @php
            $borderClass = match ($item->kategori) {
                'Rapat' => 'pg-border--rapat',
                'Info Libur' => 'pg-border--libur',
                'Tenggat Proyek' => 'pg-border--tenggat',
                default => 'pg-border--umum',
            };
            if ($item->is_penting) {
                $borderClass = 'pg-border--penting';
            }

            $badgeClass = match ($item->kategori) {
                'Rapat' => 'pg-badge--rapat',
                'Info Libur' => 'pg-badge--libur',
                'Tenggat Proyek' => 'pg-badge--tenggat',
                default => 'pg-badge--umum',
            };
        @endphp

        <div class="pg-item-card {{ $borderClass }} shadow-sm">
            <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 8px;">
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <span class="pg-badge {{ $badgeClass }}">{{ $item->kategori }}</span>
                    @if ($item->is_penting)
                        <span class="pg-badge pg-badge--penting">
                            <i class="fas fa-thumbtack mr-1"></i> Penting
                        </span>
                    @endif
                </div>

                @if (Auth::user()->jabatan === 'Admin')
                    <div class="d-flex align-items-center" style="gap: 6px;">
                        <button type="button" class="btn pg-btn-edit" data-toggle="modal" data-target="#modalEditPengumuman{{ $item->id }}">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </button>
                        <form action="{{ route('pengumuman.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn pg-btn-hapus">
                                <i class="fas fa-trash-alt mr-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="pg-title">{{ $item->judul }}</div>
            <div class="pg-meta">
                <i class="far fa-user mr-1"></i> {{ $item->user->nama ?? 'Admin' }}
                <span class="mx-2">&bull;</span>
                <i class="far fa-clock mr-1"></i> {{ $item->created_at->format('d M Y, H:i') }} WIB
            </div>

            <div class="pg-body">{!! nl2br(e($item->isi)) !!}</div>
        </div>

        {{-- Modal Edit Pengumuman (Khusus Admin) --}}
        @if (Auth::user()->jabatan === 'Admin')
            <div class="modal fade" id="modalEditPengumuman{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title font-weight-bold">Edit Pengumuman</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('pengumuman.update', $item->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="form-group">
                                    <label class="font-weight-bold">Judul Pengumuman</label>
                                    <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Kategori</label>
                                    <select name="kategori" class="form-control" required>
                                        <option value="Rapat" {{ $item->kategori === 'Rapat' ? 'selected' : '' }}>Rapat</option>
                                        <option value="Info Libur" {{ $item->kategori === 'Info Libur' ? 'selected' : '' }}>Info Libur</option>
                                        <option value="Tenggat Proyek" {{ $item->kategori === 'Tenggat Proyek' ? 'selected' : '' }}>Tenggat Proyek</option>
                                        <option value="Umum" {{ $item->kategori === 'Umum' ? 'selected' : '' }}>Umum</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Isi Pengumuman</label>
                                    <textarea name="isi" rows="4" class="form-control" required>{{ $item->isi }}</textarea>
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="editPenting{{ $item->id }}" name="is_penting" {{ $item->is_penting ? 'checked' : '' }}>
                                    <label class="custom-control-label font-weight-bold" for="editPenting{{ $item->id }}">
                                        Tandai sebagai pengumuman penting (tampil paling atas)
                                    </label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn pg-btn-tambah btn-sm">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @empty
        <div class="pg-item-card pg-border--umum text-center py-5 shadow-sm">
            <i class="fas fa-bullhorn fa-2x mb-2" style="color: #0d9488;"></i>
            <div class="font-weight-bold text-gray-800">Belum ada pengumuman</div>
            <small class="text-muted">Informasi terbaru untuk tim akan muncul di halaman ini.</small>
        </div>
    @endforelse
</div>

{{-- Modal Tambah Pengumuman (Khusus Admin) --}}
@if (Auth::user()->jabatan === 'Admin')
    <div class="modal fade" id="modalTambahPengumuman" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Buat Pengumuman Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('pengumuman.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="font-weight-bold">Judul Pengumuman</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Rapat Evaluasi Mingguan" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Kategori</label>
                            <select name="kategori" class="form-control" required>
                                <option value="Rapat">Rapat</option>
                                <option value="Info Libur">Info Libur</option>
                                <option value="Tenggat Proyek">Tenggat Proyek</option>
                                <option value="Umum" selected>Umum</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Isi Pengumuman</label>
                            <textarea name="isi" rows="4" class="form-control" placeholder="Tuliskan detail pengumuman untuk tim..." required></textarea>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="tambahPenting" name="is_penting">
                            <label class="custom-control-label font-weight-bold" for="tambahPenting">
                                Tandai sebagai pengumuman penting (tampil paling atas)
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn pg-btn-tambah btn-sm">Publikasikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection