@extends('layouts.app')

@push('styles')
    @include('presensi/styles')
@endpush

@section('content')
<div class="container-fluid presensi-page-container">
    <div class="app-page-header">
        <div class="app-page-heading">
            <span class="app-page-header-icon mr-3"><i class="fas fa-user-check"></i></span>
            <div>
                <h1 class="app-page-title">Presensi Harian</h1>
                <small class="app-page-subtitle">Pantau kehadiran dan catat presensi masuk serta pulang.</small>
            </div>
        </div>
        @if (Auth::user()->jabatan === 'Admin')
            <span class="presensi-date-chip">
                <i class="fas fa-calendar-day mr-2"></i>{{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}
            </span>
        @endif
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card presensi-stat presensi-stat--hadir shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="presensi-stat-label">Hadir Tepat Waktu</div>
                            <div class="presensi-stat-value">{{ $totalHadir }}</div>
                        </div>
                        <div class="presensi-stat-icon presensi-stat-icon--hadir">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card presensi-stat presensi-stat--terlambat shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="presensi-stat-label">Terlambat</div>
                            <div class="presensi-stat-value">{{ $totalTerlambat }}</div>
                        </div>
                        <div class="presensi-stat-icon presensi-stat-icon--terlambat">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card presensi-stat presensi-stat--izin shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="presensi-stat-label">Izin</div>
                            <div class="presensi-stat-value">{{ $totalIzin }}</div>
                        </div>
                        <div class="presensi-stat-icon presensi-stat-icon--izin">
                            <i class="fas fa-file-medical"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (Auth::user()->jabatan === 'Admin')
        <div class="card presensi-panel shadow-sm mb-4">
            <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold presensi-panel-title d-flex align-items-center flex-wrap">
                    <span class="presensi-header-icon"><i class="fas fa-table"></i></span>
                    <span>Rekap Kehadiran Karyawan</span>
                    <span class="presensi-count-badge">{{ $dataPresensi->count() }} Data</span>
                </h6>
                <form method="GET" action="{{ route('presensi.index') }}" class="form-inline presensi-filter mt-2 mt-sm-0">
                    <label for="tanggal" class="presensi-filter-label mr-2 mb-0">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control form-control-sm mr-2" value="{{ $tanggal }}">
                    <button type="submit" class="btn btn-sm presensi-btn-filter">
                        <i class="fas fa-filter mr-1"></i>Filter
                    </button>
                    <a href="{{ route('presensi.index') }}" class="btn btn-sm presensi-btn-reset ml-2">Hari Ini</a>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table presensi-table mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th class="sticky-col-name">Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dataPresensi as $item)
                                <tr class="presensi-row presensi-row--{{ $item->status === 'Hadir' ? 'hadir' : ($item->status === 'Terlambat' ? 'terlambat' : 'izin') }}">
                                    <td><span class="presensi-num">{{ $loop->iteration }}</span></td>
                                    <td class="sticky-col-name">
                                        <div class="presensi-person">
                                            <span class="presensi-avatar">{{ strtoupper(substr($item->user->nama ?? 'U', 0, 1)) }}</span>
                                            <span class="presensi-person-name">{{ $item->user->nama ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td><span class="presensi-role-badge">{{ $item->user->jabatan ?? '-' }}</span></td>
                                    <td><i class="far fa-calendar-alt mr-1 presensi-date-icon"></i>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($item->jam_masuk)
                                            <span class="presensi-time-chip presensi-time-chip--masuk"><i class="fas fa-sign-in-alt mr-1"></i>{{ \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->jam_pulang)
                                            <span class="presensi-time-chip presensi-time-chip--pulang"><i class="fas fa-sign-out-alt mr-1"></i>{{ \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status === 'Hadir')
                                            <span class="presensi-badge presensi-badge--hadir"><i class="fas fa-check-circle mr-1"></i>Hadir</span>
                                        @elseif ($item->status === 'Terlambat')
                                            <span class="presensi-badge presensi-badge--terlambat"><i class="fas fa-clock mr-1"></i>Terlambat</span>
                                        @else
                                            <span class="presensi-badge presensi-badge--izin"><i class="fas fa-file-medical mr-1"></i>Izin</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->keterangan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="presensi-empty">
                                            <span class="presensi-empty-icon"><i class="fas fa-clipboard-list"></i></span>
                                            <span class="presensi-empty-title">Belum ada data presensi</span>
                                            <span class="presensi-empty-text">Belum ada data presensi pada tanggal ini.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        @php
            $bisaMasuk = ! $presensiHariIni;
            $bisaPulang = $presensiHariIni && $presensiHariIni->status !== 'Izin' && ! $presensiHariIni->jam_pulang;
        @endphp

        <div class="presensi-clock-banner mb-4">
            <div class="row align-items-center">
                <div class="col-lg-4 mb-3 mb-lg-0">
                    <div class="presensi-clock-label">Waktu Sekarang (WIB)</div>
                    <div class="presensi-clock" id="presensiClock">--:--:--</div>
                    <div class="presensi-clock-date" id="presensiDate">Memuat tanggal...</div>
                </div>
                <div class="col-lg-4 mb-3 mb-lg-0">
                    <div class="presensi-limit">
                        <i class="fas fa-hourglass-half mr-2"></i>Batas jam masuk <strong>08:00 WIB</strong>
                    </div>
                    <div class="presensi-limit-note">
                        Presensi masuk setelah batas waktu akan tercatat sebagai Terlambat.
                    </div>
                    <div class="presensi-today-note">
                        @if ($presensiHariIni)
                            Status hari ini:
                            @if ($presensiHariIni->status === 'Hadir')
                                <span class="presensi-badge presensi-badge--hadir">Hadir</span>
                            @elseif ($presensiHariIni->status === 'Terlambat')
                                <span class="presensi-badge presensi-badge--terlambat">Terlambat</span>
                            @else
                                <span class="presensi-badge presensi-badge--izin">Izin</span>
                            @endif
                        @else
                            Anda belum melakukan presensi hari ini.
                        @endif
                    </div>
                </div>
                <div class="col-lg-4 text-lg-right">
                    <form method="POST" action="{{ route('presensi.masuk') }}" class="d-inline-block mb-2">
                        @csrf
                        <button type="submit" class="btn presensi-btn-masuk" {{ $bisaMasuk ? '' : 'disabled' }}>
                            <i class="fas fa-sign-in-alt mr-1"></i>Presensi Masuk
                        </button>
                    </form>
                    <form method="POST" action="{{ route('presensi.pulang') }}" class="d-inline-block mb-2 ml-lg-2">
                        @csrf
                        <button type="submit" class="btn presensi-btn-pulang" {{ $bisaPulang ? '' : 'disabled' }}>
                            <i class="fas fa-sign-out-alt mr-1"></i>Presensi Pulang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card presensi-panel shadow-sm mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold presensi-panel-title d-flex align-items-center flex-wrap">
                    <span class="presensi-header-icon"><i class="fas fa-table"></i></span>
                    <span>Riwayat Presensi Saya</span>
                    <span class="presensi-count-badge">{{ $riwayatPresensi->count() }} Riwayat</span>
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table presensi-table mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayatPresensi as $item)
                                <tr class="presensi-row presensi-row--{{ $item->status === 'Hadir' ? 'hadir' : ($item->status === 'Terlambat' ? 'terlambat' : 'izin') }}">
                                    <td><span class="presensi-num">{{ $loop->iteration }}</span></td>
                                    <td><i class="far fa-calendar-alt mr-1 presensi-date-icon"></i>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($item->jam_masuk)
                                            <span class="presensi-time-chip presensi-time-chip--masuk"><i class="fas fa-sign-in-alt mr-1"></i>{{ \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->jam_pulang)
                                            <span class="presensi-time-chip presensi-time-chip--pulang"><i class="fas fa-sign-out-alt mr-1"></i>{{ \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status === 'Hadir')
                                            <span class="presensi-badge presensi-badge--hadir"><i class="fas fa-check-circle mr-1"></i>Hadir</span>
                                        @elseif ($item->status === 'Terlambat')
                                            <span class="presensi-badge presensi-badge--terlambat"><i class="fas fa-clock mr-1"></i>Terlambat</span>
                                        @else
                                            <span class="presensi-badge presensi-badge--izin"><i class="fas fa-file-medical mr-1"></i>Izin</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->keterangan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="presensi-empty">
                                            <span class="presensi-empty-icon"><i class="fas fa-clipboard-list"></i></span>
                                            <span class="presensi-empty-title">Belum ada riwayat presensi</span>
                                            <span class="presensi-empty-text">Riwayat presensi Anda akan tampil di sini setelah Anda melakukan presensi.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <script>
        (function () {
            const clock = document.getElementById('presensiClock');
            const dateLabel = document.getElementById('presensiDate');

            if (!clock || !dateLabel) {
                return;
            }

            const timeFormatter = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });

            const dateFormatter = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });

            function updateClock() {
                const now = new Date();
                clock.textContent = timeFormatter.format(now);
                dateLabel.textContent = dateFormatter.format(now);
            }

            updateClock();
            setInterval(updateClock, 1000);
        })();
    </script>
</div>
@endsection
