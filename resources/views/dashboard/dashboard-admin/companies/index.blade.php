{{-- resources/views/dashboard/dashboard-admin/companies/index.blade.php --}}

@extends('layouts.master')

@section('title', 'Data Companies')

@push('styles')
<link href="{{ asset('metronic/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
<style>
    .company-logo {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                    Data Companies
                </h1>
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('dashboard.admin') }}" class="text-muted text-hover-primary">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-500 w-5px h-2px"></span>
                    </li>
                    <li class="breadcrumb-item text-muted">Companies</li>
                </ul>
            </div>
        </div>
    </div>
    <!--end::Toolbar-->

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-fluid">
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
                            <input 
                                type="text" 
                                data-kt-companies-table-filter="search"
                                class="form-control form-control-solid w-250px ps-13" 
                                placeholder="Cari company..."
                            />
                        </div>
                        <!--end::Search-->
                    </div>
                    
                    <div class="card-toolbar">
                        <div class="d-flex justify-content-end gap-2">
                            <!--begin::Refresh-->
                            <button 
                                type="button" 
                                class="btn btn-light-primary btn-sm"
                                onclick="refreshTable()"
                            >
                                <i class="ki-duotone ki-arrows-circle fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Refresh
                            </button>
                            <!--end::Refresh-->
                        </div>
                    </div>
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <!--begin::Table-->
                    <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_companies_table">
                        <thead>
                            <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                <th class="min-w-150px">Logo</th>
                                <th class="min-w-100px">Code</th>
                                <th class="min-w-200px">Company Name</th>
                                <th class="min-w-125px">Created At</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-600">
                        </tbody>
                    </table>
                    <!--end::Table-->
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Card-->
        </div>
    </div>
    <!--end::Content-->
</div>


@endsection

@push('scripts')
<script src="{{ asset('metronic/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script>
"use strict";

// ✅ Config - Sesuaikan dengan environment Anda
const ABSEN_URL = 'http://127.0.0.1:8000'; // URL aplikasi ABSEN
let table;

// Get initials from company name
function getInitials(name) {
    if (!name) return '?';
    return name.charAt(0).toUpperCase();
}

// Format date
function formatDate(dateString) {
    if (!dateString) return '-';
    
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

// Initialize DataTable
function initDatatable() {
    const dt = $("#kt_companies_table").DataTable({
        searchDelay: 500,
        processing: true,
        serverSide: true,
        ajax: {
            url: '/api/companies',
            type: 'GET',
            data: function(d) {
                return {
                    page: (d.start / d.length) + 1,
                    per_page: d.length,
                    search: d.search.value
                };
            },
            dataSrc: function(json) {
                // Update pagination info
                json.recordsTotal = json.meta.total;
                json.recordsFiltered = json.meta.total;
                
                return json.data;
            },
            error: function(xhr, error, code) {
                console.error('DataTable error:', error);
                Swal.fire({
                    text: "Failed to load data. Please try again.",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, got it!",
                    customClass: {
                        confirmButton: "btn btn-primary"
                    }
                });
            }
        },
        columns: [
            { 
                data: 'logo',
                orderable: false,
                render: function(data, type, row) {
                    if (data) {
                        // ✅ URL LANGSUNG ke aplikasi ABSEN
                        const logoUrl = `${ABSEN_URL}/storage/${data}`;
                        
                        return `
                            <div class="symbol symbol-50px">
                                <img src="${logoUrl}" 
                                     alt="${row.company_name}"
                                     onerror="this.onerror=null; this.src='/assets/media/avatars/blank.png'"
                                     class="cursor-pointer"/>
                            </div>
                        `;
                    } else {
                        return `
                            <div class="symbol symbol-50px">
                                <div class="symbol-label fs-2 fw-semibold bg-light-primary text-primary">
                                    ${getInitials(row.company_name)}
                                </div>
                            </div>
                        `;
                    }
                }
            },
            { 
                data: 'code',
                render: function(data) {
                    return `<span class="badge badge-light-primary fw-bold">${data}</span>`;
                }
            },
            { 
                data: 'company_name',
                render: function(data, type, row) {
                    return `
                        <a href="/companies/${row.id}" class="text-gray-800 text-hover-primary fw-bold">
                            ${data}
                        </a>
                    `;
                }
            },
            { 
                data: 'created_at',
                render: function(data) {
                    return `<span class="text-gray-600">${formatDate(data)}</span>`;
                }
            },
            
        ],
        order: [[2, 'asc']], // Sort by company name
        pageLength: 15,
        lengthMenu: [[10, 15, 25, 50, 100], [10, 15, 25, 50, 100]],
        language: {
            emptyTable: "Belum ada data company",
            zeroRecords: "Tidak ada hasil yang ditemukan",
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "Showing 0 to 0 of 0 entries",
            infoFiltered: "(filtered from _MAX_ total entries)",
            lengthMenu: "Show _MENU_",
            search: "",
            searchPlaceholder: "Search...",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        },
        dom: `<"row"<"col-sm-12"tr>>
              <"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>`,
    });

    return dt;
}

// Search functionality
function initSearch() {
    const searchInput = document.querySelector('[data-kt-companies-table-filter="search"]');
    
    searchInput.addEventListener('keyup', function(e) {
        table.search(e.target.value).draw();
    });
}

// Refresh table
function refreshTable() {
    table.ajax.reload(null, false); // false = stay on current page
    
    Swal.fire({
        text: "Data refreshed successfully",
        icon: "success",
        buttonsStyling: false,
        confirmButtonText: "Ok, got it!",
        customClass: {
            confirmButton: "btn btn-primary"
        },
        timer: 1500
    });
}

// Load statistics
async function loadStats() {
    const statsLoading = document.getElementById('stats-loading');
    const statsContent = document.getElementById('stats-content');
    
    statsLoading.style.display = 'block';
    statsContent.style.display = 'none';
    
    try {
        const response = await fetch('/api/companies/stats', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            document.getElementById('stat-total').textContent = result.data.total_companies;
            document.getElementById('stat-month').textContent = result.data.companies_this_month;
            document.getElementById('stat-year').textContent = result.data.companies_this_year;
            
            statsLoading.style.display = 'none';
            statsContent.style.display = 'flex';
        }
    } catch (error) {
        console.error('Error loading stats:', error);
        statsLoading.style.display = 'none';
    }
}

// Initialize on document ready
$(document).ready(function() {
    // Initialize DataTable
    table = initDatatable();
    
    // Initialize search
    initSearch();
    
});
</script>
@endpush