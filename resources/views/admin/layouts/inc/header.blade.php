<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin - Mario Publishers</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ asset('images/logo/Favicon.png') }}" rel="icon">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('admin/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('admin/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('admin/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/css/custom.css') }}" rel="stylesheet">

    <!-- Crud - Template Stylesheet -->
    <link href="{{ asset('admin/css/crud.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

    <link rel="stylesheet" href="{{ asset('plugins/icofont/icofont.min.css') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <link href="{{ asset('build/assets/app-BGA_uVkN.css') }}" rel="stylesheet">
    <link href="{{ asset('build/assets/app-BjCBnTiP.js') }}" rel="stylesheet">

    <!-- CKEditor -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

</head>

<body>
    <div class="position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="{{ url('/') }}" class="navbar-brand mx-4 mb-3" target="_blank">
                    <img src="{{ asset('images/logo/Logo.png') }}" alt="Mario Publishers" class="logo-image admin-logo">
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="{{ asset('admin/img/user.jpg') }}" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Mario</h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ Request::routeIs('blogs.index') || Request::routeIs('blogs.create') ? 'active' : '' }}" data-bs-toggle="dropdown"><i class="fas fa-blog me-2"></i>{{ __('Blogs') }}</a>
                        <div class="dropdown-menu bg-transparent border-0 px-2">
                            <a href="{{ route('blogs.index') }}" class="dropdown-item">
                                <i class="fas fa-minus me-2"></i>{{ __('All Blogs') }}
                            </a>
                            <a href="{{ route('blogs.create') }}" class="dropdown-item">
                                <i class="fas fa-minus me-2"></i>{{ __('Create Blog') }}
                            </a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ Request::routeIs('services.index') || Request::routeIs('services.create') ? 'active' : '' }}" data-bs-toggle="dropdown"><i class="fas fa-tools me-2"></i>{{ __('Services') }}</a>
                        <div class="dropdown-menu bg-transparent border-0 px-2">
                            <a href="{{ route('services.index') }}" class="dropdown-item">
                                <i class="fas fa-minus me-2"></i>{{ __('All Service') }}
                            </a>
                            <a href="{{ route('services.create') }}" class="dropdown-item">
                                <i class="fas fa-minus me-2"></i>{{ __('Create Service') }}
                            </a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ Request::routeIs('portfolios.index') || Request::routeIs('portfolios.create') ? 'active' : '' }}" data-bs-toggle="dropdown"><i class="fas fa-book me-2"></i>{{ __('Portfolio') }}</a>
                        <div class="dropdown-menu bg-transparent border-0 px-2">
                            <a href="{{ route('portfolios.index') }}" class="dropdown-item">
                                <i class="fas fa-minus me-2"></i>{{ __('All Portfolio') }}
                            </a>
                            <a href="{{ route('portfolios.create') }}" class="dropdown-item">
                                <i class="fas fa-minus me-2"></i>{{ __('Create Portfolio') }}
                            </a>
                        </div>
                    </div>
                    <a href="{{ route('clients.index') }}" class="nav-item nav-link {{ Request::routeIs('clients.index') ? 'active' : '' }}"><i class="fa fa-users me-2"></i>{{ __('Clients') }}</a>
                    <a href="javascript:void(0)" class="nav-item nav-link" onclick="event.preventDefault(); document.getElementById('clearCacheForm').submit();"><i class="fa fa-refresh me-2"></i>{{ __('Clear Cache') }}</a>
                    <form id="clearCacheForm" action="{{ route('admin.clearCache') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle {{ Request::routeIs('profile.edit') ? 'active' : '' }}" data-bs-toggle="dropdown"><i class="fas fa-cog me-2"></i>{{ __('Setting') }}</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">{{ __('Profile') }}</a>
                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="{{ route('admin.dashboard') }}" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="{{ asset('admin/img/user.jpg') }}" alt="" style="width: 40px; height: 40px; display: inline;">
                            <span class="d-none d-lg-inline-flex">Admin</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item">{{ __('Dashboard') }}</a>
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">{{ __('My Profile') }}</a>
                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->