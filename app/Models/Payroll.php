<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

   
    /**
     * ✅ Accessor: Total Pendapatan (Gaji + Tunjangan + Bonus)
     */
    public function getTotalPendapatanAttribute()
    {
        return ($this->gaji_pokok ?? 0) +
               ($this->monthly_kpi ?? 0) +
               ($this->overtime ?? 0) +
               ($this->medical_reimbursement ?? 0) +
               ($this->insentif_sholat ?? 0) +
               ($this->monthly_bonus ?? 0) +
               ($this->rapel ?? 0) +
               ($this->tunjangan_pulsa ?? 0) +
               ($this->tunjangan_kehadiran ?? 0) +
               ($this->tunjangan_transport ?? 0) +
               ($this->tunjangan_lainnya ?? 0) +
               ($this->yearly_bonus ?? 0) +
               ($this->thr ?? 0);
    }
    
    /**
     * ✅ Accessor: Total Potongan (BPJS Pegawai + CA + PPH)
     */
    public function getTotalPotonganAttribute()
    {
        return ($this->bpjs_tenaga_kerja_pegawai ?? 0) +
               ($this->bpjs_kesehatan_pegawai ?? 0) +
               ($this->ca_corporate ?? 0) +
               ($this->ca_personal ?? 0) +
               ($this->ca_kehadiran ?? 0) +
               ($this->pph_21 ?? 0);
    }
    
    /**
     * ✅ Accessor: Gaji Bersih (Total Pendapatan - Total Potongan)
     */
    public function getGajiBersihAttribute()
    {
        return $this->total_pendapatan - $this->total_potongan;
    }
    
    /**
     * ✅ Accessor: Total BPJS yang dibayar Perusahaan
     */
    public function getTotalBpjsPerusahaanAttribute()
    {
        return ($this->bpjs_tenaga_kerja_perusahaan ?? 0) +
               ($this->bpjs_kesehatan_perusahaan ?? 0);
    }
    
    /**
     * ✅ Scope: Filter by Periode
     */
    public function scopePeriode($query, $periode)
    {
        return $query->where('periode', $periode);
    }
    
    /**
     * ✅ Scope: Filter by Karyawan
     */
    public function scopeKaryawanId($query, $karyawanId)
    {
        return $query->where('karyawan_id', $karyawanId);
    }
    
    /**
     * ✅ Scope: Order by Periode (Latest First)
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('periode', 'desc')
                     ->orderBy('created_at', 'desc');
    }
    
    /**
     * ✅ Helper: Format Periode untuk Display
     */
    public function getFormattedPeriodeAttribute()
    {
        // Convert "2025-01" to "Januari 2025"
        $months = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        
        [$year, $month] = explode('-', $this->periode);
        return $months[$month] . ' ' . $year;
    }
    
    /**
     * ✅ Helper: Get Breakdown Detail
     * Return array dengan detail semua komponen gaji
     */
    public function getBreakdown()
    {
        return [
            'pendapatan' => [
                'gaji_pokok' => $this->gaji_pokok ?? 0,
                'monthly_kpi' => $this->monthly_kpi ?? 0,
                'overtime' => $this->overtime ?? 0,
                'medical_reimbursement' => $this->medical_reimbursement ?? 0,
                'insentif_sholat' => $this->insentif_sholat ?? 0,
                'monthly_bonus' => $this->monthly_bonus ?? 0,
                'rapel' => $this->rapel ?? 0,
                'tunjangan_pulsa' => $this->tunjangan_pulsa ?? 0,
                'tunjangan_kehadiran' => $this->tunjangan_kehadiran ?? 0,
                'tunjangan_transport' => $this->tunjangan_transport ?? 0,
                'tunjangan_lainnya' => $this->tunjangan_lainnya ?? 0,
                'yearly_bonus' => $this->yearly_bonus ?? 0,
                'thr' => $this->thr ?? 0,
                'subtotal' => $this->total_pendapatan
            ],
            'potongan' => [
                'bpjs_tenaga_kerja_pegawai' => $this->bpjs_tenaga_kerja_pegawai ?? 0,
                'bpjs_kesehatan_pegawai' => $this->bpjs_kesehatan_pegawai ?? 0,
                'ca_corporate' => $this->ca_corporate ?? 0,
                'ca_personal' => $this->ca_personal ?? 0,
                'ca_kehadiran' => $this->ca_kehadiran ?? 0,
                'pph_21' => $this->pph_21 ?? 0,
                'subtotal' => $this->total_potongan
            ],
            'bpjs_perusahaan' => [
                'bpjs_tenaga_kerja_perusahaan' => $this->bpjs_tenaga_kerja_perusahaan ?? 0,
                'bpjs_kesehatan_perusahaan' => $this->bpjs_kesehatan_perusahaan ?? 0,
                'subtotal' => $this->total_bpjs_perusahaan
            ],
            'ringkasan' => [
                'total_pendapatan' => $this->total_pendapatan,
                'total_potongan' => $this->total_potongan,
                'gaji_bersih' => $this->gaji_bersih,
                'total_bpjs_perusahaan' => $this->total_bpjs_perusahaan,
                'total_biaya_perusahaan' => $this->gaji_bersih + $this->total_bpjs_perusahaan
            ]
        ];
    }
}
