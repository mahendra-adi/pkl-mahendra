<?php

namespace App\Exports;

use App\Models\Penduduk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PendudukExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    /**
     * Get data collection
     */
    public function collection()
    {
        return Penduduk::with([
            'kartuKeluarga.kelurahan.kecamatan',
            'agama',
            'validasi'
        ])
        ->whereHas('validasi', function($query) {
            $query->where('status_validasi', 'diterima');
        })
        ->orderBy('nik')
        ->get();
    }

    /**
     * Define headings
     */
    public function headings(): array
    {
        return [
            'NO',
            'KECAMATAN',
            'KELURAHAN',
            'NO KK',
            'NAMA LENGKAP',
            'ALAMAT',
            'NIK',
            'TEMPAT LAHIR',
            'TANGGAL LAHIR',
            'JENIS KELAMIN',
            'STATUS HUBUNGAN',
            'AGAMA'
        ];
    }

    /**
     * Map data to columns
     */
    public function map($penduduk): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $penduduk->kartuKeluarga->kelurahan->kecamatan->nama_kecamatan ?? '-',
            $penduduk->kartuKeluarga->kelurahan->nama_kelurahan ?? '-',
            $penduduk->no_kk,
            $penduduk->kartuKeluarga->nama_lengkap ?? '-',
            $penduduk->kartuKeluarga->alamat ?? '-',
            "'" . $penduduk->nik, // Prefix ' untuk prevent auto-format
            $penduduk->tempat_lahir,
            $penduduk->tanggal_lahir,
            $penduduk->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            $penduduk->status_hubungan_keluarga,
            $penduduk->agama->nama_agama ?? '-'
        ];
    }

    /**
     * Define column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 5,   // NO
            'B' => 15,  // KECAMATAN
            'C' => 15,  // KELURAHAN
            'D' => 18,  // NO KK
            'E' => 25,  // NAMA LENGKAP
            'F' => 35,  // ALAMAT
            'G' => 18,  // NIK
            'H' => 15,  // TEMPAT LAHIR
            'I' => 15,  // TANGGAL LAHIR
            'J' => 15,  // JENIS KELAMIN
            'K' => 20,  // STATUS HUBUNGAN
            'L' => 12,  // AGAMA
        ];
    }

    /**
     * Apply styles
     */
    public function styles(Worksheet $sheet)
    {
        // Style untuk header
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '667eea'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Style untuk semua data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle("A2:L{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Center align untuk kolom tertentu
        $sheet->getStyle("A2:A{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("I2:I{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("J2:J{$lastRow}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Set row height
        $sheet->getRowDimension(1)->setRowHeight(25);

        return [];
    }
}