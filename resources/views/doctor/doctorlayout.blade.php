<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}"> --}}
    

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    @yield('custom-page-css')

</head>

<body>

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            MedCare
        </div>

        <div class="nav-section">{{ __('app.workspace') }}</div>

        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active' : ''}}">
                <i class="bi bi-grid"></i> {{ __('app.dashboard') }}
            </a>
            <a href="{{ route('patients.index') }}" class="nav-link {{ Route::is('patients.index') ? 'active' : ''}}">
                <i class="bi bi-people"></i> {{ __('app.patients') }}
            </a>
            <a href="{{ route('appointments.index') }}" class="nav-link {{ Route::is('appointments.index') ? 'active' : ''}}">
                <i class="bi bi-calendar3"></i> {{ __('app.appointments') }}
            </a>
            <a href="#" class="nav-link">
                <i class="bi bi-file-earmark-medical"></i> {{ __('app.medical-records') }}
            </a>
            <a href="#" class="nav-link">
                <i class="bi bi-prescription2"></i> {{ __('app.prescriptions') }}
            </a>
        </nav>

        <div class="nav-section">{{ __('app.management') }}</div>

        <nav class="nav flex-column">
            <a href="#" class="nav-link">
                <i class="bi bi-cash-stack"></i> {{ __('app.billing') }}
            </a>
            <a href="#" class="nav-link">
                <i class="bi bi-bar-chart"></i> {{ __('app.reports') }}
            </a>
            <a href="#" class="nav-link">
                <i class="bi bi-gear"></i> {{ __('app.settings') }}
            </a>
        </nav>

        <div class="mt-auto pt-5">
            <div class="card-custom p-3">
                <div class="stat-icon icon-teal mb-3">
                    <i class="bi bi-headset"></i>
                </div>
                <div class="fw-bold mb-1">{{ __('app.need-assistance') }}</div>
                <small class="text-muted-custom">{{ __('app.contact-support-message') }}</small>
                <button class="btn btn-soft btn-sm w-100 mt-3">
                    {{ __('app.contact-support') }}
                </button>
            </div>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <main class="main-content">

        @include('notifications.session-notifications')

        <!-- TOP NAVBAR -->
        <header class="topbar d-flex align-items-center justify-content-between">

            <button class="mobile-menu-toggle" id="sidebarToggle" type="button" aria-label="Open navigation menu"
                aria-controls="sidebar" aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>


            <div>
                <div class="fw-bold">{{ __('app.good-morning') }}, Dr. Smith</div>
                <small class="text-muted-custom">Wednesday, November 18, 2026</small>
            </div>

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-outline-custom btn-icon position-relative">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        3
                    </span>
                </button>

                <form method="POST" action="{{ route('organizations.switch') }}">
                    @csrf
                    <select name="organization_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">{{ __('app.switch-organization') }}</option>
                        @php
                            $organizationMembers = auth()->user()->organizationMembers()
                                ->where('status', 'active')
                                ->with('organization:id,name')
                                ->get();
                        @endphp
                        @foreach($organizationMembers as $member)
                            <option value="{{ $member->organization_id }}"
                                {{ session('active_organization_id') == $member->organization_id ? 'selected' : '' }}>
                                {{ $member->organization->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <div class="dropdown">
                    <button class="btn btn-outline-custom d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <div class="profile-avatar">DS</div>
                        <span class="d-none d-sm-inline">Dr. Smith</span>
                        <i class="bi bi-chevron-down"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">
                                <i class="bi bi-person me-2"></i> {{ __('app.my-profile') }}
                            </a></li>
                        <li><a class="dropdown-item" href="#">
                                <i class="bi bi-gear me-2"></i> {{ __('app.settings') }}
                            </a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="post" id="logout-form" class="d-none">
                                @csrf
                            </form>
                            <button class="dropdown-item text-danger" form="logout-form">
                                <i class="bi bi-box-arrow-right me-2"></i> {{ __('auth.logout') }}
                            </button>
                        </li>
                    </ul>
                </div>

            </div>
        </header>
        
        
        
        <div class="container-fluid p-3 p-lg-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                @yield('title')
            </div>


            @yield('content')
        </div>
    </main>

    {{-- <script src="{{ asset('js/datatables.min.js') }}"></script> --}}
    <script src="{{ asset('js/custom.js') }}"></script>

    @yield('custom-page-js')
</body>

</html>