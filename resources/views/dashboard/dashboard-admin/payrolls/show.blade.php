@extends('layouts.master')

@section('title', 'Detail Payroll')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex flex-wrap flex-stack mb-6">
        <h1 class="fw-bold my-2">
            <i class="fas fa-file-invoice-dollar text-primary"></i> Detail Payroll
        </h1>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('payrolls.edit', $payroll['id']) }}" class="btn btn-sm btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('payrolls.index') }}" class="btn btn-sm btn-light-primary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Status Card -->
    <div class="card mb-5 mb-xl-10">
        <div class="card-body pt-9 pb-0">
            <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
                <!-- Company Logo -->
                @php
                    $company = $payroll['company'] ?? null;
                    $companyLogo = $company['logo'] ?? null;
                    $companyName = $company['company_name'] ?? 'No Company';
                    $companyCode = $company['code'] ?? '-';
                    $companyInitial = !empty($companyName) ? strtoupper(substr($companyName, 0, 1)) : '?';
                    $absenUrl = env('ABSEN_URL', 'http://127.0.0.1:8000');
                @endphp
                
                <div class="me-7 mb-4">
                    <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                        @if($companyLogo)
                            <img src="{{ $absenUrl }}/storage/{{ $companyLogo }}" 
                                 alt="{{ $companyName }}"
                                 onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'symbol-label fs-2hx fw-semibold bg-light-primary text-primary\'>{{ $companyInitial }}</div>'"/>
                        @else
                            <div class="symbol-label fs-2hx fw-semibold bg-light-primary text-primary">
                                {{ $companyInitial }}
                            </div>
                        @endif
                        @if($payroll['is_released'])
                            <div class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-success rounded-circle border border-4 border-body h-20px w-20px"></div>
                        @endif
                    </div>
                </div>
                
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                        <div class="d-flex flex-column">
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-gray-900 fs-2 fw-bold me-1">
                                    {{ $karyawan['nama_lengkap'] ?? 'Unknown Employee' }}
                                </span>
                                @if($payroll['is_released'])
                                    <span class="badge badge-success">Released</span>
                                @else
                                    <span class="badge badge-warning">Draft</span>
                                @endif
                            </div>
                            <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                <span class="d-flex align-items-center text-gray-400 me-5 mb-2">
                                    <i class="fas fa-id-card me-1"></i>
                                    NIK: {{ $karyawan['nik'] ?? '-' }}
                                </span>
                                <span class="d-flex align-items-center text-gray-400 me-5 mb-2">
                                    <i class="fas fa-calendar me-1"></i>
                                    Periode: {{ date('F Y', strtotime($payroll['periode'] . '-01')) }}
                                </span>
                                @if($company)
                                    <span class="d-flex align-items-center text-gray-400 mb-2">
                                        <i class="fas fa-building me-1"></i>
                                        {{ $companyName }} 
                                        <span class="badge badge-light-primary ms-2">{{ $companyCode }}</span>
                                    </span>
                                @else
                                    <span class="d-flex align-items-center text-gray-400 mb-2">
                                        <i class="fas fa-building me-1"></i>
                                        No Company Assigned
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
                <li class="nav-item mt-2">
                    <a class="nav-link text-active-primary ms-0 me-10 py-5 active" data-bs-toggle="tab" href="#kt_tab_detail">
                        Detail Payroll
                    </a>
                </li>
                <li class="nav-item mt-2">
                    <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#kt_tab_summary">
                        Summary
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content">
        <!-- Tab Detail -->
        <div class="tab-pane fade show active" id="kt_tab_detail">
            <!-- Gaji Pokok -->
            <div class="card mb-5">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-bill-wave text-success me-2"></i>
                        Gaji Pokok
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-gray-800">Gaji Pokok</td>
                                    <td class="text-end text-gray-900 fw-bold fs-5">
                                        Rp {{ number_format($payroll['gaji_pokok'] ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Monthly Insentif -->
            <div class="card mb-5">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-award text-warning me-2"></i>
                        Monthly Insentif
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-gray-800">Monthly KPI</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['monthly_kpi'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">Overtime</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['overtime'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">Medical Reimbursement</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['medical_reimbursement'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">Insentif Sholat</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['insentif_sholat'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">Monthly Bonus</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['monthly_bonus'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">Rapel</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['rapel'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr class="bg-light-primary">
                                    <td class="fw-bolder text-primary">Total Monthly Insentif</td>
                                    <td class="text-end text-primary fw-bold fs-5">
                                        Rp {{ number_format(
                                            ($payroll['monthly_kpi'] ?? 0) + 
                                            ($payroll['overtime'] ?? 0) + 
                                            ($payroll['medical_reimbursement'] ?? 0) + 
                                            ($payroll['insentif_sholat'] ?? 0) + 
                                            ($payroll['monthly_bonus'] ?? 0) + 
                                            ($payroll['rapel'] ?? 0), 
                                            0, ',', '.'
                                        ) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Monthly Allowance -->
            <div class="card mb-5">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-hand-holding-usd text-info me-2"></i>
                        Monthly Allowance
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-gray-800">Tunjangan Pulsa</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['tunjangan_pulsa'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">Tunjangan Kehadiran</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['tunjangan_kehadiran'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">Tunjangan Transport</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['tunjangan_transport'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">Tunjangan Lainnya</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['tunjangan_lainnya'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr class="bg-light-info">
                                    <td class="fw-bolder text-info">Total Monthly Allowance</td>
                                    <td class="text-end text-info fw-bold fs-5">
                                        Rp {{ number_format(
                                            ($payroll['tunjangan_pulsa'] ?? 0) + 
                                            ($payroll['tunjangan_kehadiran'] ?? 0) + 
                                            ($payroll['tunjangan_transport'] ?? 0) + 
                                            ($payroll['tunjangan_lainnya'] ?? 0), 
                                            0, ',', '.'
                                        ) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Yearly Benefit -->
            <div class="card mb-5">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-gift text-success me-2"></i>
                        Yearly Benefit
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-gray-800">Yearly Bonus</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['yearly_bonus'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">THR</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['thr'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">Other</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['other'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr class="bg-light-success">
                                    <td class="fw-bolder text-success">Total Yearly Benefit</td>
                                    <td class="text-end text-success fw-bold fs-5">
                                        Rp {{ number_format(
                                            ($payroll['yearly_bonus'] ?? 0) + 
                                            ($payroll['thr'] ?? 0) + 
                                            ($payroll['other'] ?? 0), 
                                            0, ',', '.'
                                        ) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Potongan -->
            <div class="card mb-5">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cut text-danger me-2"></i>
                        Potongan
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-gray-800">CA Corporate</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['ca_corporate'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">CA Personal</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['ca_personal'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">CA Kehadiran</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['ca_kehadiran'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">PPh 21</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['pph_21'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr class="bg-light-danger">
                                    <td class="fw-bolder text-danger">Total Potongan</td>
                                    <td class="text-end text-danger fw-bold fs-5">
                                        Rp {{ number_format(
                                            ($payroll['ca_corporate'] ?? 0) + 
                                            ($payroll['ca_personal'] ?? 0) + 
                                            ($payroll['ca_kehadiran'] ?? 0) + 
                                            ($payroll['pph_21'] ?? 0), 
                                            0, ',', '.'
                                        ) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- BPJS -->
            <div class="card mb-5">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt text-primary me-2"></i>
                        BPJS & Pajak
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                            <thead>
                                <tr class="fw-bold text-muted bg-light">
                                    <th colspan="2">BPJS Utama</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS Tenaga Kerja</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_tenaga_kerja'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS Kesehatan</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_kesehatan'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">PPh 21 Deduction</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['pph_21_deduction'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                            <thead>
                                <tr class="fw-bold text-muted bg-light">
                                    <th colspan="2">BPJS Tenaga Kerja (Detail)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS TK - JHT 3.7%</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_tk_jht_3_7_percent'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS TK - JHT 2%</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_tk_jht_2_percent'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS TK - JKK 0.24%</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_tk_jkk_0_24_percent'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS TK - JKM 0.3%</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_tk_jkm_0_3_percent'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS TK - JP 2%</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_tk_jp_2_percent'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS TK - JP 1%</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_tk_jp_1_percent'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                            <thead>
                                <tr class="fw-bold text-muted bg-light">
                                    <th colspan="2">BPJS Kesehatan (Detail)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS Kes - 4%</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_kes_4_percent'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800">BPJS Kes - 1%</td>
                                    <td class="text-end text-gray-900">Rp {{ number_format($payroll['bpjs_kes_1_percent'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr class="bg-light-primary">
                                    <td class="fw-bolder text-primary">Total BPJS & Deduction</td>
                                    <td class="text-end text-primary fw-bold fs-5">
                                        Rp {{ number_format(
                                            ($payroll['bpjs_tenaga_kerja'] ?? 0) + 
                                            ($payroll['bpjs_kesehatan'] ?? 0) + 
                                            ($payroll['pph_21_deduction'] ?? 0), 
                                            0, ',', '.'
                                        ) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle text-secondary me-2"></i>
                        Informasi Tambahan
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="fw-bold text-gray-700 mb-2">Salary Type</label>
                                <div>
                                    @if($payroll['salary_type'] == 'gross')
                                        <span class="badge badge-light-primary">Gross</span>
                                    @elseif($payroll['salary_type'] == 'nett')
                                        <span class="badge badge-light-success">Nett</span>
                                    @else
                                        <span class="badge badge-light">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="fw-bold text-gray-700 mb-2">Status Release</label>
                                <div>
                                    @if($payroll['is_released'])
                                        <span class="badge badge-success fs-6">
                                            <i class="fas fa-check-circle me-1"></i> Released
                                        </span>
                                    @else
                                        <span class="badge badge-warning fs-6">
                                            <i class="fas fa-clock me-1"></i> Draft
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="separator my-4"></div>
                    <div class="row text-muted">
                        <div class="col-md-6">
                            <small>Dibuat: {{ date('d M Y H:i', strtotime($payroll['created_at'])) }}</small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small>Diupdate: {{ date('d M Y H:i', strtotime($payroll['updated_at'])) }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Summary -->
        <div class="tab-pane fade" id="kt_tab_summary">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calculator text-primary me-2"></i>
                        Summary Gaji
                    </h3>
                </div>
                <div class="card-body">
                    @php
                        $totalIncome = ($payroll['gaji_pokok'] ?? 0) +
                                      ($payroll['monthly_kpi'] ?? 0) +
                                      ($payroll['overtime'] ?? 0) +
                                      ($payroll['medical_reimbursement'] ?? 0) +
                                      ($payroll['insentif_sholat'] ?? 0) +
                                      ($payroll['monthly_bonus'] ?? 0) +
                                      ($payroll['rapel'] ?? 0) +
                                      ($payroll['tunjangan_pulsa'] ?? 0) +
                                      ($payroll['tunjangan_kehadiran'] ?? 0) +
                                      ($payroll['tunjangan_transport'] ?? 0) +
                                      ($payroll['tunjangan_lainnya'] ?? 0) +
                                      ($payroll['yearly_bonus'] ?? 0) +
                                      ($payroll['thr'] ?? 0) +
                                      ($payroll['other'] ?? 0);

                        $totalDeduction = ($payroll['ca_corporate'] ?? 0) +
                                         ($payroll['ca_personal'] ?? 0) +
                                         ($payroll['ca_kehadiran'] ?? 0) +
                                         ($payroll['pph_21'] ?? 0) +
                                         ($payroll['bpjs_tenaga_kerja'] ?? 0) +
                                         ($payroll['bpjs_kesehatan'] ?? 0) +
                                         ($payroll['pph_21_deduction'] ?? 0);

                        $netSalary = $totalIncome - $totalDeduction;
                    @endphp

                    <div class="table-responsive">
                        <table class="table table-row-bordered align-middle gs-0 gy-4">
                            <tbody>
                                <tr>
                                    <td class="fw-bold text-gray-800 fs-4">Total Pendapatan</td>
                                    <td class="text-end text-success fw-bold fs-3">
                                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-gray-800 fs-4">Total Potongan</td>
                                    <td class="text-end text-danger fw-bold fs-3">
                                        Rp {{ number_format($totalDeduction, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr class="bg-light-primary">
                                    <td class="fw-bolder text-primary fs-2">Gaji Bersih (Take Home Pay)</td>
                                    <td class="text-end text-primary fw-boldest fs-1">
                                        Rp {{ number_format($netSalary, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="separator my-10"></div>

                    <!-- Breakdown Chart-like Display -->
                    <div class="row g-5">
                        <div class="col-md-6">
                            <div class="border border-gray-300 border-dashed rounded p-6 bg-light-success">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50px me-5">
                                        <span class="symbol-label bg-success">
                                            <i class="fas fa-arrow-up text-white fs-1"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-gray-700 fw-semibold d-block fs-6">Total Pendapatan</span>
                                        <span class="text-success fw-bold fs-2">
                                            Rp {{ number_format($totalIncome, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border border-gray-300 border-dashed rounded p-6 bg-light-danger">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50px me-5">
                                        <span class="symbol-label bg-danger">
                                            <i class="fas fa-arrow-down text-white fs-1"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-gray-700 fw-semibold d-block fs-6">Total Potongan</span>
                                        <span class="text-danger fw-bold fs-2">
                                            Rp {{ number_format($totalDeduction, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    console.log('Payroll detail loaded');
});
</script>
@endpush
@endsection