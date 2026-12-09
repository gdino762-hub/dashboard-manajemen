<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DashboardRekapExport implements FromView, ShouldAutoSize
{
    protected array $data;
    protected int|string $bulan;
    protected int $tahun;

    /**
     * Inisialisasi data ekspor rekap beserta periode filter bulan dan tahun.
     */
    public function __construct(array $data, int|string|null $bulan = null, ?int $tahun = null)
    {
        $this->bulan = $bulan ?? ($data['bulan'] ?? 'semua');
        $this->tahun = $tahun ?? (int) ($data['tahun'] ?? now('Asia/Jakarta')->year);
        $this->data = array_merge($data, [
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
        ]);
    }

    public function view(): View
    {
        return view('dashboard.export_excel', $this->data);
    }
}