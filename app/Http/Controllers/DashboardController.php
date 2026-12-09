<?php

namespace App\Http\Controllers;

use App\Exports\DashboardRekapExport;
use App\Models\Izin;
use App\Models\Logbook;
use App\Models\Presensi;
use App\Models\Tugas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    private function normalizeTahun(mixed $tahunInput, int $defaultYear): int
    {
        $tahun = (int) $tahunInput;
        if ($tahun < 2000 || $tahun > 2100) {
            return $defaultYear;
        }

        return $tahun;
    }

    private function normalizeBulan(mixed $bulanInput): int|string
    {
        if ($bulanInput === null || $bulanInput === '' || $bulanInput === 'semua' || $bulanInput === 'all') {
            return 'semua';
        }

        $bulan = (int) $bulanInput;
        if ($bulan < 1 || $bulan > 12) {
            return 'semua';
        }

        return $bulan;
    }

    private function getRekapTerpaduData(Request $request): array
    {
        $authUser = Auth::user();
        $isAdmin = $authUser->jabatan === 'Admin';
        $now = Carbon::now('Asia/Jakarta');

        $tahun = $this->normalizeTahun($request->input('tahun', $now->year), (int) $now->year);
        $bulan = $this->normalizeBulan($request->input('bulan', 'semua'));

        $userId = null;
        if ($isAdmin) {
            $rawUser = $request->input('user_id');
            if ($rawUser !== null && $rawUser !== '' && $rawUser !== 'semua') {
                $userId = (int) $rawUser;
            }
        } else {
            $userId = $authUser->id;
        }

        $daftarBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $namaBulanAktif = $bulan === 'semua' ? 'Semua Bulan' : ($daftarBulan[$bulan] ?? 'Semua Bulan');
        $userMap = User::pluck('nama', 'id');
        $namaKaryawanAktif = $userId !== null ? ($userMap[$userId] ?? 'Karyawan Terpilih') : 'Semua Karyawan';

        $tglPresensi = Schema::hasColumn('presensis', 'tanggal') ? 'tanggal' : 'created_at';
        $tglLogbook = Schema::hasColumn('logbooks', 'tanggal') ? 'tanggal' : 'created_at';
        $tglIzin = Schema::hasColumn('izins', 'tanggal_mulai') ? 'tanggal_mulai' : 'created_at';

        $rekapPresensi = Presensi::whereYear($tglPresensi, $tahun)
            ->when($bulan !== 'semua', fn ($q) => $q->whereMonth($tglPresensi, $bulan))
            ->when($userId !== null, fn ($q) => $q->where('user_id', $userId))
            ->orderByDesc($tglPresensi)
            ->get();

        $rekapTugas = Tugas::whereYear('tanggal_mulai', $tahun)
            ->when($bulan !== 'semua', fn ($q) => $q->whereMonth('tanggal_mulai', $bulan))
            ->when($userId !== null, fn ($q) => $q->where('user_id', $userId))
            ->orderByDesc('tanggal_mulai')
            ->get();

        $rekapLogbook = Logbook::whereYear($tglLogbook, $tahun)
            ->when($bulan !== 'semua', fn ($q) => $q->whereMonth($tglLogbook, $bulan))
            ->when($userId !== null, fn ($q) => $q->where('user_id', $userId))
            ->orderByDesc($tglLogbook)
            ->get();

        $rekapIzin = Izin::whereYear($tglIzin, $tahun)
            ->when($bulan !== 'semua', fn ($q) => $q->whereMonth($tglIzin, $bulan))
            ->when($userId !== null, fn ($q) => $q->where('user_id', $userId))
            ->orderByDesc($tglIzin)
            ->get();

        $targetUsers = User::where('jabatan', '!=', 'Admin')
            ->when($userId !== null, fn ($q) => $q->where('id', $userId))
            ->orderBy('nama')
            ->get();

        $ringkasanKaryawan = $targetUsers->map(function ($u) use ($rekapPresensi, $rekapTugas, $rekapLogbook, $rekapIzin) {
            $presensiUser = $rekapPresensi->where('user_id', $u->id);
            $tugasUser = $rekapTugas->where('user_id', $u->id);
            $logbookUser = $rekapLogbook->where('user_id', $u->id);
            $izinPresensi = $presensiUser->where('status', 'Izin')->count();
            $izinDisetujui = $rekapIzin
                ->where('user_id', $u->id)
                ->filter(fn ($iz) => strtolower((string) $iz->status) === 'disetujui')
                ->count();

            return [
                'nama' => $u->nama,
                'hadir' => $presensiUser->whereIn('status', ['Hadir', 'Tepat Waktu'])->count(),
                'terlambat' => $presensiUser->where('status', 'Terlambat')->count(),
                'izin' => $izinPresensi > 0 ? $izinPresensi : $izinDisetujui,
                'tugas_total' => $tugasUser->count(),
                'tugas_selesai' => $tugasUser->where('status', 'selesai')->count(),
                'logbook_total' => $logbookUser->count(),
            ];
        });

        return [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'namaBulanAktif' => $namaBulanAktif,
            'namaKaryawanAktif' => $namaKaryawanAktif,
            'tanggalCetak' => $now->format('d/m/Y H:i') . ' WIB',
            'userMap' => $userMap,
            'tglPresensi' => $tglPresensi,
            'tglLogbook' => $tglLogbook,
            'ringkasanKaryawan' => $ringkasanKaryawan,
            'rekapPresensi' => $rekapPresensi,
            'rekapTugas' => $rekapTugas,
            'rekapLogbook' => $rekapLogbook,
            'rekapIzin' => $rekapIzin,
        ];
    }

    /**
     * Ringkasan operasional harian seluruh karyawan pada tanggal hari ini.
     */
    private function getTodaySnapshot(Carbon $today): array
    {
        $todayDate = $today->toDateString();
        $allKaryawan = User::where('jabatan', 'Karyawan')->orderBy('nama')->get();
        $karyawanIds = $allKaryawan->pluck('id');

        $presensiHariIni = Presensi::whereDate('tanggal', $todayDate)
            ->whereIn('user_id', $karyawanIds)
            ->get();

        $hadirTepatWaktu = $presensiHariIni
            ->whereIn('status', ['Hadir', 'Tepat Waktu'])
            ->pluck('user_id')
            ->unique()
            ->count();

        $terlambatHariIni = $presensiHariIni
            ->where('status', 'Terlambat')
            ->pluck('user_id')
            ->unique()
            ->count();

        $izinHariIniUserIds = Izin::whereIn('user_id', $karyawanIds)
            ->whereRaw('LOWER(status) = ?', ['disetujui'])
            ->whereDate('tanggal_mulai', '<=', $todayDate)
            ->whereDate('tanggal_selesai', '>=', $todayDate)
            ->distinct()
            ->pluck('user_id');

        $izinHariIni = $izinHariIniUserIds->count();

        $sudahAbsenAtauIzinIds = $presensiHariIni
            ->pluck('user_id')
            ->merge($izinHariIniUserIds)
            ->unique();

        $belumAbsenList = $allKaryawan
            ->whereNotIn('id', $sudahAbsenAtauIzinIds)
            ->values();

        $hadirUserIds = $presensiHariIni
            ->whereIn('status', ['Hadir', 'Tepat Waktu', 'Terlambat'])
            ->pluck('user_id')
            ->unique();

        $sudahLogbookIds = Logbook::whereDate('tanggal', $todayDate)
            ->whereIn('user_id', $hadirUserIds)
            ->distinct()
            ->pluck('user_id');

        $belumLogbookList = $allKaryawan
            ->whereIn('id', $hadirUserIds->diff($sudahLogbookIds))
            ->values();

        return [
            'hadirTepatWaktu' => $hadirTepatWaktu,
            'terlambatHariIni' => $terlambatHariIni,
            'izinHariIni' => $izinHariIni,
            'belumAbsenList' => $belumAbsenList,
            'belumLogbookList' => $belumLogbookList,
            'totalHadirHariIni' => $hadirUserIds->count(),
            'sudahLogbookHariIni' => $hadirUserIds->count() - $belumLogbookList->count(),
        ];
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getRekapTerpaduData($request);
        $slugPeriode = strtolower(str_replace(' ', '-', $data['namaBulanAktif'])) . '-' . $data['tahun'];
        $namaFile = 'rekap-terpadu-' . $slugPeriode . '.xlsx';

        return Excel::download(
            new DashboardRekapExport($data, $data['bulan'], $data['tahun']),
            $namaFile
        );
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getRekapTerpaduData($request);
        $slugPeriode = strtolower(str_replace(' ', '-', $data['namaBulanAktif'])) . '-' . $data['tahun'];
        $namaFile = 'rekap-terpadu-' . $slugPeriode . '.pdf';

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('dashboard.export_pdf', $data)
                ->setPaper('a4', 'landscape');

            return $pdf->download($namaFile);
        }

        // Fallback cetak PDF langsung lewat browser jika package DomPDF belum terpasang
        $data['autoPrint'] = true;
        return view('dashboard.export_pdf', $data);
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $isAdmin = $authUser->jabatan === 'Admin';
        $now = Carbon::now('Asia/Jakarta');
        $today = Carbon::today('Asia/Jakarta');
        $todayDate = $today->toDateString();

        // 1. Validasi & Normalisasi Filter di Awal
        $tahun = $this->normalizeTahun($request->input('tahun', $now->year), (int) $now->year);
        $bulan = $this->normalizeBulan($request->input('bulan', 'semua'));

        $userId = null;
        if ($isAdmin) {
            $userId = $request->input('user_id');
            if ($userId === '' || $userId === 'semua' || $userId === null) {
                $userId = null;
            } else {
                $userId = (int) $userId;
            }
        } else {
            $userId = $authUser->id;
        }

        // 2. Opsi Dropdown Filter
        $daftarBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $daftarTahun = Tugas::selectRaw('YEAR(tanggal_mulai) as tahun')
            ->whereNotNull('tanggal_mulai')
            ->distinct()
            ->pluck('tahun')
            ->filter()
            ->map(fn ($t) => (int) $t)
            ->all();
        if (!in_array((int) $now->year, $daftarTahun, true)) {
            $daftarTahun[] = (int) $now->year;
        }
        rsort($daftarTahun);

        $daftarKaryawan = $isAdmin
            ? User::where('jabatan', '!=', 'Admin')->orderBy('nama')->get()
            : collect();

        // 3. Deteksi Kolom Tanggal Presensi, Logbook & Izin
        $tglPresensi = Schema::hasColumn('presensis', 'tanggal') ? 'tanggal' : 'created_at';
        $tglLogbook = Schema::hasColumn('logbooks', 'tanggal') ? 'tanggal' : 'created_at';
        $tglIzin = Schema::hasColumn('izins', 'tanggal_mulai') ? 'tanggal_mulai' : 'created_at';

        // 4. Data Grafik Tren Kehadiran Bulanan (Jan - Des)
        $rekapHadirBulanan = [];
        $rekapTerlambatBulanan = [];
        $rekapIzinBulanan = [];

        for ($m = 1; $m <= 12; $m++) {
            $basePresensi = Presensi::whereYear($tglPresensi, $tahun)
                ->whereMonth($tglPresensi, $m)
                ->when($userId !== null, fn ($q) => $q->where('user_id', $userId));

            $hadir = (clone $basePresensi)->whereIn('status', ['Hadir', 'Tepat Waktu'])->count();
            $terlambat = (clone $basePresensi)->where('status', 'Terlambat')->count();
            $izinPresensi = (clone $basePresensi)->where('status', 'Izin')->count();

            $izinTabel = Izin::whereYear($tglIzin, $tahun)
                ->whereMonth($tglIzin, $m)
                ->whereRaw('LOWER(status) = ?', ['disetujui'])
                ->when($userId !== null, fn ($q) => $q->where('user_id', $userId))
                ->count();

            $rekapHadirBulanan[] = $hadir;
            $rekapTerlambatBulanan[] = $terlambat;
            $rekapIzinBulanan[] = $izinPresensi > 0 ? $izinPresensi : $izinTabel;
        }

        // 5. Data Kepatuhan & Status Logbook
        $totalHariMasuk = Presensi::whereYear($tglPresensi, $tahun)
            ->when($bulan !== 'semua', fn ($q) => $q->whereMonth($tglPresensi, $bulan))
            ->when($userId !== null, fn ($q) => $q->where('user_id', $userId))
            ->whereIn('status', ['Hadir', 'Tepat Waktu', 'Terlambat'])
            ->count();

        $queryLogbook = Logbook::whereYear($tglLogbook, $tahun)
            ->when($bulan !== 'semua', fn ($q) => $q->whereMonth($tglLogbook, $bulan))
            ->when($userId !== null, fn ($q) => $q->where('user_id', $userId));

        $totalLogbookTerisi = (clone $queryLogbook)->count();
        $belumIsiLogbook = max(0, $totalHariMasuk - $totalLogbookTerisi);
        $persenKepatuhanLogbook = $totalHariMasuk > 0
            ? min(100, (int) round(($totalLogbookTerisi / $totalHariMasuk) * 100))
            : 0;

        $logbookSelesai = 0;
        $logbookBerlanjut = 0;
        $logbookStatusCol = Schema::hasColumn('logbooks', 'status')
            ? 'status'
            : (Schema::hasColumn('logbooks', 'status_progres') ? 'status_progres' : null);
        if ($logbookStatusCol !== null) {
            $logbookSelesai = (clone $queryLogbook)->where($logbookStatusCol, 'Selesai')->count();
            $logbookBerlanjut = (clone $queryLogbook)->where($logbookStatusCol, '!=', 'Selesai')->count();
        }

        // 6. Data Statistik & Grafik Modul Tugas
        $tugasFilter = Tugas::query()->whereYear('tanggal_mulai', $tahun);
        if ($bulan !== 'semua') {
            $tugasFilter->whereMonth('tanggal_mulai', $bulan);
        }
        if ($userId !== null) {
            $tugasFilter->where('user_id', $userId);
        }

        $dataTugasBulanan = [];
        $tugasSelesaiBulanan = [];
        $tugasBelumSelesaiBulanan = [];
        for ($b = 1; $b <= 12; $b++) {
            $queryBulanan = Tugas::whereYear('tanggal_mulai', $tahun)->whereMonth('tanggal_mulai', $b);
            if ($userId !== null) {
                $queryBulanan->where('user_id', $userId);
            }
            $totalBulanIni = (clone $queryBulanan)->count();
            $selesaiBulanIni = (clone $queryBulanan)->where('status', 'selesai')->count();

            $dataTugasBulanan[] = $totalBulanIni;
            $tugasSelesaiBulanan[] = $selesaiBulanIni;
            $tugasBelumSelesaiBulanan[] = max(0, $totalBulanIni - $selesaiBulanIni);
        }

        $totalTugas = (clone $tugasFilter)->count();
        $tugasProses = (clone $tugasFilter)->where('status', 'proses')->count();
        $tugasSelesai = (clone $tugasFilter)->where('status', 'selesai')->count();
        $tugasTerlambat = 0;

        $karyawanQuery = User::where('jabatan', 'Karyawan');
        if ($isAdmin && $userId !== null) {
            $karyawanQuery->where('id', $userId);
        }
        $jumlahKaryawan = (clone $karyawanQuery)->count();

        $karyawanIds = (clone $karyawanQuery)->pluck('id');
        $ditugaskanIds = (clone $tugasFilter)
            ->whereIn('user_id', $karyawanIds)
            ->distinct()
            ->pluck('user_id');
        $jumlahDitugaskan = $ditugaskanIds->count();
        $jumlahBelum = max($jumlahKaryawan - $jumlahDitugaskan, 0);

        $matriksPerforma = [];
        $todaySnapshot = [];

        if ($isAdmin) {
            // Kategori kinerja tugas aktual Admin (Selesai, Proses/Belum Lewat Tenggat, Terlambat)
            $tugasProses = (clone $tugasFilter)
                ->where(function ($q) {
                    $q->where('status', '!=', 'selesai')->orWhereNull('status');
                })
                ->where(function ($q) use ($todayDate) {
                    $q->whereNull('tanggal_selesai')->orWhereDate('tanggal_selesai', '>=', $todayDate);
                })
                ->count();

            $tugasTerlambat = (clone $tugasFilter)
                ->where(function ($q) {
                    $q->where('status', '!=', 'selesai')->orWhereNull('status');
                })
                ->whereNotNull('tanggal_selesai')
                ->whereDate('tanggal_selesai', '<', $todayDate)
                ->count();

            $todaySnapshot = $this->getTodaySnapshot($today);

            $karyawanList = User::where('jabatan', 'Karyawan')
                ->when($userId !== null, fn ($q) => $q->where('id', $userId))
                ->orderBy('nama')
                ->get();

            foreach ($karyawanList as $k) {
                $queryPresensi = Presensi::where('user_id', $k->id)->whereYear($tglPresensi, $tahun);
                if ($bulan !== 'semua') {
                    $queryPresensi->whereMonth($tglPresensi, $bulan);
                }

                $hadir = (clone $queryPresensi)->whereIn('status', ['Hadir', 'Tepat Waktu'])->count();
                $terlambat = (clone $queryPresensi)->where('status', 'Terlambat')->count();
                $totalMasuk = $hadir + $terlambat;

                $izin = (clone $queryPresensi)->where('status', 'Izin')->count();
                if ($izin === 0) {
                    $queryIzin = Izin::where('user_id', $k->id)
                        ->whereRaw('LOWER(status) = ?', ['disetujui'])
                        ->whereYear($tglIzin, $tahun);
                    if ($bulan !== 'semua') {
                        $queryIzin->whereMonth($tglIzin, $bulan);
                    }
                    $izin = $queryIzin->count();
                }

                $totalHari = $totalMasuk + $izin;
                $persenHadir = $totalHari > 0 ? round(($totalMasuk / $totalHari) * 100) : 0;

                $queryTugas = Tugas::where('user_id', $k->id)->whereYear('tanggal_mulai', $tahun);
                if ($bulan !== 'semua') {
                    $queryTugas->whereMonth('tanggal_mulai', $bulan);
                }
                $tugasTotal = (clone $queryTugas)->count();
                $karyawanTugasSelesai = (clone $queryTugas)->where('status', 'selesai')->count();

                $queryLogbookUser = Logbook::where('user_id', $k->id)->whereYear($tglLogbook, $tahun);
                if ($bulan !== 'semua') {
                    $queryLogbookUser->whereMonth($tglLogbook, $bulan);
                }
                $totalLogbook = $queryLogbookUser->count();

                $matriksPerforma[] = [
                    'user_id' => $k->id,
                    'nama' => $k->nama,
                    'persen_hadir' => $persenHadir,
                    'total_terlambat' => $terlambat,
                    'tugas_selesai' => $karyawanTugasSelesai,
                    'tugas_total' => $tugasTotal,
                    'total_logbook' => $totalLogbook,
                ];
            }
        }

        // 7. Gabungkan Semua Variabel untuk Dikirim ke View
        $data = [
            'title' => 'Dashboard',
            'menuDashboard' => 'active',
            'jumlahUser' => User::count(),
            'jumlahAdmin' => User::where('jabatan', 'Admin')->count(),
            'jumlahKaryawanTotal' => User::where('jabatan', 'Karyawan')->count(),
            'jumlahKaryawan' => $jumlahKaryawan,
            'jumlahDitugaskan' => $jumlahDitugaskan,
            'jumlahBelum' => $jumlahBelum,
            'dataTugasBulanan' => $dataTugasBulanan,
            'labelBulan' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'tugasSelesaiBulanan' => $tugasSelesaiBulanan,
            'tugasBelumSelesaiBulanan' => $tugasBelumSelesaiBulanan,
            'totalTugas' => $totalTugas,
            'tugasProses' => $tugasProses,
            'tugasSelesai' => $tugasSelesai,
            'tugasTerlambat' => $tugasTerlambat,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'userId' => $userId,
            'daftarBulan' => $daftarBulan,
            'daftarTahun' => $daftarTahun,
            'daftarKaryawan' => $daftarKaryawan,
            'rekapHadirBulanan' => $rekapHadirBulanan,
            'rekapTerlambatBulanan' => $rekapTerlambatBulanan,
            'rekapIzinBulanan' => $rekapIzinBulanan,
            'totalHariMasuk' => $totalHariMasuk,
            'totalLogbookTerisi' => $totalLogbookTerisi,
            'belumIsiLogbook' => $belumIsiLogbook,
            'persenKepatuhanLogbook' => $persenKepatuhanLogbook,
            'logbookSelesai' => $logbookSelesai,
            'logbookBerlanjut' => $logbookBerlanjut,
            'matriksPerforma' => $matriksPerforma,
            'performaKaryawan' => $matriksPerforma,
            'todaySnapshot' => $todaySnapshot,
        ];

        $dataKaryawan = [];
        if (!$isAdmin) {
            $tugasSaya = Tugas::where('user_id', $authUser->id)->whereYear('tanggal_mulai', $tahun);
            if ($bulan !== 'semua') {
                $tugasSaya->whereMonth('tanggal_mulai', $bulan);
            }

            $dataKaryawan = [
                'totalTugasSaya' => (clone $tugasSaya)->count(),
                'jumlahTugasProses' => (clone $tugasSaya)->where('status', 'proses')->count(),
                'jumlahTugasSelesai' => (clone $tugasSaya)->where('status', 'selesai')->count(),
                'tugasTerbaruSaya' => (clone $tugasSaya)
                    ->orderByRaw("CASE WHEN status = 'proses' THEN 0 ELSE 1 END")
                    ->orderBy('tanggal_selesai')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get(),
            ];
        }

        return view('dashboard', array_merge($data, $dataKaryawan));
    }
}