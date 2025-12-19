<?php
// app/Exports/PayrollTemplateExport.php (UPDATED - WITH COLOR CODING)

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PayrollTemplateExport implements WithMultipleSheets
{
    protected $karyawans;
    protected $companies;
    
    public function __construct($karyawans = [], $companies = [])
    {
        $this->karyawans = $karyawans;
        $this->companies = $companies;
    }
    
    public function sheets(): array
    {
        return [
            new PayrollDataSheet(),
            new KaryawanReferenceSheet($this->karyawans),
            new CompanyReferenceSheet($this->companies),
        ];
    }
}

// ============================================================
// SHEET 1: PAYROLL DATA (FOR IMPORT)
// ============================================================
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class PayrollDataSheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function title(): string
    {
        return 'Payroll Data';
    }
    
    public function headings(): array
    {
        return [
            ['PAYROLL IMPORT TEMPLATE - FILL THIS SHEET ONLY'],
            [''],
            [],
            [
                'periode',
                'karyawan_id',
                'company_id',
                'gaji_pokok',
                'salary_type',
                'monthly_kpi',
                'overtime',
                'medical_reimbursement',
                'insentif_sholat',
                'monthly_bonus',
                'rapel',
                'tunjangan_pulsa',
                'tunjangan_kehadiran',
                'tunjangan_transport',
                'tunjangan_lainnya',
                'yearly_bonus',
                'thr',
                'other',
                'ca_corporate',
                'ca_personal',
                'ca_kehadiran',
                'pph_21',
                'bpjs_tenaga_kerja',
                'bpjs_kesehatan',
                'pph_21_deduction',
                'bpjs_tk_jht_3_7_percent',
                'bpjs_tk_jht_2_percent',
                'bpjs_tk_jkk_0_24_percent',
                'bpjs_tk_jkm_0_3_percent',
                'bpjs_tk_jp_2_percent',
                'bpjs_tk_jp_1_percent',
                'bpjs_kes_4_percent',
                'bpjs_kes_1_percent'
            ]
        ];
    }
    
    public function array(): array
    {
        return [
            [],
            [],
            [],
            // Sample data row
            [
                '2025-01',      // periode
                1,              // karyawan_id (lihat sheet Karyawans)
                1,              // company_id (lihat sheet Companies)
                5000000,        // gaji_pokok
                'gross',        // salary_type
                500000,         // monthly_kpi
                200000,         // overtime
                100000,         // medical_reimbursement
                50000,          // insentif_sholat
                0,              // monthly_bonus
                0,              // rapel
                100000,         // tunjangan_pulsa
                200000,         // tunjangan_kehadiran
                150000,         // tunjangan_transport
                0,              // tunjangan_lainnya
                0,              // yearly_bonus
                0,              // thr
                0,              // other
                0,              // ca_corporate
                0,              // ca_personal
                0,              // ca_kehadiran
                250000,         // pph_21
                0,              // bpjs_tenaga_kerja
                0,              // bpjs_kesehatan
                0,              // pph_21_deduction
                185000,         // bpjs_tk_jht_3_7_percent ⚠️ POSITIF
                100000,         // bpjs_tk_jht_2_percent ⚠️ POSITIF
                12000,          // bpjs_tk_jkk_0_24_percent ⚠️ POSITIF
                15000,          // bpjs_tk_jkm_0_3_percent ⚠️ POSITIF
                100000,         // bpjs_tk_jp_2_percent ⚠️ POSITIF
                50000,          // bpjs_tk_jp_1_percent ⚠️ POSITIF
                200000,         // bpjs_kes_4_percent ⚠️ POSITIF
                50000           // bpjs_kes_1_percent ⚠️ POSITIF
            ]
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        // Title row (A1)
        $sheet->mergeCells('A1:AG1');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FF5722']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);
        
        // Instructions row (A2)
        $sheet->mergeCells('A2:AG2');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '000000']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFF9C4']
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ]);
        $sheet->getRowDimension(2)->setRowHeight(25);
        
        // ✅ GREEN COLUMNS (Boleh +/-)
        // A-Y (periode sampai pph_21_deduction)
        $greenColumns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y'];
        foreach ($greenColumns as $col) {
            $sheet->getStyle($col.'4')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4CAF50'] // ✅ GREEN
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]);
        }
        
        // 🔴 RED COLUMNS (HARUS POSITIF - sistem auto minus)
        // Z-AG (bpjs_tk_jht_3_7_percent sampai bpjs_kes_1_percent)
        $redColumns = ['Z', 'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG'];
        foreach ($redColumns as $col) {
            $sheet->getStyle($col.'4')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F44336'] // 🔴 RED
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]);
        }
        
        $sheet->getRowDimension(4)->setRowHeight(25);
        
        // Data rows styling
        $sheet->getStyle('A5:AG100')->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ]
        ]);
        
        // ✅ Light green background for flexible columns (data area)
        $sheet->getStyle('A5:Y100')->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E8F5E9'] // Light green
            ]
        ]);
        
        // 🔴 Light red background for MUST BE POSITIVE columns (data area)
        $sheet->getStyle('Z5:AG100')->applyFromArray([
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFEBEE'] // Light red
            ]
        ]);
        
        return $sheet;
    }
    
    public function columnWidths(): array
    {
        return [
            'A' => 12,  // periode
            'B' => 15,  // karyawan_id
            'C' => 15,  // company_id
            'D' => 15,  // gaji_pokok
            'E' => 15,  // salary_type
            'F' => 15,  // monthly_kpi
            'G' => 15,  // overtime
            'H' => 20,  // medical_reimbursement
            'I' => 15,  // insentif_sholat
            'J' => 15,  // monthly_bonus
            'K' => 12,  // rapel
            'L' => 15,  // tunjangan_pulsa
            'M' => 18,  // tunjangan_kehadiran
            'N' => 18,  // tunjangan_transport
            'O' => 18,  // tunjangan_lainnya
            'P' => 15,  // yearly_bonus
            'Q' => 12,  // thr
            'R' => 12,  // other
            'S' => 15,  // ca_corporate
            'T' => 15,  // ca_personal
            'U' => 15,  // ca_kehadiran
            'V' => 12,  // pph_21
            'W' => 20,  // bpjs_tenaga_kerja
            'X' => 18,  // bpjs_kesehatan
            'Y' => 18,  // pph_21_deduction
            'Z' => 22,  // 🔴 bpjs_tk_jht_3_7_percent
            'AA' => 20, // 🔴 bpjs_tk_jht_2_percent
            'AB' => 23, // 🔴 bpjs_tk_jkk_0_24_percent
            'AC' => 22, // 🔴 bpjs_tk_jkm_0_3_percent
            'AD' => 20, // 🔴 bpjs_tk_jp_2_percent
            'AE' => 20, // 🔴 bpjs_tk_jp_1_percent
            'AF' => 18, // 🔴 bpjs_kes_4_percent
            'AG' => 18, // 🔴 bpjs_kes_1_percent
        ];
    }
}

// ============================================================
// SHEET 2: KARYAWAN REFERENCE (READ-ONLY)
// ============================================================
class KaryawanReferenceSheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $karyawans;
    
    public function __construct($karyawans)
    {
        $this->karyawans = $karyawans;
    }
    
    public function title(): string
    {
        return 'Karyawans';
    }
    
    public function headings(): array
    {
        return [
            ['KARYAWAN REFERENCE - READ ONLY'],
            ['Use the ID from this list for karyawan_id in Payroll Data sheet'],
            [],
            ['ID', 'NIK', 'Nama Lengkap', 'Email', 'Telepon', 'Join Date', 'Status']
        ];
    }
    
    public function array(): array
    {
        $data = [[], [], []];
        
        foreach ($this->karyawans as $k) {
            $data[] = [
                $k['id'],
                $k['nik'] ?? '-',
                $k['nama_lengkap'] ?? 'Unknown',
                $k['email_pribadi'] ?? '-',
                $k['telp_pribadi'] ?? '-',
                $k['join_date'] ?? '-',
                $k['status_resign'] ? 'Resign' : 'Active'
            ];
        }
        
        return $data;
    }
    
    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2E7D32']
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ]);
        
        $sheet->mergeCells('A2:G2');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'C8E6C9']
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ]);
        
        $sheet->getStyle('A4:G4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '43A047']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ]
            ]
        ]);
        
        $sheet->getProtection()->setSheet(true);
        $sheet->getProtection()->setPassword('karyawan123');
        
        return $sheet;
    }
    
    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 15,
            'C' => 30,
            'D' => 25,
            'E' => 15,
            'F' => 15,
            'G' => 10,
        ];
    }
}

// ============================================================
// SHEET 3: COMPANY REFERENCE (READ-ONLY)
// ============================================================
class CompanyReferenceSheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $companies;
    
    public function __construct($companies)
    {
        $this->companies = $companies;
    }
    
    public function title(): string
    {
        return 'Companies';
    }
    
    public function headings(): array
    {
        return [
            ['COMPANY REFERENCE - READ ONLY'],
            ['Use the ID from this list for company_id in Payroll Data sheet'],
            [],
            ['ID', 'Code', 'Company Name', 'Created At']
        ];
    }
    
    public function array(): array
    {
        $data = [[], [], []];
        
        foreach ($this->companies as $c) {
            $data[] = [
                $c['id'],
                $c['code'] ?? '-',
                $c['company_name'] ?? 'Unknown',
                isset($c['created_at']) ? date('Y-m-d', strtotime($c['created_at'])) : '-'
            ];
        }
        
        return $data;
    }
    
    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1976D2']
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ]);
        
        $sheet->mergeCells('A2:D2');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'BBDEFB']
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ]);
        
        $sheet->getStyle('A4:D4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E88E5']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN
                ]
            ]
        ]);
        
        $sheet->getProtection()->setSheet(true);
        $sheet->getProtection()->setPassword('company123');
        
        return $sheet;
    }
    
    public function columnWidths(): array
    {
        return [
            'A' => 10,
            'B' => 15,
            'C' => 40,
            'D' => 20,
        ];
    }
}