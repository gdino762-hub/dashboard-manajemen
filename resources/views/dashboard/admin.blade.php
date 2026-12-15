        <div class="admin-dashboard">
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card admin-banner shadow-sm h-100">
                        <div class="card-body p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center">
                            <div class="mb-4 mb-lg-0">
                                <span class="admin-banner-badge">PANEL ADMINISTRATOR</span>
                                <div class="admin-banner-title">Selamat Datang, {{ Auth::user()->nama }}</div>
                                <p class="admin-banner-text">Kelola data pengguna, pantau distribusi tugas, dan cek statistik kinerja tim secara menyeluruh. Menampilkan data: {{ $namaBulanAktif }} {{ $tahun }}@if(!empty($userId)) • {{ $namaKaryawanAktif }}@endif.</p>
                            </div>
                            <div class="admin-banner-actions d-flex flex-column flex-sm-row">
                                <a href="{{ route('tugas') }}" class="admin-btn admin-btn-primary mb-2 mb-sm-0 mr-sm-2">
                                    <i class="fas fa-clipboard-list"></i>
                                    Kelola Tugas
                                </a>
                                <a href="{{ route('user') }}" class="admin-btn admin-btn-success">
                                    <i class="fas fa-users"></i>
                                    Kelola User
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5">
                <div class="col mb-4">
                    <div class="card admin-stat-card stat-accent-blue">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stat-label">Total User</div>
                                <div class="stat-value">{{ $jumlahUser }}</div>
                            </div>
                            <div class="stat-icon-box">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-4">
                    <div class="card admin-stat-card stat-accent-emerald">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stat-label">Total Admin</div>
                                <div class="stat-value">{{ $jumlahAdmin }}</div>
                            </div>
                            <div class="stat-icon-box">
                                <i class="fas fa-user-shield"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-4">
                    <div class="card admin-stat-card stat-accent-amber">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stat-label">Total Karyawan</div>
                                <div class="stat-value">{{ $jumlahKaryawan }}</div>
                            </div>
                            <div class="stat-icon-box">
                                <i class="fas fa-id-badge"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-4">
                    <div class="card admin-stat-card stat-accent-cyan">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stat-label">Total Ditugaskan</div>
                                <div class="stat-value">{{ $jumlahDitugaskan }}</div>
                            </div>
                            <div class="stat-icon-box">
                                <i class="fas fa-user-tie"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col mb-4">
                    <div class="card admin-stat-card stat-accent-rose">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stat-label">Total Belum Ditugaskan</div>
                                <div class="stat-value">{{ $jumlahBelum }}</div>
                            </div>
                            <div class="stat-icon-box">
                                <i class="fas fa-user-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $snapshot = $todaySnapshot ?? [];
                $hadirTepatWaktu = (int) ($snapshot['hadirTepatWaktu'] ?? 0);
                $terlambatHariIni = (int) ($snapshot['terlambatHariIni'] ?? 0);
                $izinHariIni = (int) ($snapshot['izinHariIni'] ?? 0);
                $belumAbsenList = collect($snapshot['belumAbsenList'] ?? []);
                $belumLogbookList = collect($snapshot['belumLogbookList'] ?? []);

                $performaList = $performaKaryawan ?? ($matriksPerforma ?? []);

                $jmlTugasSelesai = (int) ($tugasSelesai ?? 0);
                $jmlTugasProses = (int) ($tugasProses ?? 0);
                $jmlTugasTerlambat = (int) ($tugasTerlambat ?? 0);
            @endphp

            <!-- Kondisi Operasional Hari Ini -->
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card admin-summary-card shadow-sm">
                        <div class="card-header bg-transparent py-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between" style="border-bottom: 1px solid rgba(148, 163, 184, 0.2);">
                            <div class="d-flex align-items-center">
                                <span class="admin-chart-icon mr-2">
                                    <i class="fas fa-broadcast-tower"></i>
                                </span>
                                <div>
                                    <h6 class="m-0 font-weight-bold">Kondisi Operasional Hari Ini</h6>
                                    <small class="text-muted">Pemantauan langsung tanggal {{ \Carbon\Carbon::today('Asia/Jakarta')->translatedFormat('d M Y') }}</small>
                                </div>
                            </div>
                            <span class="badge px-2 py-1 mt-2 mt-sm-0" style="background-color: rgba(13, 148, 136, 0.14); color: #0d9488; font-size: 0.78rem; border-radius: 8px;">
                                <i class="fas fa-circle mr-1" style="font-size: 0.55rem;"></i> Real-time Harian
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-sm-6 col-xl-3 mb-3">
                                    <div class="ops-mini-card" style="border-left: 4px solid #10b981;">
                                        <div class="ops-mini-label">Hadir Tepat Waktu</div>
                                        <div class="ops-mini-value text-success">{{ $hadirTepatWaktu }}</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-xl-3 mb-3">
                                    <div class="ops-mini-card" style="border-left: 4px solid #f59e0b;">
                                        <div class="ops-mini-label">Terlambat Hari Ini</div>
                                        <div class="ops-mini-value text-warning">{{ $terlambatHariIni }}</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-xl-3 mb-3">
                                    <div class="ops-mini-card" style="border-left: 4px solid #0d9488;">
                                        <div class="ops-mini-label">Izin / Sakit Hari Ini</div>
                                        <div class="ops-mini-value" style="color: #0d9488;">{{ $izinHariIni }}</div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-xl-3 mb-3">
                                    <div class="ops-mini-card" style="border-left: 4px solid #ef4444;">
                                        <div class="ops-mini-label">Belum Presensi</div>
                                        <div class="ops-mini-value text-danger">{{ $belumAbsenList->count() }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-1">
                                <div class="col-lg-6 mb-3 mb-lg-0">
                                    <div class="ops-list-box">
                                        <div class="ops-list-title">
                                            <i class="fas fa-user-times text-danger mr-1"></i>
                                            Belum Absen Hari Ini ({{ $belumAbsenList->count() }})
                                        </div>
                                        @if ($belumAbsenList->isEmpty())
                                            <div class="ops-all-clear">
                                                <i class="fas fa-check-circle"></i>
                                                Semua karyawan sudah lengkap melakukan presensi atau izin hari ini.
                                            </div>
                                        @else
                                            <div>
                                                @foreach ($belumAbsenList as $emp)
                                                    <span class="ops-emp-badge ops-emp-badge--danger">
                                                        <i class="fas fa-user-clock"></i> {{ $emp->nama }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="ops-list-box">
                                        <div class="ops-list-title">
                                            <i class="fas fa-book-reader text-warning mr-1"></i>
                                            Belum Isi Logbook Hari Ini ({{ $belumLogbookList->count() }})
                                        </div>
                                        @if (($todaySnapshot['totalHadirHariIni'] ?? 0) === 0)
                                            <div class="alert alert-light border mb-0 text-muted">
                                                <i class="fas fa-clock mr-1"></i>
                                                Belum ada karyawan yang melakukan presensi hari ini.
                                            </div>
                                        @elseif ($belumLogbookList->isNotEmpty())
                                            <div>
                                                @foreach ($belumLogbookList as $emp)
                                                    <span class="ops-emp-badge ops-emp-badge--warning">
                                                        <i class="fas fa-exclamation-triangle"></i> {{ $emp->nama }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="ops-all-clear">
                                                <i class="fas fa-check-circle"></i>
                                                Semua karyawan yang hadir hari ini sudah lengkap mengisi logbook.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Tren Bulanan: Jumlah Tugas & Kehadiran -->
            <div class="row">
                <div class="col-xl-6 col-lg-6 mb-4">
                    <div class="card admin-chart-card shadow-sm h-100">
                        <div class="card-header py-3 d-flex align-items-center">
                            <span class="admin-chart-icon mr-2">
                                <i class="fas fa-chart-bar"></i>
                            </span>
                            <h6 class="m-0 font-weight-bold">Jumlah Tugas per Bulan ({{ $tahun }})</h6>
                        </div>
                        <div class="card-body">
                            <div style="height: 290px;">
                                <canvas id="grafikTugasBulanan"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 mb-4">
                    <div class="card admin-chart-card shadow-sm h-100">
                        <div class="card-header py-3 d-flex align-items-center">
                            <span class="admin-chart-icon mr-2">
                                <i class="fas fa-calendar-check"></i>
                            </span>
                            <h6 class="m-0 font-weight-bold">Kehadiran Bulanan ({{ $tahun }})</h6>
                        </div>
                        <div class="card-body">
                            <div style="height: 290px;">
                                <canvas id="chartTrenKehadiran"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Ringkasan Status: Penugasan, Penyelesaian Tugas, & Kepatuhan Logbook -->
            <div class="row">
                <div class="col-xl-4 col-lg-6 mb-4">
                    <div class="card admin-chart-card shadow-sm h-100">
                        <div class="card-header py-3 d-flex align-items-center">
                            <span class="admin-chart-icon mr-2">
                                <i class="fas fa-chart-pie"></i>
                            </span>
                            <h6 class="m-0 font-weight-bold">Status Penugasan Karyawan</h6>
                        </div>
                        <div class="card-body">
                            <div style="height: 270px;">
                                <canvas id="grafikStatusKaryawan"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-6 mb-4">
                    <div class="card admin-chart-card shadow-sm h-100">
                        <div class="card-header py-3 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <span class="admin-chart-icon mr-2">
                                    <i class="fas fa-tasks"></i>
                                </span>
                                <div>
                                    <h6 class="m-0 font-weight-bold">Status Penyelesaian Tugas</h6>
                                    <small class="text-muted">{{ $namaBulanAktif }} {{ $tahun }}</small>
                                </div>
                            </div>
                            <span class="badge badge-secondary px-2 py-1">{{ $jmlTugasSelesai + $jmlTugasProses + $jmlTugasTerlambat }} Tugas</span>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div style="height: 195px;">
                                <canvas id="chartStatusPenyelesaianTugas"></canvas>
                            </div>
                            <div class="pt-3 mt-2" style="border-top: 1px solid rgba(148, 163, 184, 0.2); font-size: 0.82rem;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted"><i class="fas fa-circle mr-1" style="color: #10b981; font-size: 0.6rem;"></i> Selesai</span>
                                    <span class="font-weight-bold">{{ $jmlTugasSelesai }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted"><i class="fas fa-circle mr-1" style="color: #f59e0b; font-size: 0.6rem;"></i> Dalam Proses</span>
                                    <span class="font-weight-bold">{{ $jmlTugasProses }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted"><i class="fas fa-circle mr-1" style="color: #ef4444; font-size: 0.6rem;"></i> Melewati Deadline</span>
                                    <span class="font-weight-bold">{{ $jmlTugasTerlambat }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-12 mb-4">
                    <div class="card admin-chart-card shadow-sm h-100">
                        <div class="card-header py-3 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <span class="admin-chart-icon mr-2">
                                    <i class="fas fa-book-open"></i>
                                </span>
                                <h6 class="m-0 font-weight-bold">Kepatuhan Logbook</h6>
                            </div>
                            <span class="badge px-2 py-1" style="background-color: rgba(13, 148, 136, 0.15); color: #0d9488; font-size: 0.85rem; border-radius: 8px;">
                                {{ $persenKepatuhanLogbook }}%
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div style="height: 195px;">
                                <canvas id="chartKepatuhanLogbook"></canvas>
                            </div>
                            <div class="pt-3 mt-2" style="border-top: 1px solid rgba(148, 163, 184, 0.2); font-size: 0.82rem;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted"><i class="fas fa-circle mr-1" style="color: #0d9488; font-size: 0.6rem;"></i> Logbook Terisi</span>
                                    <span class="font-weight-bold">{{ $totalLogbookTerisi }} hari</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted"><i class="fas fa-circle mr-1" style="color: #ff6b4a; font-size: 0.6rem;"></i> Belum Isi Logbook</span>
                                    <span class="font-weight-bold">{{ $belumIsiLogbook }} hari</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Progress (Selesai / Berlanjut)</span>
                                    <span class="font-weight-bold">{{ $logbookSelesai }} / {{ $logbookBerlanjut }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Performa Karyawan Interaktif -->
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card admin-chart-card shadow-sm">
                        <div class="card-header py-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between" style="gap: .75rem;">
                            <div class="d-flex align-items-center">
                                <span class="admin-chart-icon mr-2">
                                    <i class="fas fa-table"></i>
                                </span>
                                <div>
                                    <h6 class="m-0 font-weight-bold">Matriks Performa Karyawan ({{ $namaBulanAktif }} {{ $tahun }})</h6>
                                    <small class="text-muted">Klik judul kolom untuk mengurutkan atau klik nama karyawan untuk detail</small>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap align-items-center" style="gap: .5rem;">
                                <div class="performa-search-wrap">
                                    <i class="fas fa-search"></i>
                                    <input type="text" id="searchPerformaKaryawan" class="form-control form-control-sm performa-search-input" placeholder="Cari nama karyawan...">
                                </div>
                                <a id="btnExportExcelTable"
                                   href="{{ route('dashboard.export.excel', ['bulan' => $bulan, 'tahun' => $tahun, 'user_id' => $userId]) }}"
                                   class="btn btn-sm btn-success font-weight-bold">
                                    <i class="fas fa-file-excel mr-1"></i> Export Excel
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0" id="tabelPerformaKaryawan">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 50px;">No</th>
                                            <th class="sortable-th sticky-col-name" data-sort-key="nama" data-sort-type="text">
                                                Nama Karyawan <i class="fas fa-sort sort-icon"></i>
                                            </th>
                                            <th class="text-center sortable-th" data-sort-key="persen" data-sort-type="number">
                                                Persentase Kehadiran <i class="fas fa-sort sort-icon"></i>
                                            </th>
                                            <th class="text-center sortable-th" data-sort-key="terlambat" data-sort-type="number">
                                                Total Terlambat <i class="fas fa-sort sort-icon"></i>
                                            </th>
                                            <th class="text-center sortable-th" data-sort-key="rasio" data-sort-type="number">
                                                Rasio Tugas Selesai <i class="fas fa-sort sort-icon"></i>
                                            </th>
                                            <th class="text-center sortable-th" data-sort-key="logbook" data-sort-type="number">
                                                Jumlah Logbook <i class="fas fa-sort sort-icon"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyPerformaKaryawan">
                                        @forelse ($performaList as $index => $row)
                                            @php
                                                $rasioNilai = ($row['tugas_total'] ?? 0) > 0
                                                    ? (($row['tugas_selesai'] ?? 0) / $row['tugas_total'])
                                                    : -1;
                                            @endphp
                                            <tr class="performa-row"
                                                data-nama="{{ strtolower($row['nama'] ?? '') }}"
                                                data-persen="{{ (int) ($row['persen_hadir'] ?? 0) }}"
                                                data-terlambat="{{ (int) ($row['total_terlambat'] ?? 0) }}"
                                                data-rasio="{{ $rasioNilai }}"
                                                data-logbook="{{ (int) ($row['total_logbook'] ?? 0) }}">
                                                <td class="text-center row-num">{{ $index + 1 }}</td>
                                                <td class="sticky-col-name">
                                                    <button type="button"
                                                            class="btn-emp-detail"
                                                            data-user-id="{{ $row['user_id'] ?? '' }}"
                                                            data-nama="{{ $row['nama'] ?? '-' }}"
                                                            data-persen="{{ (int) ($row['persen_hadir'] ?? 0) }}"
                                                            data-terlambat="{{ (int) ($row['total_terlambat'] ?? 0) }}"
                                                            data-tugas-selesai="{{ (int) ($row['tugas_selesai'] ?? 0) }}"
                                                            data-tugas-total="{{ (int) ($row['tugas_total'] ?? 0) }}"
                                                            data-logbook="{{ (int) ($row['total_logbook'] ?? 0) }}">
                                                        {{ $row['nama'] ?? '-' }}
                                                    </button>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge {{ ($row['persen_hadir'] ?? 0) >= 80 ? 'badge-success' : 'badge-warning' }} px-2 py-1">
                                                        {{ $row['persen_hadir'] ?? 0 }}%
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge {{ ($row['total_terlambat'] ?? 0) > 0 ? 'badge-danger' : 'badge-secondary' }} px-2 py-1">
                                                        {{ $row['total_terlambat'] ?? 0 }} kali
                                                    </span>
                                                </td>
                                                <td class="text-center font-weight-bold">
                                                    {{ $row['tugas_selesai'] ?? 0 }} / {{ $row['tugas_total'] ?? 0 }}
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-info px-2 py-1">
                                                        {{ $row['total_logbook'] ?? 0 }} catatan
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr class="performa-empty-default">
                                                <td colspan="6" class="text-center text-muted py-3">
                                                    Belum ada data karyawan pada periode ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                        <tr id="performaEmptySearch" style="display: none;">
                                            <td colspan="6" class="text-center text-muted py-3">
                                                Tidak ditemukan karyawan yang cocok dengan kata kunci pencarian.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Detail Performa Karyawan -->
            <div class="modal fade" id="modalDetailPerformaKaryawan" tabindex="-1" role="dialog" aria-labelledby="modalDetailPerformaLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title font-weight-bold" id="modalDetailPerformaLabel">
                                <i class="fas fa-user-chart mr-2 text-primary"></i>Detail Performa Karyawan
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3 pb-2" style="border-bottom: 1px solid rgba(148, 163, 184, 0.2);">
                                <h5 class="font-weight-bold mb-1" id="detailNamaKaryawan">-</h5>
                                <small class="text-muted">Periode: {{ $namaBulanAktif }} {{ $tahun }}</small>
                            </div>
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="p-3 rounded border">
                                        <div class="small text-muted mb-1">Kehadiran</div>
                                        <div class="h4 font-weight-bold mb-0" id="detailPersenHadir">0%</div>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="p-3 rounded border">
                                        <div class="small text-muted mb-1">Total Terlambat</div>
                                        <div class="h4 font-weight-bold mb-0" id="detailTotalTerlambat">0 kali</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded border">
                                        <div class="small text-muted mb-1">Rasio Tugas</div>
                                        <div class="h4 font-weight-bold mb-0" id="detailRasioTugas">0 / 0</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded border">
                                        <div class="small text-muted mb-1">Jumlah Logbook</div>
                                        <div class="h4 font-weight-bold mb-0" id="detailTotalLogbook">0</div>
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-light border mt-3 mb-0 small" id="detailCatatanPerforma"></div>
                        </div>
                        <div class="modal-footer flex-wrap" style="gap: .4rem;">
                            <a href="#" id="detailBtnFilterDashboard" class="btn btn-sm btn-primary">
                                <i class="fas fa-filter mr-1"></i>Lihat di Dashboard
                            </a>
                            <a href="#" id="detailBtnExportExcel" class="btn btn-sm btn-success">
                                <i class="fas fa-file-excel mr-1"></i>Export Excel
                            </a>
                            <a href="#" id="detailBtnEditUser" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-user-edit mr-1"></i>Kelola User
                            </a>
                            <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $dashboardAdminData = [
                    'dataTugasBulanan' => $dataTugasBulanan,
                    'jumlahDitugaskan' => (int) $jumlahDitugaskan,
                    'jumlahBelum' => (int) $jumlahBelum,
                    'jmlTugasSelesai' => $jmlTugasSelesai,
                    'jmlTugasProses' => $jmlTugasProses,
                    'jmlTugasTerlambat' => $jmlTugasTerlambat,
                    'bulan' => (string) $bulan,
                    'tahun' => (string) $tahun,
                    'dashboardUrl' => route('dashboard'),
                    'exportExcelUrl' => route('dashboard.export.excel'),
                    'userEditUrl' => url('user/edit'),
                ];
            @endphp
            <script>
                window.dashboardAdminData = @json($dashboardAdminData);
            </script>
            <script src="{{ asset('js/dashboard-admin.js') }}"></script>
        </div>