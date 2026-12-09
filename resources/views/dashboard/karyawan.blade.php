        @php
            $persenSelesai = $totalTugasSaya > 0 ? round(($jumlahTugasSelesai / $totalTugasSaya) * 100) : 0;
        @endphp

        <div class="kw-workspace">
            @include('dashboard/karyawan/styles')

            <!-- 1. Hero Sapaan & Meteran Progres Pribadi -->
            <div class="kw-hero">
                <div class="kw-hero-grid">
                    <div class="kw-hero-left">
                        <span class="kw-pill-label">
                            <i class="fas fa-briefcase"></i>
                            RUANG KERJA KARYAWAN
                        </span>
                        <h2 class="kw-hero-title">Halo, {{ Auth::user()->nama }}!</h2>
                        <p class="kw-hero-subtitle">
                            Anda memiliki {{ $jumlahTugasProses }} tugas yang sedang dikerjakan dan {{ $jumlahTugasSelesai }} tugas selesai. Tetap fokus dan jaga ritme kerja Anda hari ini!
                        </p>
                        <a href="{{ route('tugas') }}" class="kw-hero-btn">
                            <i class="fas fa-tasks"></i>
                            Semua Daftar Tugas
                        </a>
                    </div>

                    <div class="kw-progress-glass">
                        <div class="kw-progress-top">
                            <span class="kw-progress-label">Progres Penyelesaian</span>
                            <span class="kw-progress-percent">{{ $persenSelesai }}%</span>
                        </div>
                        <div class="kw-progress-track" role="progressbar" aria-valuenow="{{ $persenSelesai }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="kw-progress-fill" style="width: {{ $persenSelesai }}%;"></div>
                        </div>
                        <div class="kw-progress-meta">
                            <span>{{ $jumlahTugasSelesai }} selesai</span>
                            <span>dari {{ $totalTugasSaya }} total tugas</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. 3 Kartu Statistik Berwarna Penuh -->
            <div class="row kw-stats-grid">
                <div class="col-md-4 mb-4">
                    <div class="kw-stat-card kw-stat-teal">
                        <div>
                            <div class="kw-stat-label">Total Tugas Saya</div>
                            <div class="kw-stat-value">{{ $totalTugasSaya }}</div>
                        </div>
                        <div class="kw-stat-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="kw-stat-card kw-stat-amber">
                        <div>
                            <div class="kw-stat-label">Sedang Dikerjakan</div>
                            <div class="kw-stat-value">{{ $jumlahTugasProses }}</div>
                        </div>
                        <div class="kw-stat-icon">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="kw-stat-card kw-stat-emerald">
                        <div>
                            <div class="kw-stat-label">Tugas Selesai</div>
                            <div class="kw-stat-value">{{ $jumlahTugasSelesai }}</div>
                        </div>
                        <div class="kw-stat-icon">
                            <i class="fas fa-check-double"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Tren Kehadiran & Kepatuhan Logbook (Karyawan) -->
            <div class="row">
                <div class="col-xl-8 col-lg-7 mb-4">
                    <div class="card admin-chart-card shadow-sm h-100">
                        <div class="card-header py-3 d-flex align-items-center">
                            <span class="admin-chart-icon mr-2">
                                <i class="fas fa-calendar-check"></i>
                            </span>
                            <h6 class="m-0 font-weight-bold">Tren Kehadiran Saya ({{ $tahun }})</h6>
                        </div>
                        <div class="card-body">
                            <div style="height: 280px;">
                                <canvas id="chartTrenKehadiran"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-5 mb-4">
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

            <!-- Grafik Kinerja Tugas (Karyawan) -->
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card admin-chart-card shadow-sm h-100">
                        <div class="card-header py-3 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <span class="admin-chart-icon mr-2">
                                    <i class="fas fa-tasks"></i>
                                </span>
                                <div>
                                    <h6 class="m-0 font-weight-bold">Grafik Kinerja Tugas</h6>
                                    <small class="text-muted">Perbandingan Tugas Selesai vs Belum Selesai per bulan ({{ $tahun }})</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div style="height: 280px;">
                                <canvas id="chartKinerjaTugas"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Daftar Tugas Bergaya Interactive Task Cards -->
            <div class="kw-tasks-panel">
                <div class="kw-tasks-header">
                    <div>
                        <h3 class="kw-tasks-title">Tugas Terbaru Anda</h3>
                        <p class="kw-tasks-subtitle">Klik tombol selesai setelah pekerjaan rampung.</p>
                    </div>

                    <div class="kw-filter-group" role="tablist" aria-label="Filter status tugas">
                        <button type="button" class="kw-filter-btn is-active" data-filter="all">Semua</button>
                        <button type="button" class="kw-filter-btn" data-filter="proses">Sedang Dikerjakan</button>
                        <button type="button" class="kw-filter-btn" data-filter="selesai">Selesai</button>
                    </div>
                </div>

                @if ($tugasTerbaruSaya->isEmpty())
                    <div class="kw-empty-state">
                        <div class="kw-empty-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div class="kw-empty-title">Belum Ada Tugas</div>
                        <p class="kw-empty-text">Belum ada tugas yang diberikan kepada Anda saat ini. Nikmati waktu Anda atau cek kembali nanti.</p>
                    </div>
                @else
                    <div class="kw-task-list" id="kwTaskList">
                        @foreach ($tugasTerbaruSaya as $item)
                            @php
                                $isSelesai = $item->status == 'selesai';
                                $isOverdue = !$isSelesai && !empty($item->tanggal_selesai) && \Carbon\Carbon::parse($item->tanggal_selesai)->lt(\Carbon\Carbon::today());
                            @endphp
                            <div class="kw-task-card {{ $isSelesai ? 'is-selesai' : 'is-proses' }}" data-status="{{ $isSelesai ? 'selesai' : 'proses' }}">
                                <div class="kw-task-main">
                                    <div class="kw-task-title">{{ $item->tugas }}</div>
                                    <div class="kw-task-chips">
                                        <span class="kw-chip kw-chip-start">
                                            <i class="far fa-calendar-alt"></i>
                                            Mulai: {{ $item->tanggal_mulai }}
                                        </span>
                                        <span class="kw-chip {{ $isOverdue ? 'kw-chip-overdue' : 'kw-chip-deadline' }}">
                                            <i class="{{ $isOverdue ? 'fas fa-exclamation-circle' : 'far fa-calendar-check' }}"></i>
                                            Tenggat: {{ $item->tanggal_selesai }}
                                        </span>
                                    </div>
                                </div>

                                <div class="kw-task-actions">
                                    @if ($isSelesai)
                                        <span class="kw-status-pill kw-status-selesai">
                                            <i class="fas fa-check-circle"></i>
                                            Sudah Dikerjakan
                                        </span>
                                    @else
                                        <span class="kw-status-pill kw-status-proses">
                                            <i class="fas fa-spinner"></i>
                                            Sedang Dikerjakan
                                        </span>
                                        <form method="POST" action="{{ route('tugasSelesai', $item->id) }}" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="kw-btn-complete">
                                                <i class="fas fa-check"></i>
                                                Tandai Selesai
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <div class="kw-filter-empty" id="kwFilterEmpty">
                            <i class="fas fa-info-circle mr-1"></i>
                            Tidak ada tugas pada kategori filter ini.
                        </div>
                    </div>
                @endif
            </div>

            <script src="{{ asset('js/dashboard-karyawan.js') }}"></script>
        </div>