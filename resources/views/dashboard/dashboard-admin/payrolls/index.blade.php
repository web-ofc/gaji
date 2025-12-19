@extends('layouts.master')

@section('title', 'Payroll Management')

@section('content')
<div class="d-flex flex-column flex-root">
    <div class="page d-flex flex-row flex-column-fluid">
        <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
            
            <!-- Content -->
            <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
                <!-- Toolbar -->
                <div class="toolbar" id="kt_toolbar">
                    <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                        <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                            <h1 class="d-flex text-dark fw-bold fs-3 align-items-center my-1">Payroll Management
                                <span class="h-20px border-gray-300 border-start ms-3 mx-2"></span>
                                <small class="text-muted fs-7 fw-semibold my-1 ms-1">Kelola data payroll karyawan</small>
                            </h1>
                        </div>
                    </div>
                </div>

                <!-- Post -->
                <div class="post d-flex flex-column-fluid" id="kt_post">
                    <div id="kt_content_container" class="container-fluid">
                        
                        <!-- Card -->
                        <div class="card">
                            <!-- Card header -->
                            <div class="card-header border-0 pt-6">
                                <div class="card-title">
                                    <!-- Search -->
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"/>
                                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <input type="text" id="searchInput" class="form-control form-control-solid w-350px ps-15" placeholder="Cari NIK, nama, periode..." />
                                    </div>
                                </div>
                                
                                <div class="card-toolbar">
                                    <div class="d-flex justify-content-end align-items-center gap-3" data-kt-subscription-table-toolbar="base">
                                        <!-- Filter Periode -->
                                        <div class="w-150px">
                                            <select id="filterPeriode" class="form-select form-select-solid" data-control="select2" data-placeholder="Periode" data-hide-search="true">
                                                <option value="">Semua Periode</option>
                                            </select>
                                        </div>
                                        
                                        <!-- Filter Company -->
                                        <div class="w-200px">
                                            <select id="filterCompany" class="form-select form-select-solid" data-control="select2" data-placeholder="Company">
                                                <option value="">Semua Company</option>
                                            </select>
                                        </div>
                                        
                                        <!-- Per Page -->
                                        <div class="w-100px">
                                            <select id="perPage" class="form-select form-select-solid" data-control="select2" data-hide-search="true">
                                                <option value="10">10</option>
                                                <option value="25" selected>25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="all">All</option>
                                            </select>
                                        </div>
                                        
                                        <!-- Export Button -->
                                        <button type="button" id="btnExport" class="btn btn-light-success">
                                            <span class="svg-icon svg-icon-2">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z" fill="currentColor"/>
                                                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            Export CSV
                                        </button>
                                        
                                        <!-- Refresh Button -->
                                        <button type="button" id="btnRefresh" class="btn btn-light-primary">
                                            <span class="svg-icon svg-icon-2">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path d="M14.5 20.7259C14.6 21.2259 14.2 21.826 13.7 21.926C13.2 22.026 12.6 22.0259 12.1 22.0259C9.5 22.0259 6.9 21.0259 5 19.1259C1.4 15.5259 1.09998 9.72592 4.29998 5.82592L5.70001 7.22595C3.30001 10.3259 3.59999 14.8259 6.39999 17.7259C8.19999 19.5259 10.8 20.426 13.4 19.926C13.9 19.826 14.4 20.2259 14.5 20.7259ZM18.4 16.8259L19.8 18.2259C22.9 14.3259 22.7 8.52593 19 4.92593C16.7 2.62593 13.5 1.62594 10.3 2.12594C9.79998 2.22594 9.4 2.72595 9.5 3.22595C9.6 3.72595 10.1 4.12594 10.6 4.02594C13.1 3.62594 15.7 4.42595 17.6 6.22595C20.5 9.22595 20.7 13.7259 18.4 16.8259Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M2 3.62592H7C7.6 3.62592 8 4.02592 8 4.62592V9.62589L2 3.62592ZM16 14.4259V19.4259C16 20.0259 16.4 20.4259 17 20.4259H22L16 14.4259Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            Refresh
                                        </button>

                                         <!-- Import Button -->
                                        <a href="{{ route('payrolls.import') }}" class="btn btn-light-success">
                                            <span class="svg-icon svg-icon-2">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z" fill="currentColor"/>
                                                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            Import Excel
                                        </a>
                                        
                                        <!-- Add Button -->
                                        <a href="{{ route('payrolls.create') }}" class="btn btn-primary">
                                            <span class="svg-icon svg-icon-2">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor"/>
                                                    <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            Tambah Payroll
                                        </a>
                                        
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Card body -->
                            <div class="card-body pt-0">
                                <!-- Loading indicator -->
                                <div id="loadingIndicator" class="text-center py-15" style="display: none;">
                                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="text-gray-600 fs-6 fw-semibold mt-5">Loading payroll data...</p>
                                </div>
                                
                                <!-- Table -->
                                <!-- Table with horizontal scroll -->
                                <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
                                    <table id="payrollTable" class="table table-hover table-striped table-bordered table-sm">
                                        <thead class="sticky-top bg-light">
                                            <tr>
                                                <th rowspan="2" class="text-center align-middle" style="min-width: 50px;">#</th>
                                                <th rowspan="2" class="text-center align-middle" style="min-width: 100px;">Periode</th>
                                                <th rowspan="2" class="text-center align-middle" style="min-width: 120px;">NIK</th>
                                                <th rowspan="2" class="text-center align-middle" style="min-width: 200px;">Nama Karyawan</th>
                                                <th rowspan="2" class="text-center align-middle" style="min-width: 150px;">Company</th>
                                                <th rowspan="2" class="text-center align-middle" style="min-width: 120px;">Gaji Pokok</th>
                                                
                                                <!-- Monthly Insentif -->
                                                <th colspan="4" class="text-center">Monthly Insentif</th>
                                                
                                                <!-- Monthly Allowance -->
                                                <th colspan="4" class="text-center">Monthly Allowance</th>
                                                
                                                <!-- Yearly Benefit -->
                                                <th colspan="3" class="text-center">Yearly Benefit</th>
                                                
                                                <!-- Potongan -->
                                                <th colspan="4" class="text-center">Potongan</th>
                                                
                                                <!-- BPJS TK-->
                                                <th colspan="9" class="text-center">BPJS TK</th>

                                                <!-- BPJS KES-->
                                                <th colspan="2" class="text-center">BPJS KES</th>
                                                
                                                <th rowspan="2" class="text-center align-middle" style="min-width: 120px;">Actions</th>
                                            </tr>
                                            <tr>
                                                <!-- Monthly Insentif Detail -->
                                                <th class="text-end" style="min-width: 120px;">Monthly KPI</th>
                                                <th class="text-end" style="min-width: 120px;">Overtime</th>
                                                <th class="text-end" style="min-width: 120px;">Medical</th>
                                                <th class="text-end" style="min-width: 120px;">Insentif Sholat</th>
                                                
                                                <!-- Monthly Allowance Detail -->
                                                <th class="text-end" style="min-width: 120px;">Tunj. Pulsa</th>
                                                <th class="text-end" style="min-width: 120px;">Tunj. Kehadiran</th>
                                                <th class="text-end" style="min-width: 120px;">Tunj. Transport</th>
                                                <th class="text-end" style="min-width: 120px;">Tunj. Lainnya</th>
                                                
                                                <!-- Yearly Benefit Detail -->
                                                <th class="text-end" style="min-width: 120px;">Yearly Bonus</th>
                                                <th class="text-end" style="min-width: 120px;">THR</th>
                                                <th class="text-end" style="min-width: 120px;">Other</th>
                                                
                                                <!-- Potongan Detail -->
                                                <th class="text-end" style="min-width: 120px;">CA Corporate</th>
                                                <th class="text-end" style="min-width: 120px;">CA Personal</th>
                                                <th class="text-end" style="min-width: 120px;">CA Kehadiran</th>
                                                <th class="text-end" style="min-width: 120px;">PPh 21</th>
                                                
                                                <!-- BPJS Detail -->
                                                <th class="text-end" style="min-width: 120px;">BPJS TK</th>
                                                <th class="text-end" style="min-width: 120px;">BPJS Kes</th>
                                                <th class="text-end" style="min-width: 120px;">PPh 21 Ded</th>
                                                <th class="text-end" style="min-width: 120px;">TK JHT 3.7%</th>
                                                <th class="text-end" style="min-width: 120px;">TK JHT 2%</th>
                                                <th class="text-end" style="min-width: 120px;">TK JKK 0.24%</th>
                                                <th class="text-end" style="min-width: 120px;">TK JKM 0.3%</th>
                                                <th class="text-end" style="min-width: 120px;">TK JP 2%</th>
                                                <th class="text-end" style="min-width: 120px;">TK JP 1%</th>
                                                <th class="text-end" style="min-width: 120px;">Kes 4%</th>
                                                <th class="text-end" style="min-width: 120px;">Kes 1%</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data will be loaded via AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Pagination -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p id="paginationInfo" class="text-muted"></p>
                                    </div>
                                    <div class="col-md-6">
                                        <nav>
                                            <ul id="pagination" class="pagination justify-content-end">
                                                <!-- Pagination will be generated via JS -->
                                            </ul>
                                        </nav>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fw-bold">Konfirmasi Hapus</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor"/>
                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor"/>
                        </svg>
                    </span>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <div class="fw-semibold text-gray-600">
                    <p>Apakah Anda yakin ingin menghapus payroll ini?</p>
                    <p id="deleteInfo" class="text-muted fs-7 mt-3"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">
                    <span class="indicator-label">Hapus</span>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentPage = 1;
let currentPerPage = 25;
let currentPeriode = '';
let currentCompany = '';
let currentSearch = '';
let deletePayrollId = null;
let allData = [];
let isVirtualScroll = false;
let visibleStartIndex = 0;
let visibleEndIndex = 25;
let virtualBuffer = 50;

/**
 * Load periodes untuk filter dropdown
 */
function loadPeriodes() {
    $.ajax({
        url: '/api/payrolls/periodes',
        method: 'GET',
        success: function(response) {
            if (response.success && response.data.length > 0) {
                let options = '<option value="">Semua Periode</option>';
                response.data.forEach(function(periode) {
                    options += `<option value="${periode}">${periode}</option>`;
                });
                $('#filterPeriode').html(options);
            }
        },
        error: function(xhr) {
            console.error('Error loading periodes:', xhr);
        }
    });
}

/**
 * Load companies untuk filter dropdown
 */
function loadCompanies() {
    $.ajax({
        url: '/api/attendance/companies-minimal',
        method: 'GET',
        success: function(response) {
            if (response.success && response.data.length > 0) {
                let options = '<option value="">Semua Company</option>';
                response.data.forEach(function(company) {
                    options += `<option value="${company.id}">${company.company_name} (${company.code})</option>`;
                });
                $('#filterCompany').html(options);
            }
        },
        error: function(xhr) {
            console.error('Error loading companies:', xhr);
        }
    });
}

$(document).ready(function() {
    loadPeriodes();
    loadCompanies();
    loadPayrollData();
    
    $('#filterPeriode').change(function() {
        currentPeriode = $(this).val();
        currentPage = 1;
        loadPayrollData();
    });
    
    $('#filterCompany').change(function() {
        currentCompany = $(this).val();
        currentPage = 1;
        loadPayrollData();
    });
    
    $('#perPage').change(function() {
        currentPerPage = $(this).val();
        currentPage = 1;
        
        if (currentPerPage === 'all') {
            isVirtualScroll = true;
            visibleStartIndex = 0;
            visibleEndIndex = virtualBuffer;
        } else {
            isVirtualScroll = false;
        }
        
        loadPayrollData();
    });
    
    let searchTimeout;
    $('#searchInput').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            currentSearch = $('#searchInput').val();
            currentPage = 1;
            loadPayrollData();
        }, 500);
    });
    
    $('#btnRefresh').click(function() {
        loadPayrollData();
    });
    
    $('#btnExport').click(function() {
        exportToExcel();
    });
    
    $('#confirmDelete').click(function() {
        deletePayroll(deletePayrollId);
    });
});

function loadPeriodes() {
    $.ajax({
        url: '/api/payrolls/periodes',
        method: 'GET',
        success: function(response) {
            if (response.success && response.data.length > 0) {
                let options = '<option value="">Semua Periode</option>';
                response.data.forEach(function(periode) {
                    options += `<option value="${periode}">${periode}</option>`;
                });
                $('#filterPeriode').html(options);
            }
        },
        error: function(xhr) {
            console.error('Error loading periodes:', xhr);
        }
    });
}

function renderVirtualScroll() {
    if (allData.length === 0) {
        renderTableData([]);
        $('#paginationInfo').text('Tidak ada data');
        $('#pagination').html('');
        return;
    }
    
    let visibleData = allData.slice(visibleStartIndex, visibleEndIndex);
    renderTableData(visibleData, visibleStartIndex);
    
    $('#paginationInfo').text(`Menampilkan ${visibleStartIndex + 1} - ${Math.min(visibleEndIndex, allData.length)} dari ${allData.length} data `);
    $('#pagination').html('');
}

function setupScrollListener() {
    let $tableContainer = $('.table-responsive');
    
    $tableContainer.off('scroll');
    
    $tableContainer.on('scroll', function() {
        if (!isVirtualScroll) return;
        
        let scrollTop = $(this).scrollTop();
        let scrollHeight = $(this)[0].scrollHeight;
        let clientHeight = $(this).height();
        
        if (scrollTop + clientHeight >= scrollHeight - 100) {
            if (visibleEndIndex < allData.length) {
                visibleEndIndex = Math.min(visibleEndIndex + 25, allData.length);
                renderVirtualScroll();
            }
        }
        
        if (scrollTop === 0 && visibleStartIndex > 0) {
            visibleStartIndex = Math.max(visibleStartIndex - 25, 0);
            visibleEndIndex = visibleStartIndex + virtualBuffer;
            renderVirtualScroll();
            $(this).scrollTop(100);
        }
    });
}

function loadPayrollData() {
    $('#loadingIndicator').show();
    $('#payrollTable tbody').html('');
    
    let params = {
        page: currentPage,
        per_page: isVirtualScroll ? 9999 : currentPerPage
    };
    
    if (currentPeriode) {
        params.periode = currentPeriode;
    }
    
    if (currentCompany) {
        params.company_id = currentCompany;
    }
    
    if (currentSearch) {
        params.search = currentSearch;
    }
    
    $.ajax({
        url: '/api/payrolls',
        method: 'GET',
        data: params,
        success: function(response) {
            $('#loadingIndicator').hide();
            
            if (response.success) {
                allData = response.data;
                
                if (isVirtualScroll) {
                    renderVirtualScroll();
                    setupScrollListener();
                } else {
                    let startIndex = (response.meta.current_page - 1) * response.meta.per_page;
                    renderTableData(response.data, startIndex);
                    renderPagination(response.meta);
                }
            } else {
                showError('Gagal memuat data payroll');
            }
        },
        error: function(xhr) {
            $('#loadingIndicator').hide();
            showError('Error: ' + (xhr.responseJSON?.message || 'Gagal memuat data'));
        }
    });
}

function renderTableData(data, startIndex = 0) {
    let html = '';
    
    if (data.length === 0) {
        html = `
            <tr>
                <td colspan="31" class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Tidak ada data payroll</p>
                </td>
            </tr>
        `;
    } else {
        data.forEach(function(p, index) {
            let karyawanNama = p.karyawan?.nama_lengkap || '-';
            let karyawanNik = p.karyawan?.nik || '-';
            let companyName = p.company?.company_name || '-';
            let companyCode = p.company?.code || '';
            
            html += `
                <tr>
                    <td class="text-center">${startIndex + index + 1}</td>
                    <td class="text-center"><strong>${p.periode}</strong></td>
                    <td>${karyawanNik}</td>
                    <td>${karyawanNama}</td>
                    <td>${companyName}${companyCode ? ' (' + companyCode + ')' : ''}</td>
                    <td class="text-end">${formatRupiah(p.gaji_pokok)}</td>
                    
                    <!-- Monthly Insentif -->
                    <td class="text-end">${formatRupiah(p.monthly_kpi)}</td>
                    <td class="text-end">${formatRupiah(p.overtime)}</td>
                    <td class="text-end">${formatRupiah(p.medical_reimbursement)}</td>
                    <td class="text-end">${formatRupiah(p.insentif_sholat)}</td>
                    
                    <!-- Monthly Allowance -->
                    <td class="text-end">${formatRupiah(p.tunjangan_pulsa)}</td>
                    <td class="text-end">${formatRupiah(p.tunjangan_kehadiran)}</td>
                    <td class="text-end">${formatRupiah(p.tunjangan_transport)}</td>
                    <td class="text-end">${formatRupiah(p.tunjangan_lainnya)}</td>
                    
                    <!-- Yearly Benefit -->
                    <td class="text-end">${formatRupiah(p.yearly_bonus)}</td>
                    <td class="text-end">${formatRupiah(p.thr)}</td>
                    <td class="text-end">${formatRupiah(p.other)}</td>
                    
                    <!-- Potongan -->
                    <td class="text-end">${formatRupiah(p.ca_corporate)}</td>
                    <td class="text-end">${formatRupiah(p.ca_personal)}</td>
                    <td class="text-end">${formatRupiah(p.ca_kehadiran)}</td>
                    <td class="text-end">${formatRupiah(p.pph_21)}</td>
                    
                    <!-- BPJS -->
                    <td class="text-end">${formatRupiah(p.bpjs_tenaga_kerja)}</td>
                    <td class="text-end">${formatRupiah(p.bpjs_kesehatan)}</td>
                    <td class="text-end">${formatRupiah(p.pph_21_deduction)}</td>
                    <td class="text-end">${formatRupiah(p.bpjs_tk_jht_3_7_percent)}</td>
                    <td class="text-end">${formatRupiah(p.bpjs_tk_jht_2_percent)}</td>
                    <td class="text-end">${formatRupiah(p.bpjs_tk_jkk_0_24_percent)}</td>
                    <td class="text-end">${formatRupiah(p.bpjs_tk_jkm_0_3_percent)}</td>
                    <td class="text-end">${formatRupiah(p.bpjs_tk_jp_2_percent)}</td>
                    <td class="text-end">${formatRupiah(p.bpjs_tk_jp_1_percent)}</td>
                    <td class="text-end">${formatRupiah(p.bpjs_kes_4_percent)}</td>
                    <td class="text-end">${formatRupiah(p.bpjs_kes_1_percent)}</td>
                    
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="/payrolls/${p.id}" class="btn btn-info btn-sm" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/payrolls/${p.id}/edit" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete(${p.id}, '${p.periode}', '${karyawanNama}')" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });
    }
    
    $('#payrollTable tbody').html(html);
}

function renderPagination(meta) {
    let infoText = `Menampilkan ${(meta.current_page - 1) * meta.per_page + 1} - ${Math.min(meta.current_page * meta.per_page, meta.total)} dari ${meta.total} data`;
    $('#paginationInfo').text(infoText);
    
    let html = '';
    
    html += `
        <li class="page-item ${meta.current_page === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${meta.current_page - 1}); return false;">Previous</a>
        </li>
    `;
    
    let startPage = Math.max(1, meta.current_page - 2);
    let endPage = Math.min(meta.last_page, meta.current_page + 2);
    
    if (startPage > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(1); return false;">1</a></li>`;
        if (startPage > 2) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }
    
    for (let i = startPage; i <= endPage; i++) {
        html += `
            <li class="page-item ${i === meta.current_page ? 'active' : ''}">
                <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
            </li>
        `;
    }
    
    if (endPage < meta.last_page) {
        if (endPage < meta.last_page - 1) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        html += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(${meta.last_page}); return false;">${meta.last_page}</a></li>`;
    }
    
    html += `
        <li class="page-item ${meta.current_page === meta.last_page ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${meta.current_page + 1}); return false;">Next</a>
        </li>
    `;
    
    $('#pagination').html(html);
}

function changePage(page) {
    currentPage = page;
    loadPayrollData();
}

function exportToExcel() {
    if (allData.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Data',
            text: 'Tidak ada data untuk di-export',
            confirmButtonColor: '#3085d6'
        });
        return;
    }
    
    // Simpan jumlah record untuk ditampilkan
    let totalRecords = allData.length;
    
    // Header CSV lengkap sesuai kolom tabel
    let csv = 'No,Periode,NIK,Nama Karyawan,Company,Gaji Pokok,';
    
    // Monthly Insentif
    csv += 'Monthly KPI,Overtime,Medical Reimbursement,Insentif Sholat,';
    
    // Monthly Allowance
    csv += 'Tunj. Pulsa,Tunj. Kehadiran,Tunj. Transport,Tunj. Lainnya,';
    
    // Yearly Benefit
    csv += 'Yearly Bonus,THR,Other,';
    
    // Potongan
    csv += 'CA Corporate,CA Personal,CA Kehadiran,PPh 21,';
    
    // BPJS
    csv += 'BPJS TK,BPJS Kes,PPh 21 Deduction,';
    csv += 'TK JHT 3.7%,TK JHT 2%,TK JKK 0.24%,TK JKM 0.3%,TK JP 2%,TK JP 1%,';
    csv += 'Kes 4%,Kes 1%,Take Home Pay\n';
    
    // Data rows
    allData.forEach(function(p, index) {
        let karyawanNik = p.karyawan?.nik || '-';
        let karyawanNama = p.karyawan?.nama_lengkap || '-';
        let companyName = p.company?.company_name || '-';
        let companyCode = p.company?.code || '';
        let companyDisplay = companyCode ? `${companyName} (${companyCode})` : companyName;
        
        // Escape comma dan quotes dalam data
        companyDisplay = `"${companyDisplay.replace(/"/g, '""')}"`;
        karyawanNama = `"${karyawanNama.replace(/"/g, '""')}"`;
        
        csv += `${index + 1},`;
        csv += `${p.periode},`;
        csv += `${karyawanNik},`;
        csv += `${karyawanNama},`;
        csv += `${companyDisplay},`;
        csv += `${p.gaji_pokok || 0},`;
        
        // Monthly Insentif
        csv += `${p.monthly_kpi || 0},`;
        csv += `${p.overtime || 0},`;
        csv += `${p.medical_reimbursement || 0},`;
        csv += `${p.insentif_sholat || 0},`;
        
        // Monthly Allowance
        csv += `${p.tunjangan_pulsa || 0},`;
        csv += `${p.tunjangan_kehadiran || 0},`;
        csv += `${p.tunjangan_transport || 0},`;
        csv += `${p.tunjangan_lainnya || 0},`;
        
        // Yearly Benefit
        csv += `${p.yearly_bonus || 0},`;
        csv += `${p.thr || 0},`;
        csv += `${p.other || 0},`;
        
        // Potongan
        csv += `${p.ca_corporate || 0},`;
        csv += `${p.ca_personal || 0},`;
        csv += `${p.ca_kehadiran || 0},`;
        csv += `${p.pph_21 || 0},`;
        
        // BPJS
        csv += `${p.bpjs_tenaga_kerja || 0},`;
        csv += `${p.bpjs_kesehatan || 0},`;
        csv += `${p.pph_21_deduction || 0},`;
        csv += `${p.bpjs_tk_jht_3_7_percent || 0},`;
        csv += `${p.bpjs_tk_jht_2_percent || 0},`;
        csv += `${p.bpjs_tk_jkk_0_24_percent || 0},`;
        csv += `${p.bpjs_tk_jkm_0_3_percent || 0},`;
        csv += `${p.bpjs_tk_jp_2_percent || 0},`;
        csv += `${p.bpjs_tk_jp_1_percent || 0},`;
        csv += `${p.bpjs_kes_4_percent || 0},`;
        csv += `${p.bpjs_kes_1_percent || 0},`;
        csv += `${p.take_home_pay || 0}\n`;
    });
    
    // Add UTF-8 BOM for Excel compatibility
    let BOM = '\uFEFF';
    let blob = new Blob([BOM + csv], { type: 'text/csv;charset=utf-8;' });
    let url = window.URL.createObjectURL(blob);
    let a = document.createElement('a');
    a.href = url;
    
    // Filename dengan filter info
    let filename = 'payroll_export';
    if (currentPeriode) filename += `_${currentPeriode}`;
    if (currentCompany) filename += `_company${currentCompany}`;
    filename += `_${new Date().toISOString().split('T')[0]}.csv`;
    
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
    
    // Show success message
    Swal.fire({
        icon: 'success',
        title: 'Export Berhasil!',
        html: `
            <div class="text-center">
                <p class="mb-3 fs-5"><strong>${totalRecords} record</strong> telah berhasil di-export</p>
                <p class="text-muted mb-0" style="font-size: 0.875rem;">
                    <i class="ki-duotone ki-file-down fs-4 me-1">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    File: <code>${filename}</code>
                </p>
            </div>
        `,
        confirmButtonText: 'Tutup',
        confirmButtonColor: '#3085d6'
    });
}
function confirmDelete(id, periode, karyawanNama) {
    deletePayrollId = id;
    $('#deleteInfo').html(`<strong>Periode:</strong> ${periode}<br><strong>Karyawan:</strong> ${karyawanNama}`);
    $('#deleteModal').modal('show');
}

function deletePayroll(id) {
    $.ajax({
        url: `/api/payrolls/${id}`,
        method: 'DELETE',
        success: function(response) {
            $('#deleteModal').modal('hide');
            
            if (response.success) {
                showSuccess('Payroll berhasil dihapus');
                loadPayrollData();
            } else {
                showError(response.message || 'Gagal menghapus payroll');
            }
        },
        error: function(xhr) {
            $('#deleteModal').modal('hide');
            showError('Error: ' + (xhr.responseJSON?.message || 'Gagal menghapus payroll'));
        }
    });
}

function formatRupiah(number) {
    if (number === 0 || number === null || number === undefined) return '-';
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
}

function showSuccess(message) {
    alert(message);
}

function showError(message) {
    alert(message);
}
</script>
@endpush

@push('styles')
<style>
.table-responsive {
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
}

#payrollTable {
    margin-bottom: 0;
    font-size: 0.875rem;
}

#payrollTable thead th {
    background-color: #ffffff;
    color: #212529;
    border: 1px solid #dee2e6;
    font-weight: 600;
    white-space: nowrap;
    position: sticky;
    top: 0;
    z-index: 10;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1);
}

#payrollTable tbody td {
    white-space: nowrap;
    vertical-align: middle;
}

#payrollTable tbody tr:hover {
    background-color: #f8f9fa;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

#loadingIndicator {
    min-height: 200px;
}

/* Sticky first columns */
#payrollTable thead th:nth-child(1),
#payrollTable thead th:nth-child(2),
#payrollTable thead th:nth-child(3),
#payrollTable thead th:nth-child(4),
#payrollTable thead th:nth-child(5),
#payrollTable tbody td:nth-child(1),
#payrollTable tbody td:nth-child(2),
#payrollTable tbody td:nth-child(3),
#payrollTable tbody td:nth-child(4),
#payrollTable tbody td:nth-child(5) {
    position: sticky;
    background-color: white;
    z-index: 5;
}

#payrollTable thead th:nth-child(1),
#payrollTable tbody td:nth-child(1) {
    left: 0;
}

#payrollTable thead th:nth-child(2),
#payrollTable tbody td:nth-child(2) {
    left: 50px;
}

#payrollTable thead th:nth-child(3),
#payrollTable tbody td:nth-child(3) {
    left: 150px;
}

#payrollTable thead th:nth-child(4),
#payrollTable tbody td:nth-child(4) {
    left: 270px;
}

#payrollTable thead th:nth-child(5),
#payrollTable tbody td:nth-child(5) {
    left: 470px;
}

#payrollTable thead th:nth-child(1),
#payrollTable thead th:nth-child(2),
#payrollTable thead th:nth-child(3),
#payrollTable thead th:nth-child(4),
#payrollTable thead th:nth-child(5) {
    background-color: #ffffff !important;
    box-shadow: 2px 0 2px -1px rgba(0, 0, 0, 0.1);
}
</style>
@endpush
@endsection