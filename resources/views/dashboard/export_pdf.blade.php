<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Terpadu - {{ $namaBulanAktif }} {{ $tahun }}</title>
    <style>
        @page { size: A4 landscape; margin: 14mm; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000000; margin: 0; padding: 16px; }
        .header { border-bottom: 2px solid #000000; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { margin: 0 0 4px 0; font-size: 16px; font-weight: bold; }
        .header p { margin: 0; font-size: 11px; }
        .section-title { font-weight: bold; margin-top: 16px; margin-bottom: 6px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #000000; padding: 6px 8px; color: #000000; text-align: left; vertical-align: top; }
        th { font-weight: bold; }
        .text-center { text-align: center; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN REKAP TERPADU AKTIVITAS &amp; KINERJA</h2>
        <p>
            <strong>Periode:</strong> {{ $namaBulanAktif }} {{ $tahun }} &nbsp;|&nbsp;
            <strong>Karyawan:</strong> {{ $namaKaryawanAktif }} &nbsp;|&nbsp;
            <strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}
        </p>
    </div>

    <div class="section-title">1. RINGKASAN KINERJA KARYAWAN</div>
    <table>
        <thead>
            <tr>
                <th>Nama Karyawan</th>
                <th class="text-center">Hadir Tepat Waktu</th>
                <th class="text-center">Terlambat</th>
                <th class="text-center">Izin</th>
                <th class="text-center">Tugas (Selesai / Total)</th>
                <th class="text-center">Logbook Terisi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ringkasanKaryawan as $row)
                <tr>
                    <td>{{ $row['nama'] }}</td>
                    <td class="text-center">{{ $row['hadir'] }}</td>
                    <td class="text-center">{{ $row['terlambat'] }}</td>
                    <td class="text-center">{{ $row['izin'] }}</td>
                    <td class="text-center">{{ $row['tugas_selesai'] }} / {{ $row['tugas_total'] }}</td>
                    <td class="text-center">{{ $row['logbook_total'] }} hari</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data karyawan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">2. REKAP DATA PRESENSI</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Karyawan</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekapPresensi as $p)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($p->{$tglPresensi})->format('d/m/Y') }}</td>
                    <td>{{ $userMap[$p->user_id] ?? '-' }}</td>
                    <td>{{ $p->jam_masuk ?? '-' }}</td>
                    <td>{{ $p->jam_pulang ?? '-' }}</td>
                    <td>{{ $p->status ?? '-' }}</td>
                    <td>{{ $p->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data presensi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">3. REKAP DATA TUGAS</div>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 36px;">No</th>
                <th>Nama Karyawan</th>
                <th>Nama Tugas</th>
                <th>Tanggal Mulai</th>
                <th>Tenggat Selesai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekapTugas as $i => $t)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $userMap[$t->user_id] ?? '-' }}</td>
                    <td>{{ $t->tugas ?? '-' }}</td>
                    <td>{{ $t->tanggal_mulai ?? '-' }}</td>
                    <td>{{ $t->tanggal_selesai ?? '-' }}</td>
                    <td>{{ ucfirst($t->status ?? '-') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data tugas pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">4. REKAP LOGBOOK HARIAN</div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Karyawan</th>
                <th>Aktivitas / Kegiatan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekapLogbook as $l)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($l->{$tglLogbook})->format('d/m/Y') }}</td>
                    <td>{{ $userMap[$l->user_id] ?? '-' }}</td>
                    <td>{{ $l->kegiatan ?? $l->aktivitas ?? $l->deskripsi ?? $l->catatan ?? '-' }}</td>
                    <td>{{ $l->status ?? 'Tercatat' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Tidak ada data logbook pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">5. REKAP PENGAJUAN IZIN</div>
    <table>
        <thead>
            <tr>
                <th>Nama Karyawan</th>
                <th>Jenis Izin</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Alasan / Keterangan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekapIzin as $iz)
                <tr>
                    <td>{{ $userMap[$iz->user_id] ?? '-' }}</td>
                    <td>{{ $iz->jenis_izin ?? $iz->jenis ?? $iz->kategori ?? '-' }}</td>
                    <td>{{ $iz->tanggal_mulai ?? '-' }}</td>
                    <td>{{ $iz->tanggal_selesai ?? '-' }}</td>
                    <td>{{ $iz->alasan ?? $iz->keterangan ?? '-' }}</td>
                    <td>{{ $iz->status ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data pengajuan izin pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if (!empty($autoPrint))
        <script>window.onload = function () { window.print(); };</script>
    @endif
</body>
</html>
