@extends('layouts.master')

@section('title', 'Import Payroll')

@section('content')
<div class="d-flex flex-column flex-root">
    <div class="page d-flex flex-row flex-column-fluid">
        <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
            
            <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
                <!-- Toolbar -->
                <div class="toolbar" id="kt_toolbar">
                    <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                        <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                            <h1 class="d-flex text-dark fw-bold fs-3 align-items-center my-1">Import Payroll
                                <span class="h-20px border-gray-300 border-start ms-3 mx-2"></span>
                                <small class="text-muted fs-7 fw-semibold my-1 ms-1">Upload Excel untuk import data payroll</small>
                            </h1>
                        </div>
                        <div class="d-flex align-items-center gap-2 gap-lg-3">
                            <a href="{{ route('payrolls.index') }}" class="btn btn-sm btn-light">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Post -->
                <div class="post d-flex flex-column-fluid" id="kt_post">
                    <div id="kt_content_container" class="container-fluid">
                        
                        <!-- Upload Card -->
                        <div class="card mb-5" id="uploadCard">
                            <div class="card-header">
                                <h3 class="card-title">📁 Upload File Excel</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <form id="uploadForm" enctype="multipart/form-data">
                                            <div class="mb-4">
                                                <label class="form-label fw-bold">Pilih File Excel</label>
                                                <input type="file" id="excelFile" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                                                <div class="form-text">Format: .xlsx, .xls, .csv (Max 10MB)</div>
                                            </div>
                                            
                                            <div class="d-flex gap-3">
                                                <button type="submit" class="btn btn-primary" id="btnValidate">
                                                    <i class="fas fa-check-circle"></i> Validasi File
                                                </button>
                                                <button type="button" class="btn btn-light-success" onclick="downloadTemplate()">
                                                    <i class="fas fa-download"></i> Download Template
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="bg-light-info p-4 rounded">
                                            <h5 class="fw-bold mb-3">📋 Format Excel</h5>
                                            <ul class="mb-0" style="font-size: 0.9rem;">
                                                <li><strong>periode:</strong> YYYY-MM (Required)</li>
                                                <li><strong>karyawan_id:</strong> ID dari sheet Karyawans (Required)</li>
                                                <li><strong>company_id:</strong> ID dari sheet Companies (Optional)</li>
                                                <li>Field numerik: angka positif</li>
                                                <li><strong>salary_type:</strong> gross/nett</li>
                                            </ul>
                                            <div class="alert alert-warning mt-3 mb-0" style="font-size: 0.85rem;">
                                                <i class="fas fa-info-circle"></i> <strong>Penting:</strong> Template punya 3 sheets - gunakan sheet "Karyawans" dan "Companies" untuk cek ID
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Validation Results Card -->
                        <div class="card" id="resultsCard" style="display: none;">
                            <div class="card-header">
                                <h3 class="card-title">📊 Hasil Validasi</h3>
                            </div>
                            <div class="card-body">
                                <!-- Summary (Clickable Cards) -->
                                <div class="row mb-5" id="summarySection">
                                    <div class="col-md-4">
                                        <div class="card bg-light-primary card-summary">
                                            <div class="card-body text-center">
                                                <h1 class="fw-bold text-primary" id="totalRows">0</h1>
                                                <p class="text-muted mb-0">Total Baris</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-light-success card-summary clickable" onclick="showValidData()" style="cursor: pointer;">
                                            <div class="card-body text-center">
                                                <h1 class="fw-bold text-success" id="validRows">0</h1>
                                                <p class="text-muted mb-0">Baris Valid</p>
                                                <small class="text-success"><i class="fas fa-hand-pointer"></i> Klik untuk lihat</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-light-danger card-summary clickable" onclick="showErrorData()" style="cursor: pointer;">
                                            <div class="card-body text-center">
                                                <h1 class="fw-bold text-danger" id="errorRows">0</h1>
                                                <p class="text-muted mb-0">Baris Error</p>
                                                <small class="text-danger"><i class="fas fa-hand-pointer"></i> Klik untuk lihat</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Error List -->
                                <div id="errorSection" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h4 class="text-danger mb-0">⚠️ Error Ditemukan</h4>
                                        <button type="button" class="btn btn-sm btn-light-danger" onclick="downloadErrors()">
                                            <i class="fas fa-download"></i> Download Error Report
                                        </button>
                                    </div>
                                    
                                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                        <table class="table table-bordered table-sm">
                                            <thead class="table-light sticky-top">
                                                <tr>
                                                    <th style="width: 80px;">Baris</th>
                                                    <th style="width: 120px;">Periode</th>
                                                    <th style="width: 120px;">Karyawan ID</th>
                                                    <th style="width: 120px;">Company ID</th>
                                                    <th>Error Messages</th>
                                                </tr>
                                            </thead>
                                            <tbody id="errorTableBody"></tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                <!-- Success Preview with DataTable -->
                                <div id="successSection" style="display: none;">
                                    <h4 class="text-success mb-3">✅ Data Valid</h4>
                                    
                                    <!-- Show Entries & Search -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <label class="mb-0">Show</label>
                                            <select id="entriesPerPage" class="form-select form-select-sm" style="width: auto;">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select>
                                            <label class="mb-0">entries</label>
                                        </div>
                                        <div>
                                            <input type="text" id="searchTable" class="form-control form-control-sm" placeholder="🔍 Search..." style="width: 200px;">
                                        </div>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm table-hover" id="previewTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 50px;">#</th>
                                                    <th>Periode</th>
                                                    <th>Karyawan (ID)</th>
                                                    <th>Company (ID)</th>
                                                    <th class="text-end">Gaji Pokok</th>
                                                    <th class="text-end">Monthly KPI</th>
                                                    <th class="text-end">Total Income</th>
                                                </tr>
                                            </thead>
                                            <tbody id="previewTableBody"></tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- Pagination -->
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div id="tableInfo" class="text-muted"></div>
                                        <ul class="pagination pagination-sm mb-0" id="tablePagination"></ul>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="d-flex gap-3 mt-5">
                                    <button type="button" class="btn btn-success" id="btnImport" style="display: none;" onclick="processImport()">
                                        <i class="fas fa-check"></i> Import Data Valid (<span id="validCount">0</span> baris)
                                    </button>
                                    <button type="button" class="btn btn-light" onclick="resetForm()">
                                        <i class="fas fa-redo"></i> Upload File Baru
                                    </button>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let validationErrors = [];
let allValidData = [];
let currentPage = 1;
let entriesPerPage = 10;
let filteredData = [];

$(document).ready(function() {
    $('#uploadForm').on('submit', function(e) {
        e.preventDefault();
        validateFile();
    });
    
    $('#entriesPerPage').on('change', function() {
        entriesPerPage = parseInt($(this).val());
        currentPage = 1;
        renderTable();
    });
    
    let searchTimeout;
    $('#searchTable').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            renderTable();
        }, 300);
    });
});

function validateFile() {
    const fileInput = $('#excelFile')[0];
    
    if (!fileInput.files.length) {
        Swal.fire('Error', 'Pilih file Excel terlebih dahulu', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('file', fileInput.files[0]);
    
    Swal.fire({
        title: 'Memvalidasi...',
        html: 'Mohon tunggu, sedang memproses file Excel',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '{{ route("payrolls.import.validate") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(response) {
            Swal.close();
            displayValidationResults(response);
        },
        error: function(xhr) {
            Swal.close();
            const error = xhr.responseJSON?.message || 'Error memvalidasi file';
            Swal.fire('Error', error, 'error');
        }
    });
}

function displayValidationResults(response) {
    validationErrors = response.errors || [];
    allValidData = response.preview || [];
    filteredData = [...allValidData];
    
    $('#resultsCard').show();
    
    $('#totalRows').text(response.summary.total_rows);
    $('#validRows').text(response.summary.valid_rows);
    $('#errorRows').text(response.summary.error_rows);
    $('#validCount').text(response.summary.valid_rows);
    
    if (response.summary.error_rows > 0) {
        showErrorData();
        
        let errorHtml = '';
        response.errors.forEach(function(error) {
            errorHtml += `
                <tr>
                    <td class="text-center fw-bold">${error.row}</td>
                    <td>${error.data.periode || '-'}</td>
                    <td>${error.data.karyawan_id || '-'}</td>
                    <td>${error.data.company_id || '-'}</td>
                    <td>
                        <ul class="mb-0" style="font-size: 0.85rem;">
                            ${error.errors.map(e => `<li class="text-danger">${e}</li>`).join('')}
                        </ul>
                    </td>
                </tr>
            `;
        });
        $('#errorTableBody').html(errorHtml);
        
        if (response.summary.valid_rows > 0) {
            $('#btnImport').show();
        } else {
            $('#btnImport').hide();
        }
        
    } else {
        showValidData();
        $('#btnImport').show();
    }
    
    currentPage = 1;
    renderTable();
    
    $('html, body').animate({
        scrollTop: $('#resultsCard').offset().top - 100
    }, 500);
}

function showValidData() {
    if (allValidData.length === 0) {
        Swal.fire('Info', 'Tidak ada data valid', 'info');
        return;
    }
    
    $('#errorSection').hide();
    $('#successSection').show();
    
    currentPage = 1;
    $('#searchTable').val('');
    renderTable();
    
    $('html, body').animate({
        scrollTop: $('#successSection').offset().top - 100
    }, 500);
}

function showErrorData() {
    if (validationErrors.length === 0) {
        Swal.fire('Info', 'Tidak ada error ditemukan', 'info');
        return;
    }
    
    $('#successSection').hide();
    $('#errorSection').show();
    
    $('html, body').animate({
        scrollTop: $('#errorSection').offset().top - 100
    }, 500);
}

function renderTable() {
    const searchTerm = $('#searchTable').val().toLowerCase();
    
    filteredData = allValidData.filter(row => {
        return (row.periode || '').toLowerCase().includes(searchTerm) ||
               (row.karyawan_nama || '').toLowerCase().includes(searchTerm) ||
               String(row.karyawan_id || '').includes(searchTerm) ||
               (row.company_name || '').toLowerCase().includes(searchTerm) ||
               String(row.company_id || '').includes(searchTerm);
    });
    
    const totalRecords = filteredData.length;
    const totalPages = Math.ceil(totalRecords / entriesPerPage);
    const startIndex = (currentPage - 1) * entriesPerPage;
    const endIndex = Math.min(startIndex + entriesPerPage, totalRecords);
    const currentData = filteredData.slice(startIndex, endIndex);
    
    let html = '';
    currentData.forEach((row, index) => {
        const rowNumber = startIndex + index + 1;
        const totalIncome = (parseFloat(row.gaji_pokok) || 0) + 
                           (parseFloat(row.monthly_kpi) || 0) +
                           (parseFloat(row.overtime) || 0);
        
        html += `
            <tr>
                <td class="text-center">${rowNumber}</td>
                <td><strong>${row.periode}</strong></td>
                <td>
                    <strong>${row.karyawan_nama || 'Unknown'}</strong><br>
                    <small class="text-muted">ID: ${row.karyawan_id || '-'} | NIK: ${row.karyawan_nik || '-'}</small>
                </td>
                <td>
                    <strong>${row.company_name || '-'}</strong><br>
                    <small class="text-muted">ID: ${row.company_id || '-'} | Code: ${row.company_code || '-'}</small>
                </td>
                <td class="text-end">${formatRupiah(row.gaji_pokok)}</td>
                <td class="text-end">${formatRupiah(row.monthly_kpi)}</td>
                <td class="text-end"><strong>${formatRupiah(totalIncome)}</strong></td>
            </tr>
        `;
    });
    $('#previewTableBody').html(html || '<tr><td colspan="7" class="text-center">No data found</td></tr>');
    
    $('#tableInfo').text(`Showing ${startIndex + 1} to ${endIndex} of ${totalRecords} entries`);
    
    renderPagination(totalPages);
}

function renderPagination(totalPages) {
    let html = '';
    
    html += `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${currentPage - 1}); return false;">
                <i class="fas fa-chevron-left"></i>
            </a>
        </li>
    `;
    
    const maxVisible = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);
    
    if (endPage - startPage < maxVisible - 1) {
        startPage = Math.max(1, endPage - maxVisible + 1);
    }
    
    if (startPage > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(1); return false;">1</a></li>`;
        if (startPage > 2) html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    }
    
    for (let i = startPage; i <= endPage; i++) {
        html += `
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
            </li>
        `;
    }
    
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        html += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(${totalPages}); return false;">${totalPages}</a></li>`;
    }
    
    html += `
        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${currentPage + 1}); return false;">
                <i class="fas fa-chevron-right"></i>
            </a>
        </li>
    `;
    
    $('#tablePagination').html(html);
}

function changePage(page) {
    const totalPages = Math.ceil(filteredData.length / entriesPerPage);
    if (page < 1 || page > totalPages) return;
    currentPage = page;
    renderTable();
}

function processImport() {
    Swal.fire({
        title: 'Konfirmasi Import',
        html: `Apakah Anda yakin ingin import <strong>${$('#validCount').text()} data</strong> payroll?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Import!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#50cd89',
        cancelButtonColor: '#f1416c'
    }).then((result) => {
        if (result.isConfirmed) {
            executeImport();
        }
    });
}

function executeImport() {
    Swal.fire({
        title: 'Mengimport...',
        html: 'Mohon tunggu, sedang menyimpan data ke database',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '{{ route("payrolls.import.process") }}',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Import Berhasil!',
                html: `<strong>${response.imported_count} data</strong> payroll berhasil diimport`,
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '{{ route("payrolls.index") }}';
            });
        },
        error: function(xhr) {
            Swal.close();
            const error = xhr.responseJSON?.message || 'Error saat import data';
            Swal.fire('Error', error, 'error');
        }
    });
}

function downloadTemplate() {
    window.location.href = '{{ route("payrolls.import.template") }}';
}

function downloadErrors() {
    if (validationErrors.length === 0) {
        Swal.fire('Info', 'Tidak ada error untuk didownload', 'info');
        return;
    }
    
    $.ajax({
        url: '{{ route("payrolls.import.download-errors") }}',
        method: 'POST',
        data: {
            errors: validationErrors
        },
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        xhrFields: {
            responseType: 'blob'
        },
        success: function(blob) {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'payroll_import_errors_' + new Date().getTime() + '.xlsx';
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
        },
        error: function() {
            Swal.fire('Error', 'Gagal download error report', 'error');
        }
    });
}

function resetForm() {
    $('#uploadForm')[0].reset();
    $('#resultsCard').hide();
    validationErrors = [];
    allValidData = [];
    filteredData = [];
    currentPage = 1;
    
    $('html, body').animate({
        scrollTop: $('#uploadCard').offset().top - 100
    }, 500);
}

function formatRupiah(number) {
    if (number === 0 || number === null || number === undefined) return '-';
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
}
</script>
@endpush

@push('styles')
<style>
.sticky-top {
    position: sticky;
    top: 0;
    z-index: 10;
    background-color: #f5f8fa;
}

.table-responsive::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #555;
}

.pagination {
    margin-bottom: 0;
}

.page-link {
    padding: 0.375rem 0.75rem;
}

.page-item.active .page-link {
    background-color: #009ef7;
    border-color: #009ef7;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 158, 247, 0.05);
}

.card-summary.clickable {
    transition: all 0.3s ease;
}

.card-summary.clickable:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.card-summary.clickable:active {
    transform: translateY(-2px);
}
</style>
@endpush

@endsection