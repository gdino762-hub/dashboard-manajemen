@extends('layouts/app')
@section('content')
<div class="container-fluid">

@push('styles')
<link href="{{ asset('css/sop.css') }}" rel="stylesheet">
@endpush

@php
    $categoryStyles = [
        'Aturan Tugas' => [
            'bg' => '#f0fdfa',
            'border' => '#ccfbf1',
            'accent' => '#0d9488',
            'text' => '#0f766e',
            'icon' => 'fas fa-tasks',
        ],
        'Standar Pelaporan' => [
            'bg' => '#ecfdf5',
            'border' => '#a7f3d0',
            'accent' => '#10b981',
            'text' => '#064e3b',
            'icon' => 'fas fa-file-alt',
        ],
        'Tata Tertib' => [
            'bg' => '#fffbeb',
            'border' => '#fde68a',
            'accent' => '#f59e0b',
            'text' => '#78350f',
            'icon' => 'fas fa-clock',
        ],
    ];

    $styleOf = function ($kategori) use ($categoryStyles) {
        return $categoryStyles[$kategori] ?? $categoryStyles['Aturan Tugas'];
    };

    $varsOf = function ($style) {
        return '--sop-bg: ' . $style['bg'] . '; --sop-border: ' . $style['border'] . '; --sop-accent: ' . $style['accent'] . '; --sop-text: ' . $style['text'] . ';';
    };
@endphp

<div class="app-page-header">
    <div class="app-page-heading">
        <span class="app-page-header-icon mr-3"><i class="fas fa-book-open"></i></span>
        <div>
            <h1 class="app-page-title">Panduan & SOP Kerja</h1>
            <small class="app-page-subtitle">Kumpulan panduan, standar pelaporan, dan tata tertib kerja tim.</small>
        </div>
    </div>
</div>

<div class="sop-intro-banner mb-4">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between">
        <div class="d-flex align-items-center mb-3 mb-sm-0">
            <div class="sop-intro-icon mr-3">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <div class="sop-intro-title">Pedoman Operasional Tim</div>
                <p class="sop-intro-copy mb-0">Temukan aturan kerja, standar pelaporan, dan tata tertib tenggat dalam satu tempat agar semua pekerjaan berjalan konsisten.</p>
            </div>
        </div>
        @if (Auth::user()->jabatan == 'Admin')
            <button type="button" class="sop-btn-primary" data-toggle="modal" data-target="#modalSopCreate">
                <i class="fas fa-plus mr-1"></i>
                Tambah SOP
            </button>
        @endif
    </div>
</div>

@if (isset($errors) && $errors->any())
    <div class="sop-alert mb-4">
        <i class="fas fa-exclamation-circle mr-1"></i>
        {{ $errors->first() }}
    </div>
@endif

<div class="row">
    @php $totalTeal = ['bg' => '#f0fdfa', 'border' => '#ccfbf1', 'accent' => '#0d9488', 'text' => '#0f766e']; @endphp
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="sop-kpi-card" style="{{ $varsOf($totalTeal) }}">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="sop-kpi-label">Total Panduan</div>
                    <div class="sop-kpi-value">{{ $sop->count() }}</div>
                </div>
                <div class="sop-kpi-icon">
                    <i class="fas fa-book-open"></i>
                </div>
            </div>
        </div>
    </div>

    @php $styleAturan = $styleOf('Aturan Tugas'); @endphp
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="sop-kpi-card" style="{{ $varsOf($styleAturan) }}">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="sop-kpi-label">Aturan Tugas</div>
                    <div class="sop-kpi-value">{{ $sop->where('kategori', 'Aturan Tugas')->count() }}</div>
                </div>
                <div class="sop-kpi-icon">
                    <i class="{{ $styleAturan['icon'] }}"></i>
                </div>
            </div>
        </div>
    </div>

    @php $stylePelaporan = $styleOf('Standar Pelaporan'); @endphp
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="sop-kpi-card" style="{{ $varsOf($stylePelaporan) }}">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="sop-kpi-label">Standar Pelaporan</div>
                    <div class="sop-kpi-value">{{ $sop->where('kategori', 'Standar Pelaporan')->count() }}</div>
                </div>
                <div class="sop-kpi-icon">
                    <i class="{{ $stylePelaporan['icon'] }}"></i>
                </div>
            </div>
        </div>
    </div>

    @php $styleTataTertib = $styleOf('Tata Tertib'); @endphp
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="sop-kpi-card" style="{{ $varsOf($styleTataTertib) }}">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="sop-kpi-label">Tata Tertib</div>
                    <div class="sop-kpi-value">{{ $sop->where('kategori', 'Tata Tertib')->count() }}</div>
                </div>
                <div class="sop-kpi-icon">
                    <i class="{{ $styleTataTertib['icon'] }}"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm sop-card mb-4">
    <div class="card-header bg-white py-3 border-0">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between">
            <div class="d-flex flex-wrap mb-3 mb-md-0">
                <button type="button" class="sop-filter-btn active mr-2 mb-2" data-sop-filter="Semua">Semua</button>
                <button type="button" class="sop-filter-btn mr-2 mb-2" data-sop-filter="Aturan Tugas">Aturan Tugas</button>
                <button type="button" class="sop-filter-btn mr-2 mb-2" data-sop-filter="Standar Pelaporan">Standar Pelaporan</button>
                <button type="button" class="sop-filter-btn mb-2" data-sop-filter="Tata Tertib">Tata Tertib</button>
            </div>
            <div class="sop-search-wrap">
                <i class="fas fa-search sop-search-icon"></i>
                <input type="text" id="sopSearch" class="sop-search-input" placeholder="Cari panduan..." aria-label="Cari panduan">
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            @forelse ($sop as $item)
                @php $itemStyle = $styleOf($item->kategori); @endphp
                <div class="col-md-6 mb-4 sop-grid-item"
                    data-sop-card
                    data-sop-kategori="{{ $item->kategori }}"
                    data-sop-search="{{ Str::lower($item->judul . ' ' . $item->kategori . ' ' . $item->isi) }}">
                    <article class="sop-item-card" style="{{ $varsOf($itemStyle) }}">
                        <div class="sop-item-head">
                            <div class="d-flex align-items-center">
                                <div class="sop-item-icon mr-2">
                                    <i class="{{ $itemStyle['icon'] }}"></i>
                                </div>
                                <span class="sop-category-pill">{{ $item->kategori }}</span>
                            </div>
                            @if ($item->is_penting)
                                <span class="sop-wajib-pill">
                                    <i class="fas fa-star mr-1"></i>
                                    Wajib
                                </span>
                            @endif
                        </div>
                        <div class="sop-item-body">
                            <h6 class="sop-item-title">{{ $item->judul }}</h6>
                            <p class="sop-item-summary mb-0">{{ Str::limit($item->isi, 140) }}</p>
                            <div class="sop-item-divider"></div>
                        </div>
                        <div class="sop-item-footer">
                            <span class="sop-date">
                                <i class="far fa-calendar-alt mr-1"></i>
                                {{ $item->updated_at->format('d/m/Y') }}
                            </span>
                            <div class="sop-action-group">
                                <button type="button" class="sop-read-btn" data-toggle="modal" data-target="#modalSopShow{{ $item->id }}">
                                    <i class="fas fa-book-reader mr-1"></i>
                                    Baca Detail
                                </button>
                                @if (Auth::user()->jabatan == 'Admin')
                                    <button type="button" class="sop-icon-btn edit" data-toggle="modal" data-target="#modalSopEdit{{ $item->id }}" title="Edit {{ $item->judul }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="sop-icon-btn destroy" data-toggle="modal" data-target="#modalSopDestroy{{ $item->id }}" title="Hapus {{ $item->judul }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12" id="sopEmpty">
                    <div class="sop-empty">
                        <i class="fas fa-book-open mr-1"></i>
                        Belum ada panduan atau SOP yang tersedia.
                    </div>
                </div>
            @endforelse

            @if ($sop->isNotEmpty())
                <div class="col-12" id="sopEmpty" style="display: none;">
                    <div class="sop-empty">
                        <i class="fas fa-search mr-1"></i>
                        Tidak ada SOP yang cocok dengan filter atau pencarian Anda.
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@if (Auth::user()->jabatan == 'Admin')
    <div class="modal fade" id="modalSopCreate" tabindex="-1" role="dialog" aria-labelledby="modalSopCreateLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalSopCreateLabel">Tambah Panduan & SOP</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('sop.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="createJudul" class="sop-form-label">Judul</label>
                            <input type="text" class="form-control sop-form-control" id="createJudul" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Aturan Pelaporan Harian" required>
                        </div>
                        <div class="form-group">
                            <label for="createKategori" class="sop-form-label">Kategori</label>
                            <select class="form-control sop-form-control" id="createKategori" name="kategori" required>
                                <option value="Aturan Tugas" {{ old('kategori') == 'Aturan Tugas' ? 'selected' : '' }}>Aturan Tugas</option>
                                <option value="Standar Pelaporan" {{ old('kategori') == 'Standar Pelaporan' ? 'selected' : '' }}>Standar Pelaporan</option>
                                <option value="Tata Tertib" {{ old('kategori') == 'Tata Tertib' ? 'selected' : '' }}>Tata Tertib</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="createIsi" class="sop-form-label">Isi Panduan</label>
                            <textarea class="form-control sop-form-control" id="createIsi" name="isi" rows="6" placeholder="Tuliskan isi panduan atau SOP..." required>{{ old('isi') }}</textarea>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="createIsPenting" name="is_penting" value="1" {{ old('is_penting') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="createIsPenting">Tandai sebagai SOP Wajib</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i>
                            Tutup
                        </button>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@foreach ($sop as $item)
    @php $itemStyle = $styleOf($item->kategori); @endphp

    <div class="modal fade" id="modalSopShow{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="modalSopShowLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header sop-modal-header" style="{{ $varsOf($itemStyle) }}">
                    <h5 class="modal-title" id="modalSopShowLabel{{ $item->id }}">
                        <i class="{{ $itemStyle['icon'] }} mr-2"></i>
                        {{ $item->judul }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-left">
                    <div class="sop-modal-meta mb-3">
                        <span class="sop-category-pill mr-2" style="{{ $varsOf($itemStyle) }}">{{ $item->kategori }}</span>
                        @if ($item->is_penting)
                            <span class="sop-wajib-pill mr-2">Wajib</span>
                        @endif
                        <i class="far fa-calendar-alt mr-1"></i>
                        Diperbarui {{ $item->updated_at->format('d/m/Y H:i') }}
                    </div>
                    <div class="sop-document">{!! nl2br(e($item->isi)) !!}</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if (Auth::user()->jabatan == 'Admin')
        <div class="modal fade" id="modalSopEdit{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="modalSopEditLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalSopEditLabel{{ $item->id }}">Edit Panduan & SOP</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('sop.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="editJudul{{ $item->id }}" class="sop-form-label">Judul</label>
                                <input type="text" class="form-control sop-form-control" id="editJudul{{ $item->id }}" name="judul" value="{{ old('judul', $item->judul) }}" required>
                            </div>
                            <div class="form-group">
                                <label for="editKategori{{ $item->id }}" class="sop-form-label">Kategori</label>
                                <select class="form-control sop-form-control" id="editKategori{{ $item->id }}" name="kategori" required>
                                    <option value="Aturan Tugas" {{ old('kategori', $item->kategori) == 'Aturan Tugas' ? 'selected' : '' }}>Aturan Tugas</option>
                                    <option value="Standar Pelaporan" {{ old('kategori', $item->kategori) == 'Standar Pelaporan' ? 'selected' : '' }}>Standar Pelaporan</option>
                                    <option value="Tata Tertib" {{ old('kategori', $item->kategori) == 'Tata Tertib' ? 'selected' : '' }}>Tata Tertib</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="editIsi{{ $item->id }}" class="sop-form-label">Isi Panduan</label>
                                <textarea class="form-control sop-form-control" id="editIsi{{ $item->id }}" name="isi" rows="6" required>{{ old('isi', $item->isi) }}</textarea>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="editIsPenting{{ $item->id }}" name="is_penting" value="1" {{ old('is_penting', $item->is_penting) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="editIsPenting{{ $item->id }}">Tandai sebagai SOP Wajib</label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                                <i class="fas fa-times mr-1"></i>
                                Tutup
                            </button>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fas fa-save mr-1"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalSopDestroy{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="modalSopDestroyLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="modalSopDestroyLabel{{ $item->id }}">Hapus Panduan & SOP</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="text-white">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-left">
                        <p class="mb-0">Apakah Anda yakin ingin menghapus panduan <strong>{{ $item->judul }}</strong>? Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i>
                            Batal
                        </button>
                        <form action="{{ route('sop.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash mr-1"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var filterButtons = document.querySelectorAll('[data-sop-filter]');
        var searchInput = document.getElementById('sopSearch');
        var cards = document.querySelectorAll('[data-sop-card]');
        var emptyState = document.getElementById('sopEmpty');
        var activeFilter = 'Semua';

        function applyFilters() {
            var keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
            var visible = 0;

            cards.forEach(function (card) {
                var matchFilter = activeFilter === 'Semua' || card.getAttribute('data-sop-kategori') === activeFilter;
                var matchKeyword = card.getAttribute('data-sop-search').indexOf(keyword) !== -1;
                var show = matchFilter && matchKeyword;

                card.style.display = show ? '' : 'none';
                if (show) {
                    visible++;
                }
            });

            if (emptyState) {
                emptyState.style.display = visible === 0 ? 'block' : 'none';
            }
        }

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                filterButtons.forEach(function (item) {
                    item.classList.remove('active');
                });
                button.classList.add('active');
                activeFilter = button.getAttribute('data-sop-filter');
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }
    });
</script>
</div>
@endsection
