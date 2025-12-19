{{-- resources/views/dashboard/dashboard-admin/companies/show.blade.php --}}

@extends('layouts.master')

@section('title', 'Company Detail - ' . $company['company_name'])

@push('styles')
<style>
    .company-logo-large {
        width: 150px;
        height: 150px;
        object-fit: contain;
        border: 1px solid #e4e6ef;
        border-radius: 8px;
        padding: 10px;
        background: #fff;
    }
</style>
@endpush

@section('content')
<!--begin::Content wrapper-->
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
            <!--begin::Page title-->
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                    Company Detail
                </h1>
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('dashboard.admin') }}" class="text-muted text-hover-primary">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-500 w-5px h-2px"></span>
                    </li>
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('companies.index') }}" class="text-muted text-hover-primary">Companies</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-500 w-5px h-2px"></span>
                    </li>
                    <li class="breadcrumb-item text-muted">{{ $company['company_name'] }}</li>
                </ul>
            </div>
            <!--end::Page title-->
            
            <!--begin::Actions-->
            <div class="d-flex align-items-center gap-2 gap-lg-3">
                <a href="{{ route('companies.index') }}" class="btn btn-sm btn-light-primary">
                    <i class="ki-duotone ki-arrow-left fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Back to List
                </a>
            </div>
            <!--end::Actions-->
        </div>
    </div>
    <!--end::Toolbar-->

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-fluid">
            <!--begin::Row-->
            <div class="row g-5 g-xl-10">
                <!--begin::Col-->
                <div class="col-xl-4">
                    <!--begin::Company Card-->
                    <div class="card card-flush h-xl-100">
                        <!--begin::Card header-->
                        <div class="card-header pt-7">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-800">Company Information</span>
                            </h3>
                        </div>
                        <!--end::Card header-->
                        
                        <!--begin::Card body-->
                        <div class="card-body pt-6">
                            <!--begin::Logo-->
                            <div class="d-flex flex-center flex-column mb-7">
                                @if($company['logo'])
                                    <img 
                                        src="/api/companies/{{ $company['id'] }}/logo" 
                                        alt="{{ $company['company_name'] }}"
                                        class="company-logo-large mb-4"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >
                                @endif
                                
                                <div class="symbol symbol-150px d-none">
                                    <div class="symbol-label fs-2x fw-bold text-primary bg-light-primary">
                                        {{ strtoupper(substr($company['company_name'], 0, 2)) }}
                                    </div>
                                </div>
                                
                                <div class="fs-3 text-gray-800 fw-bold mb-3">
                                    {{ $company['company_name'] }}
                                </div>
                                <div class="badge badge-light-primary fw-bold mb-3">
                                    {{ $company['code'] }}
                                </div>
                            </div>
                            <!--end::Logo-->
                            
                            <!--begin::Details-->
                            <div class="separator separator-dashed mb-7"></div>
                            
                            <div class="mb-7">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="text-gray-600 fw-semibold fs-6 me-2">Company ID:</span>
                                    <span class="text-gray-800 fw-bold fs-6">{{ $company['id'] }}</span>
                                </div>
                                
                                <div class="d-flex align-items-center mb-2">
                                    <span class="text-gray-600 fw-semibold fs-6 me-2">User ID:</span>
                                    <span class="text-gray-800 fw-bold fs-6">{{ $company['user_id'] ?? '-' }}</span>
                                </div>
                                
                                <div class="d-flex align-items-center mb-2">
                                    <span class="text-gray-600 fw-semibold fs-6 me-2">Created At:</span>
                                    <span class="text-gray-800 fw-bold fs-6">
                                        {{ \Carbon\Carbon::parse($company['created_at'])->format('d M Y H:i') }}
                                    </span>
                                </div>
                                
                                <div class="d-flex align-items-center">
                                    <span class="text-gray-600 fw-semibold fs-6 me-2">Updated At:</span>
                                    <span class="text-gray-800 fw-bold fs-6">
                                        {{ \Carbon\Carbon::parse($company['updated_at'])->format('d M Y H:i') }}
                                    </span>
                                </div>
                            </div>
                            <!--end::Details-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Company Card-->
                </div>
                <!--end::Col-->
                
                <!--begin::Col-->
                <div class="col-xl-8">
                    <!--begin::Additional Info Card-->
                    <div class="card card-flush h-xl-100">
                        <!--begin::Card header-->
                        <div class="card-header pt-7">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-800">Additional Information</span>
                                <span class="text-gray-500 mt-1 fw-semibold fs-7">Extended company details</span>
                            </h3>
                        </div>
                        <!--end::Card header-->
                        
                        <!--begin::Card body-->
                        <div class="card-body pt-6">
                            <!--begin::Info Section-->
                            <div class="row g-5 mb-7">
                                <div class="col-md-6">
                                    <div class="border border-dashed border-gray-300 rounded p-5 h-100">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="ki-duotone ki-code fs-2x text-primary me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                                <span class="path3"></span>
                                                <span class="path4"></span>
                                            </i>
                                            <div>
                                                <div class="fs-6 text-gray-600 fw-semibold">Company Code</div>
                                                <div class="fs-2 fw-bold text-gray-900">{{ $company['code'] }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="border border-dashed border-gray-300 rounded p-5 h-100">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="ki-duotone ki-calendar fs-2x text-success me-3">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <div>
                                                <div class="fs-6 text-gray-600 fw-semibold">Registered Since</div>
                                                <div class="fs-2 fw-bold text-gray-900">
                                                    {{ \Carbon\Carbon::parse($company['created_at'])->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Info Section-->
                            
                            <!--begin::Raw Data Section (Optional - for development)-->
                            <div class="border border-gray-300 rounded p-5 bg-light">
                                <h4 class="fs-5 fw-bold text-gray-800 mb-4">Raw Company Data</h4>
                                <pre class="mb-0 fs-7 text-gray-700" style="max-height: 400px; overflow-y: auto;">{{ json_encode($company, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                            <!--end::Raw Data Section-->
                        </div>
                        <!--end::Card body-->
                    </div>
                    <!--end::Additional Info Card-->
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->
            
            <!--begin::Company Statistics-->
            <div class="row g-5 g-xl-10 mt-5" x-data="companyRelations()">
                <div class="col-xl-12">
                    <div class="card card-flush">
                        <div class="card-header pt-7">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-800">Related Information</span>
                                <span class="text-gray-500 mt-1 fw-semibold fs-7">Data terkait dengan company ini</span>
                            </h3>
                            <div class="card-toolbar">
                                <button 
                                    type="button" 
                                    class="btn btn-sm btn-light-primary"
                                    @click="loadRelations()"
                                    :disabled="loading"
                                >
                                    <i class="ki-duotone ki-arrows-circle fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <span x-text="loading ? 'Loading...' : 'Refresh'"></span>
                                </button>
                            </div>
                        </div>
                        <div class="card-body pt-6">
                            <template x-if="loading">
                                <div class="text-center py-10">
                                    <span class="spinner-border spinner-border-lg text-primary"></span>
                                </div>
                            </template>
                            
                            <template x-if="!loading">
                                <div class="alert alert-primary d-flex align-items-center">
                                    <i class="ki-duotone ki-information-5 fs-2x text-primary me-4">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                    <div class="d-flex flex-column">
                                        <h4 class="mb-1 text-dark">Info</h4>
                                        <span>Anda bisa menambahkan relasi ke karyawan, department, atau data lain yang terkait dengan company ini.</span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Company Statistics-->
        </div>
    </div>
    <!--end::Content-->
</div>
<!--end::Content wrapper-->
@endsection

@push('scripts')
<script>
function companyRelations() {
    return {
        loading: false,
        
        async init() {
            // Auto load on init jika perlu
        },
        
        async loadRelations() {
            this.loading = true;
            
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 1000));
            
            this.loading = false;
            
            Swal.fire({
                text: 'Relations loaded successfully',
                icon: 'success',
                buttonsStyling: false,
                confirmButtonText: 'OK',
                customClass: {
                    confirmButton: 'btn btn-primary'
                }
            });
        }
    }
}
</script>
@endpush