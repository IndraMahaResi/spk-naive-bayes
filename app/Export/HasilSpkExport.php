<?php

namespace App\Exports;

use App\Models\HasilSpk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HasilSpkExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $userId;
    protected $search;

    public function __construct($userId, $search = null)
    {
        $this->userId = $userId;
        $this->search = $search;
    }

    public function collection()
    {
        $query = HasilSpk::where('user_id', $this->userId)
            ->with('alternatif');

        if ($this->search) {
            $query->whereHas('alternatif', function($q) {
                $q->where('nama_alternatif', 'like', "%{$this->search}%")
                  ->orWhere('kode_alternatif', 'like', "%{$this->search}%");
            });
        }

        return $query->orderBy('probabilitas_positif', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Alternatif',
            'Nama Alternatif',
            'Probabilitas Layak (%)',
            'Probabilitas Tidak Layak (%)',
            'Keputusan',
            'Confidence Level (%)',
            'Tanggal Perhitungan'
        ];
    }

    public function map($hasil): array
    {
        return [
            $hasil->alternatif->kode_alternatif,
            $hasil->alternatif->nama_alternatif,
            number_format($hasil->probabilitas_positif * 100, 2),
            number_format($hasil->probabilitas_negatif * 100, 2),
            $hasil->keputusan,
            number_format($hasil->confidence, 2),
            $hasil->created_at->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF2E7D32']
                ],
                'font' => ['color' => ['argb' => 'FFFFFFFF']]
            ],
            'A' => ['width' => 20],
            'B' => ['width' => 30],
            'C' => ['width' => 25],
            'D' => ['width' => 25],
            'E' => ['width' => 15],
            'F' => ['width' => 20],
            'G' => ['width' => 25]
        ];
    }
}