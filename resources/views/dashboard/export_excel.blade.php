<table>
    <thead>
        <tr>
            <th colspan="6" style="font-size: 14px; font-weight: bold; border: none;">LAPORAN REKAP TERPADU AKTIVITAS &amp; KINERJA</th>
        </tr>
        <tr>
            <th colspan="6" style="border: none;">Periode: {{ $namaBulanAktif }} {{ $tahun }} | Karyawan: {{ $namaKaryawanAktif }} | Dicetak: {{ $tanggalCetak }}</th>
        </tr>
        <tr><th colspan="6" style="border: none;"></th></tr>
    </thead>
</table>

<div style="font-weight: bold; margin-top: 12px; margin-bottom: 6px;">1. RINGKASAN KINERJA KARYAWAN</div>
<table>
    <thead>
        <tr>
            <th style="border: 1px solid #000000; font-weight: bold;">Nama Karyawan</th>
            <th style="border: 1px solid #000000; font-weight: bold; text-align: center;">Hadir Tepat Waktu</th>
            <th style="border: 1px solid #000000; font-weight: bold; text-align: center;">Terlambat</th>
            <th style="border: 1px solid #000000; font-weight: bold; text-align: center;">Izin</th>
            <th style="border: 1px solid #000000; font-weight: bold; text-align: center;">Tugas (Selesai / Total)</th>
            <th style="border: 1px solid #000000; font-weight: bold; text-align: center;">Logbook Terisi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($ringkasanKaryawan as $row)
            <tr>
                <td style="border: 1px solid #000000;">{{ $row['nama'] }}</td>
                <td style="border: 1px solid #000000; text-align: center;">{{ $row['hadir'] }}</td>
                <td style="border: 1px solid #000000; text-align: center;">{{ $row['terlambat'] }}</td>
                <td style="border: 1px solid #000000; text-align: center;">{{ $row['izin'] }}</td>
                <td style="border: 1px solid #000000; text-align: center;">{{ $row['tugas_selesai'] }} / {{ $row['tugas_total'] }}</td>
                <td style="border: 1px solid #000000; text-align: center;">{{ $row['logbook_total'] }} hari</td>
            </tr>
        @empty
            <tr><td colspan="6" style="border: 1px solid #000000;">Tidak ada data karyawan pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="font-weight: bold; margin-top: 12px; margin-bottom: 6px;">2. REKAP DATA PRESENSI</div>
<table>
    <thead>
        <tr>
            <th style="border: 1px solid #000000; font-weight: bold;">Tanggal</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Nama Karyawan</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Jam Masuk</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Jam Pulang</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Status</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rekapPresensi as $p)
            <tr>
                <td style="border: 1px solid #000000;">{{ \Carbon\Carbon::parse($p->{$tglPresensi})->format('d/m/Y') }}</td>
                <td style="border: 1px solid #000000;">{{ $userMap[$p->user_id] ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $p->jam_masuk ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $p->jam_pulang ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $p->status ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $p->keterangan ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" style="border: 1px solid #000000;">Tidak ada data presensi pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="font-weight: bold; margin-top: 12px; margin-bottom: 6px;">3. REKAP DATA TUGAS</div>
<table>
    <thead>
        <tr>
            <th style="border: 1px solid #000000; font-weight: bold; text-align: center;">No</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Nama Karyawan</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Nama Tugas</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Tanggal Mulai</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Tenggat Selesai</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rekapTugas as $i => $t)
            <tr>
                <td style="border: 1px solid #000000; text-align: center;">{{ $i + 1 }}</td>
                <td style="border: 1px solid #000000;">{{ $userMap[$t->user_id] ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $t->tugas ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $t->tanggal_mulai ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $t->tanggal_selesai ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ ucfirst($t->status ?? '-') }}</td>
            </tr>
        @empty
            <tr><td colspan="6" style="border: 1px solid #000000;">Tidak ada data tugas pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="font-weight: bold; margin-top: 12px; margin-bottom: 6px;">4. REKAP LOGBOOK HARIAN</div>
<table>
    <thead>
        <tr>
            <th style="border: 1px solid #000000; font-weight: bold;">Tanggal</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Nama Karyawan</th>
            <th colspan="3" style="border: 1px solid #000000; font-weight: bold;">Aktivitas / Kegiatan</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rekapLogbook as $l)
            <tr>
                <td style="border: 1px solid #000000;">{{ \Carbon\Carbon::parse($l->{$tglLogbook})->format('d/m/Y') }}</td>
                <td style="border: 1px solid #000000;">{{ $userMap[$l->user_id] ?? '-' }}</td>
                <td colspan="3" style="border: 1px solid #000000;">{{ $l->kegiatan ?? $l->aktivitas ?? $l->deskripsi ?? $l->catatan ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $l->status ?? 'Tercatat' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" style="border: 1px solid #000000;">Tidak ada data logbook pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="font-weight: bold; margin-top: 12px; margin-bottom: 6px;">5. REKAP PENGAJUAN IZIN</div>
<table>
    <thead>
        <tr>
            <th style="border: 1px solid #000000; font-weight: bold;">Nama Karyawan</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Jenis Izin</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Tanggal Mulai</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Tanggal Selesai</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Alasan / Keterangan</th>
            <th style="border: 1px solid #000000; font-weight: bold;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rekapIzin as $iz)
            <tr>
                <td style="border: 1px solid #000000;">{{ $userMap[$iz->user_id] ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $iz->jenis_izin ?? $iz->jenis ?? $iz->kategori ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $iz->tanggal_mulai ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $iz->tanggal_selesai ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $iz->alasan ?? $iz->keterangan ?? '-' }}</td>
                <td style="border: 1px solid #000000;">{{ $iz->status ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" style="border: 1px solid #000000;">Tidak ada data pengajuan izin pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>
