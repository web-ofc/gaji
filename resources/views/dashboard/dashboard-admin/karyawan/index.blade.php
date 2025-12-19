@extends('layouts.master')

@section('title', 'Data Karyawan')

@section('content')
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Container-->
    <div class="container-xxl" id="kt_content_container">
        
        <!--begin::Card-->
        <div class="card">
            <!--begin::Card header-->
            <div class="card-header border-0 pt-6">
                <div class="card-title">
                    <!--begin::Search-->
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" id="kt_search" class="form-control form-control-solid w-250px ps-13" placeholder="Search karyawan..." />
                    </div>
                    <!--end::Search-->
                </div>
            </div>
            <!--end::Card header-->
            
            <!--begin::Card body-->
            <div class="card-body pt-0">
                <!--begin::Table-->
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_karyawan_table">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                            <th class="min-w-50px">No</th>
                            <th class="min-w-100px">Foto</th>
                            <th class="min-w-125px">NIK</th>
                            <th class="min-w-200px">Nama</th>
                            <th class="min-w-125px">No. HP</th>
                            <th class="min-w-125px">Join Date</th>
                            <th class="min-w-125px">Status</th>
                            <th class="text-end min-w-100px">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                        {{-- Data akan diload via AJAX --}}
                    </tbody>
                </table>
                <!--end::Table-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
        
    </div>
    <!--end::Container-->
</div>
<!--end::Content-->

{{-- Modal untuk view dokumen --}}
<div class="modal fade" id="kt_modal_view_document" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fw-bold" id="document_title">Dokumen</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <div class="text-center">
                    <img id="document_image" src="" alt="Document" class="img-fluid rounded" style="max-height: 600px;"/>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <a id="document_download" href="" download class="btn btn-primary">
                    <i class="ki-duotone ki-file-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Download
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Modal untuk view detail karyawan + semua dokumen --}}
<div class="modal fade" id="kt_modal_view_karyawan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fw-bold">Detail Karyawan</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <div id="karyawan_detail_content">
                    {{-- Content will be loaded via AJAX --}}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
"use strict";

// ✅ Config - Sesuaikan dengan environment Anda
const GAJI_API_URL = '/api/karyawan'; // API di aplikasi GAJI (current)
const ABSEN_URL = 'http://127.0.0.1:8000'; // URL aplikasi ABSEN

// Global variables
var table;
var dt;

// Initialize
$(document).ready(function() {
    initDatatable();
    handleSearch();
    
    // ✅ Initialize KTMenu if available
    if (typeof KTMenu !== 'undefined') {
        KTMenu.createInstances();
    }
});

// Initialize DataTable
function initDatatable() {
    dt = $("#kt_karyawan_table").DataTable({
        searchDelay: 500,
        processing: true,
        serverSide: true,
        order: [[3, 'asc']], // Sort by nama
        drawCallback: function(settings) {
            // ✅ Reinitialize KTMenu after table redraw
            KTMenu.createInstances();
        },
        ajax: {
            url: GAJI_API_URL,
            type: 'GET',
            data: function(d) {
                // ✅ Kirim search query ke backend
                return {
                    page: Math.floor(d.start / d.length) + 1,
                    per_page: d.length,
                    search: d.search.value // ✅ Tambahkan search parameter
                };
            },
            dataSrc: function(json) {
                // Convert our API response to DataTables format
                if (json.success) {
                    json.recordsTotal = json.meta.total;
                    json.recordsFiltered = json.meta.total;
                    return json.data;
                }
                return [];
            },
            error: function(xhr, error, thrown) {
                console.error('DataTables error:', error, thrown);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Gagal memuat data karyawan'
                });
            }
        },
        columns: [
            { 
                data: null,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { 
                data: 'file_pas_foto',
                orderable: false,
                render: function(data, type, row) {
                    if (data) {
                        // ✅ URL LANGSUNG ke aplikasi ABSEN
                        const imageUrl = `${ABSEN_URL}/storage/${data}`;
                        
                        return `
                            <div class="symbol symbol-50px symbol-circle">
                                <img src="${imageUrl}" 
                                     alt="${row.nama_lengkap}"
                                     onerror="this.onerror=null; this.src='/assets/media/avatars/blank.png'"
                                     class="cursor-pointer"
                                     onclick="viewDocument('${imageUrl}', 'Pas Foto - ${row.nama_lengkap}')"/>
                            </div>
                        `;
                    } else {
                        return `
                            <div class="symbol symbol-50px symbol-circle">
                                <div class="symbol-label fs-2 fw-semibold bg-light-primary text-primary">
                                    ${row.nama_lengkap.charAt(0).toUpperCase()}
                                </div>
                            </div>
                        `;
                    }
                }
            },
            { 
                data: 'nik',
                render: function(data) {
                    return `<span class="fw-bold text-gray-800">${data}</span>`;
                }
            },
            { 
                data: 'nama_lengkap',
                render: function(data, type, row) {
                    return `
                        <div class="d-flex flex-column">
                            <span class="text-gray-800 text-hover-primary mb-1 fw-bold">${data}</span>
                            <span class="text-muted fs-7">${row.email_pribadi || '-'}</span>
                        </div>
                    `;
                }
            },
            { 
                data: 'telp_pribadi',
                render: function(data) {
                    return data || '-';
                }
            },
            { 
                data: 'join_date',
                render: function(data) {
                    if (data) {
                        const date = new Date(data);
                        return date.toLocaleDateString('id-ID', { 
                            day: '2-digit', 
                            month: 'short', 
                            year: 'numeric' 
                        });
                    }
                    return '-';
                }
            },
            { 
                data: 'status_resign',
                render: function(data) {
                    if (data === false || data === 0) {
                        return '<span class="badge badge-light-success">Aktif</span>';
                    } else {
                        return '<span class="badge badge-light-danger">Resign</span>';
                    }
                }
            },
            {
                data: null,
                orderable: false,
                className: 'text-end',
                render: function(data, type, row) {
                    return `
                        <button type="button" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            Actions
                            <i class="ki-duotone ki-down fs-5 m-0"></i>
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
                            <div class="menu-item px-3">
                                <a href="javascript:void(0);" class="menu-link px-3" onclick="viewKaryawanDetail(${row.id})">
                                    <i class="ki-duotone ki-eye fs-5 me-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                    View Detail
                                </a>
                            </div>
                        </div>
                    `;
                }
            }
        ],
        language: {
            processing: '<span class="spinner-border spinner-border-sm align-middle ms-2"></span> Loading...',
            lengthMenu: 'Show _MENU_',
            info: 'Showing _START_ to _END_ of _TOTAL_ karyawan',
            infoEmpty: 'No karyawan found',
            infoFiltered: '(filtered from _MAX_ total karyawan)',
            search: 'Search:',
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            }
        }
    });
    
    table = dt.$;
}

// ✅ Handle search dengan debounce
function handleSearch() {
    const searchInput = document.querySelector('#kt_search');
    let searchTimeout;
    
    searchInput.addEventListener('keyup', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            dt.search(e.target.value).draw();
        }, 500); // 500ms debounce
    });
}

// View single document
function viewDocument(imageUrl, title) {
    $('#document_title').text(title);
    $('#document_image').attr('src', imageUrl);
    $('#document_download').attr('href', imageUrl);
    $('#kt_modal_view_document').modal('show');
}

// ✅ View karyawan detail dengan URL yang benar
function viewKaryawanDetail(karyawanId) {
    // Show loading
    $('#karyawan_detail_content').html(`
        <div class="text-center py-10">
            <span class="spinner-border spinner-border-lg align-middle ms-2"></span>
            <p class="text-muted mt-3">Loading data...</p>
        </div>
    `);
    
    $('#kt_modal_view_karyawan').modal('show');
    
    // Fetch karyawan detail
    $.ajax({
        url: `${GAJI_API_URL}/${karyawanId}`,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                renderKaryawanDetail(response.data);
            } else {
                showError('Gagal memuat data karyawan');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', xhr.responseText);
            showError('Gagal memuat data karyawan');
        }
    });
}

// ✅ Render karyawan detail dengan URL yang benar
function renderKaryawanDetail(karyawan) {
    // ✅ Build image URL untuk pas foto
    const imageUrl = karyawan.file_pas_foto 
        ? `${ABSEN_URL}/storage/${karyawan.file_pas_foto}`
        : '/assets/media/avatars/blank.png';
    
    const html = `
        <div class="row g-5 g-xl-8">
            <!-- Foto dan Info Dasar -->
            <div class="col-xl-4">
                <div class="card card-flush h-lg-100">
                    <div class="card-body text-center pt-5">
                        <div class="symbol symbol-150px symbol-circle mb-5">
                            <img src="${imageUrl}" alt="${karyawan.nama_lengkap}" 
                                 onerror="this.src='/assets/media/avatars/blank.png'"/>
                        </div>
                        <h3 class="fw-bold text-gray-800 mb-1">${karyawan.nama_lengkap}</h3>
                        <span class="fw-semibold text-gray-400 d-block fs-6 mb-5">${karyawan.nik}</span>
                        ${karyawan.status_resign ? 
                            '<span class="badge badge-light-danger fs-7">Resign</span>' : 
                            '<span class="badge badge-light-success fs-7">Aktif</span>'
                        }
                    </div>
                </div>
            </div>
            
            <!-- Detail Info -->
            <div class="col-xl-8">
                <div class="card card-flush h-lg-100">
                    <div class="card-header pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-800">Informasi Karyawan</span>
                        </h3>
                    </div>
                    <div class="card-body pt-5">
                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Email</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800">${karyawan.email_pribadi || '-'}</span>
                            </div>
                        </div>
                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">No. HP</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800">${karyawan.telp_pribadi || '-'}</span>
                            </div>
                        </div>
                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Tanggal Bergabung</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800">${formatDate(karyawan.join_date)}</span>
                            </div>
                        </div>
                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Tempat, Tanggal Lahir</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800">${karyawan.tempat_tanggal_lahir || '-'}</span>
                            </div>
                        </div>
                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Jenis Kelamin</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800">${karyawan.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'}</span>
                            </div>
                        </div>
                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Status Pernikahan</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800">${karyawan.status_pernikahan || '-'}</span>
                            </div>
                        </div>
                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">Alamat</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800">${karyawan.alamat || '-'}</span>
                            </div>
                        </div>
                        <div class="row mb-7">
                            <label class="col-lg-4 fw-semibold text-muted">No. KTP</label>
                            <div class="col-lg-8">
                                <span class="fw-bold fs-6 text-gray-800">${karyawan.no_ktp || '-'}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Dokumen -->
        <div class="row g-5 g-xl-8 mt-5">
            <div class="col-xl-12">
                <div class="card card-flush">
                    <div class="card-header pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bold text-gray-800">Dokumen</span>
                            <span class="text-muted mt-1 fw-semibold fs-7">Klik untuk memperbesar</span>
                        </h3>
                    </div>
                    <div class="card-body pt-5">
                        <div class="row g-5" id="documents_container">
                            ${renderDocuments(karyawan)}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('#karyawan_detail_content').html(html);
}

// ✅ Render documents dengan URL yang benar
function renderDocuments(karyawan) {
    const docs = [
        { key: 'file_pas_foto', label: 'Pas Foto', icon: 'user', color: 'primary' },
        { key: 'file_ktp', label: 'KTP', icon: 'card', color: 'success' },
        { key: 'file_kk', label: 'Kartu Keluarga', icon: 'people', color: 'info' },
        { key: 'file_ijazah', label: 'Ijazah', icon: 'award', color: 'warning' },
        { key: 'file_npwp', label: 'NPWP', icon: 'document', color: 'danger' },
        { key: 'file_skck', label: 'SKCK', icon: 'shield-tick', color: 'dark' }
    ];
    
    let html = '';
    
    docs.forEach(doc => {
        if (karyawan[doc.key]) {
            // ✅ Build image URL untuk dokumen
            const imageUrl = `${ABSEN_URL}/storage/${karyawan[doc.key]}`;
            
            html += `
                <div class="col-md-4 col-lg-3">
                    <div class="card card-bordered hover-elevate-up cursor-pointer" onclick="viewDocument('${imageUrl}', '${doc.label}')">
                        <div class="card-body text-center p-5">
                            <img src="${imageUrl}" alt="${doc.label}" 
                                 class="w-100 rounded mb-3" 
                                 style="height: 150px; object-fit: cover;"
                                 onerror="this.src='/assets/media/svg/files/blank-image.svg'"/>
                            <div class="fw-bold text-gray-800 fs-6">${doc.label}</div>
                            <div class="text-muted fs-7">Klik untuk view</div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            html += `
                <div class="col-md-4 col-lg-3">
                    <div class="card card-bordered">
                        <div class="card-body text-center p-5 bg-light">
                            <i class="ki-duotone ki-${doc.icon} fs-3x text-${doc.color} opacity-50 mb-3">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <div class="fw-bold text-gray-800 fs-6">${doc.label}</div>
                            <div class="text-muted fs-7">Belum upload</div>
                        </div>
                    </div>
                </div>
            `;
        }
    });
    
    return html;
}

// Helper function untuk format date
function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', { 
        day: '2-digit', 
        month: 'long', 
        year: 'numeric' 
    });
}

// Helper function untuk show error
function showError(message) {
    $('#karyawan_detail_content').html(`
        <div class="alert alert-danger">
            <strong>Error!</strong> ${message}
        </div>
    `);
}
</script>
@endpush