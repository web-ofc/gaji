<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->
@include('layouts._head')
<!--end::Head-->

<!--begin::Body-->
<body id="kt_body" class="app-blank">
    <!--begin::Theme mode setup on page load-->
    <script>
        var defaultThemeMode = "light"; 
        var themeMode; 
        if (document.documentElement) { 
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) { 
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); 
            } else { 
                if (localStorage.getItem("data-bs-theme") !== null) { 
                    themeMode = localStorage.getItem("data-bs-theme"); 
                } else { 
                    themeMode = defaultThemeMode; 
                } 
            } 
            if (themeMode === "system") { 
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; 
            } 
            document.documentElement.setAttribute("data-bs-theme", themeMode); 
        }
    </script>
    <!--end::Theme mode setup on page load-->

    <!--begin::Root-->
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <!--begin::Page bg image-->
        <style>
            body { 
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            [data-bs-theme="dark"] body { 
                background: linear-gradient(135deg, #1e1e2e 0%, #2d2d44 100%);
            }
        </style>
        <!--end::Page bg image-->

        <!--begin::Authentication - Sign-in -->
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <!--begin::Aside-->
            <div class="d-flex flex-lg-row-fluid w-lg-50 bgi-size-cover bgi-position-center order-1 order-lg-1" style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);">
                <!--begin::Content-->
                <div class="d-flex flex-column flex-center py-7 py-lg-15 px-5 px-md-15 w-100">
                    <!--begin::Logo-->
                    <a href="#" class="mb-12">
                        <div class="d-flex align-items-center">
                            <div class="symbol symbol-100px me-5">
                                <div class="symbol-label bg-white bg-opacity-10 rounded-3">
                                    <span class="svg-icon svg-icon-3x svg-icon-white">
                                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M20 15H4C2.9 15 2 14.1 2 13V7C2 6.4 2.4 6 3 6H21C21.6 6 22 6.4 22 7V13C22 14.1 21.1 15 20 15ZM13 12H11C10.5 12 10 12.4 10 13V16C10 16.5 10.4 17 11 17H13C13.6 17 14 16.6 14 16V13C14 12.4 13.6 12 13 12Z" fill="currentColor"/>
                                            <path d="M14 6V5H10V6H8V5C8 3.9 8.9 3 10 3H14C15.1 3 16 3.9 16 5V6H14ZM20 15H14V16C14 16.6 13.5 17 13 17H11C10.5 17 10 16.6 10 16V15H4C2.9 15 2 14.1 2 13V7C2 5.9 2.9 5 4 5H20C21.1 5 22 5.9 22 7V13C22 14.1 21.1 15 20 15Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            <div>
                                <h1 class="text-white fw-bolder mb-1" style="font-size: 2.5rem;">Payroll System</h1>
                                <span class="text-white text-opacity-75 fs-4 fw-semibold">Professional HR Management</span>
                            </div>
                        </div>
                    </a>
                    <!--end::Logo-->

                    <!--begin::Image-->
                    <img class="mx-auto mw-100 w-300px w-lg-500px mb-10 mb-lg-20" src="assets/media/misc/auth-screens.png" alt="" style="filter: drop-shadow(0 30px 60px rgba(0,0,0,0.3));"/>
                    <!--end::Image-->

                    <!--begin::Title-->
                    <h1 class="text-white fs-2qx fw-bolder text-center mb-7">
                        Fast, Efficient and Productive
                    </h1>
                    <!--end::Title-->

                    <!--begin::Text-->
                    <div class="text-white text-opacity-75 fs-base text-center fw-semibold">
                        Kelola data payroll, absensi, dan perhitungan gaji karyawan 
                        <br />dengan sistem yang terintegrasi dan mudah digunakan
                    </div>
                    <!--end::Text-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Aside-->

            <!--begin::Body-->
            <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-2">
                <!--begin::Form-->
                <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                    <!--begin::Wrapper-->
                    <div class="w-lg-500px p-10">
                        <!--begin::Form-->
                        <form class="form w-100" novalidate="novalidate" action="/" method="POST" id="loginForm">
                            @csrf
                            <meta name="csrf-token" content="{{ csrf_token() }}">

                            <!--begin::Heading-->
                            <div class="text-center mb-11">
                                <!--begin::Title-->
                                <h1 class="text-white fw-bolder mb-3" style="font-size: 2rem;">
                                    Sign In
                                </h1>
                                <!--end::Title-->
                                <!--begin::Subtitle-->
                                <div class="text-white text-opacity-75 fw-semibold fs-6">
                                    Masuk ke akun Anda untuk melanjutkan
                                </div>
                                <!--end::Subtitle-->
                            </div>
                            <!--end::Heading-->

                            <!--begin::Alert Messages-->
                            @if(session()->has('loginError'))
                                <div class="alert alert-dismissible bg-light-danger d-flex flex-column flex-sm-row p-5 mb-10">
                                    <span class="svg-icon svg-icon-2hx svg-icon-danger me-4 mb-5 mb-sm-0">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                                            <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor"/>
                                            <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <div class="d-flex flex-column text-danger pe-0 pe-sm-10">
                                        <h4 class="fw-semibold">Login Gagal</h4>
                                        <span>{{ session('loginError') }}</span>
                                    </div>
                                    <button type="button" class="position-absolute position-sm-relative m-2 m-sm-0 top-0 end-0 btn btn-icon ms-sm-auto" data-bs-dismiss="alert">
                                        <span class="svg-icon svg-icon-1 svg-icon-danger">×</span>
                                    </button>
                                </div>
                            @endif

                            @if($errors->has('TokenMismatchException') || session('error') == 'CSRF token mismatch.')
                                <div class="alert alert-dismissible bg-light-warning d-flex flex-column flex-sm-row p-5 mb-10">
                                    <span class="svg-icon svg-icon-2hx svg-icon-warning me-4 mb-5 mb-sm-0">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                                            <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor"/>
                                            <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <div class="d-flex flex-column text-warning pe-0 pe-sm-10">
                                        <h4 class="fw-semibold">⏰ Sesi Berakhir!</h4>
                                        <span>Halaman terlalu lama tidak digunakan. Silakan coba login lagi.</span>
                                    </div>
                                    <button type="button" class="position-absolute position-sm-relative m-2 m-sm-0 top-0 end-0 btn btn-icon ms-sm-auto" data-bs-dismiss="alert">
                                        <span class="svg-icon svg-icon-1 svg-icon-warning">×</span>
                                    </button>
                                </div>
                            @endif
                            <!--end::Alert Messages-->

                            <!--begin::Input group - Email-->
                            <div class="fv-row mb-8">
                                <label class="form-label fs-6 fw-bolder text-white text-opacity-75">Email</label>
                                <div class="position-relative">
                                    <span class="svg-icon svg-icon-2 svg-icon-white position-absolute translate-middle top-50 ms-6">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z" fill="currentColor"/>
                                            <path d="M21 5H2.99999C2.69999 5 2.49999 5.10005 2.29999 5.30005L11.2 13.3C11.7 13.7 12.4 13.7 12.8 13.3L21.7 5.30005C21.5 5.10005 21.3 5 21 5Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <input type="email" placeholder="name@company.com" name="email" value="{{ old('email') }}" 
                                           autocomplete="email"
                                           class="form-control form-control-lg form-control-solid ps-14 bg-white bg-opacity-10 text-white @error('email') is-invalid @enderror" 
                                           required />
                                    @error('email')
                                        <div class="invalid-feedback text-white bg-danger bg-opacity-75 px-3 py-2 rounded">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group - Password-->
                            <div class="fv-row mb-3">
                                <label class="form-label fw-bolder text-white text-opacity-75 fs-6 mb-2">Password</label>
                                <div class="position-relative mb-3">
                                    <span class="svg-icon svg-icon-2 svg-icon-white position-absolute translate-middle top-50 ms-6">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path d="M18 8H17V7C17 4.24 14.76 2 12 2C9.24 2 7 4.24 7 7V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 17C10.9 17 10 16.1 10 15C10 13.9 10.9 13 12 13C13.1 13 14 13.9 14 15C14 16.1 13.1 17 12 17ZM9 8V7C9 5.34 10.34 4 12 4C13.66 4 15 5.34 15 7V8H9Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <input type="password" placeholder="••••••••" name="password" id="passwordInput" 
                                           autocomplete="current-password"
                                           class="form-control form-control-lg form-control-solid ps-14 pe-14 bg-white bg-opacity-10 text-white @error('password') is-invalid @enderror" 
                                           required />
                                    <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-3" id="togglePassword">
                                        <span class="svg-icon svg-icon-2 svg-icon-white" id="eyeIcon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M12 5C5.63636 5 2 12 2 12C2 12 5.63636 19 12 19C18.3636 19 22 12 22 12C22 12 18.3636 5 12 5Z" fill="currentColor"/>
                                                <path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" fill="white"/>
                                            </svg>
                                        </span>
                                    </span>
                                    @error('password')
                                        <div class="invalid-feedback text-white bg-danger bg-opacity-75 px-3 py-2 rounded">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <!--end::Input group-->

                            <!--begin::Wrapper-->
                            <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
                                <div></div>
                                <a href="" class="link-light fw-bold">Forgot Password?</a>
                            </div>
                            <!--end::Wrapper-->

                            <!--begin::Submit button-->
                            <div class="d-grid mb-10">
                                <button type="submit" class="btn btn-lg btn-light" id="submitBtn">
                                    <span class="indicator-label">
                                        
                                        Sign In
                                    </span>
                                    <span class="indicator-progress" style="display: none;">
                                        Please wait... 
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>
                            </div>
                            <!--end::Submit button-->

                            <!--end::Sign up-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Form-->

                <!--begin::Footer-->
                <div class="d-flex flex-center flex-wrap px-5">
                    <div class="d-flex fw-semibold text-white text-opacity-50 fs-7">
                        <span>© 2024 Payroll System.</span>
                        <a href="#" class="text-white text-opacity-75 text-hover-primary px-2">About</a>
                        <a href="#" class="text-white text-opacity-75 text-hover-primary px-2">Support</a>
                    </div>
                </div>
                <!--end::Footer-->
            </div>
            <!--end::Body-->
        </div>
        <!--end::Authentication - Sign-in-->
    </div>
    <!--end::Root-->

    <!--begin::Javascript-->
    @include('layouts._scripts')
    
    <script>
        // Toggle Password Visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('passwordInput');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        });

        // Form Submit Handler
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const label = submitBtn.querySelector('.indicator-label');
            const progress = submitBtn.querySelector('.indicator-progress');
            
            // Show loading
            label.style.display = 'none';
            progress.style.display = 'inline-block';
            submitBtn.disabled = true;
            
            // Reset after 10 seconds in case of error
            setTimeout(() => {
                label.style.display = 'inline-block';
                progress.style.display = 'none';
                submitBtn.disabled = false;
            }, 10000);
        });

        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

    <script src="{{ asset('pwa-install.js') }}"></script>
    <!--end::Javascript-->
</body>
<!--end::Body-->
</html>

<style>
/* Custom Metronic Styles for Payroll Login */
.form-control-solid {
    background-color: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #fff;
    transition: all 0.3s ease;
}

.form-control-solid:focus {
    background-color: rgba(255, 255, 255, 0.15);
    border-color: rgba(255, 255, 255, 0.4);
    color: #fff;
    box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.1);
}

.form-control-solid::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.btn-light {
    background-color: #fff;
    border-color: #fff;
    color: #667eea;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-light:hover {
    background-color: #f8f9fa;
    border-color: #f8f9fa;
    color: #667eea;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.link-light:hover {
    color: #fff !important;
    text-decoration: underline;
}

.alert {
    border-radius: 0.625rem;
    border: 0;
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.symbol-label {
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
    .w-lg-50 {
        width: 100% !important;
    }
    
    .order-1 {
        order: 2 !important;
    }
    
    .order-2 {
        order: 1 !important;
    }
    
    .d-flex.flex-lg-row-fluid.w-lg-50:first-child {
        display: none !important;
    }
}

/* Input icons hover effect */
.position-relative:hover .svg-icon {
    opacity: 1;
}

.svg-icon {
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

/* Loading animation */
.spinner-border {
    animation: spinner-border 0.75s linear infinite;
}

@keyframes spinner-border {
    to {
        transform: rotate(360deg);
    }
}

/* Password toggle button */
#togglePassword {
    cursor: pointer;
    background: transparent;
    border: none;
    transition: all 0.3s ease;
}

#togglePassword:hover {
    background: rgba(255, 255, 255, 0.1);
}

/* Form label */
.form-label {
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
    letter-spacing: 0.3px;
}

/* Invalid feedback custom */
.invalid-feedback {
    font-size: 0.875rem;
    margin-top: 0.5rem;
    border-radius: 0.375rem;
}

/* Alert icons */
.alert .svg-icon {
    flex-shrink: 0;
}

/* Smooth transitions */
* {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
</style>