<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} - {{ $title ?? 'Admin Dashboard' }}</title>

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome + Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.3/css/dataTables.bootstrap5.css" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets_dashboard/css/style.css') }}">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.bootstrap5.js"></script>

    <!-- Highcharts -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets_dashboard/js/script.js') }}"></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div class="overlay"></div>
    <div class="main-container">
        <!-- Navbar -->
        <nav class="navbar navbar-expand navbar-light">
            <!-- Left Section (Toggle + Search) -->
            <div class="d-flex align-items-center navbar-left">
                <!-- Sidebar Toggle -->
                <a class="sidebar-toggle"><i class="fas fa-bars"></i></a>

                <!-- Search Form -->
                <form class="d-none d-sm-inline-block ms-2">
                    <div class="input-group input-group-navbar">
                        <input type="text" class="form-control" placeholder="Search…" aria-label="Search">
                        <button class="btn" type="button"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>

            <!-- Right Section (Icons + User) -->
            <ul class="navbar-nav ms-auto align-items-center gap-3 navbar-right">
                <!-- Language Dropdown -->
                <li class="nav-item dropdown me-2">
                    <a class="nav-flag dropdown-toggle" href="#" id="languageDropdown" data-bs-toggle="dropdown">
                        <img src="{{ asset('assets_dashboard/img/flag/us.png') }}" alt="English">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
                        <a class="dropdown-item" href="#">
                            <img src="{{ asset('assets_dashboard/img/flag/us.png') }}" class="align-middle me-1"> English
                        </a>
                        <a class="dropdown-item" href="#">
                            <img src="{{ asset('assets_dashboard/img/flag/es.png') }}" class="align-middle me-1"> Spanish
                        </a>
                        <a class="dropdown-item" href="#">
                            <img src="{{ asset('assets_dashboard/img/flag/ru.png') }}" class="align-middle me-1"> Russian
                        </a>
                    </div>
                </li>

                <!-- Fullscreen Icon -->
                <li class="nav-item me-2">
                    <a class="nav-icon js-fullscreen d-none d-lg-block" href="#"><i class="fas fa-expand"></i></a>
                </li>

                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-icon pe-md-0 dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <img src="{{ asset('assets_dashboard/img/avatar-3.jpg') }}" class="avatar img-fluid rounded" alt="User">
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        @auth
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user me-2"></i> Profile
                            </a>
                        @endauth
                        <a class="dropdown-item" href="#"><i class="fas fa-chart-pie me-2"></i> Analytics</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings & Privacy</a>
                        <a class="dropdown-item" href="#"><i class="fas fa-question-circle me-2"></i> Help Center</a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-sign-out-alt me-2"></i> Log out
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Sidebar -->
            <aside id="sidebar" class="text-white vh-100 p-3">
                <!-- Sidebar Brand -->
                <div class="text-center mb-4">
                    <h5 class="fw-bold">Hotel Reservation</h5>
                </div>

                <!-- User Profile Section -->
                <div class="text-center mb-3">
                    <img src="{{ asset('assets_dashboard/img/avatar.jpg') }}" class="rounded-circle img-fluid mb-2" alt="User Avatar" style="width:80px; height:80px;">
                    <div class="mb-0">
                        <small class="text-secondary mb-0">
                            @auth
                                @php $role = auth()->user()->role ?? 'user'; @endphp
                                @if($role === 'super-admin')
                                    Super Admin
                                @elseif($role === 'staff')
                                    Staff
                                @else
                                    User
                                @endif
                            @else
                                Guest
                            @endauth
                        </small>
                    </div>
                </div>

                <hr class="border-secondary">

                <!-- Sidebar Navigation -->
                <ul class="nav flex-column">
                    @auth
                        @if($role === 'super-admin')
                            <!-- Dashboards for super-admin only -->
                            <li class="nav-item">
                                <a class="nav-link text-white" data-bs-toggle="collapse" href="#dashboards" role="button" aria-expanded="false" aria-controls="dashboards">
                                    <i class="fas fa-sliders-h"></i>
                                    Dashboards
                                </a>
                                <div class="collapse" id="dashboards">
                                    <ul class="nav flex-column ms-3">
                                        <li class="nav-item">
                                            <a href="{{ route('analytics') }}" class="nav-link text-white {{ request()->routeIs('analytics') ? 'active bg-dark text-white' : '' }}">
                                                Analytics
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('setting') }}" class="nav-link text-white {{ request()->routeIs('setting') ? 'active bg-dark text-white' : '' }}">
                                                Settings
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        @endif

                        @if(in_array($role, ['super-admin', 'staff']))
                            <!-- Pages Section for staff and super-admin -->
                            <li class="nav-item">
                                <a class="nav-link text-white" data-bs-toggle="collapse" href="#pages" role="button" aria-expanded="false" aria-controls="pages">
                                    <i class="fas fa-th-large"></i>
                                    Pages
                                </a>
                                <div class="collapse" id="pages">
                                    <ul class="nav flex-column ms-3">
                                        @if($role === 'super-admin')
                                            <li class="nav-item">
                                                <a href="{{ route('users.index') }}" class="nav-link text-white {{ request()->routeIs('users.*') ? 'active bg-dark text-white' : '' }}">Users</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('hotels.index') }}" class="nav-link text-white {{ request()->routeIs('hotels.*') ? 'active bg-dark text-white' : '' }}">Hotels</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('rooms.index') }}" class="nav-link text-white {{ request()->routeIs('rooms.*') ? 'active bg-dark text-white' : '' }}">Rooms</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('services.index') }}" class="nav-link text-white {{ request()->routeIs('services.*') ? 'active bg-dark text-white' : '' }}">Services</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('discounts.index') }}" class="nav-link text-white {{ request()->routeIs('discounts.*') ? 'active bg-dark text-white' : '' }}">Discounts</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('permissions.index') }}" class="nav-link text-white {{ request()->routeIs('permissions.*') ? 'active bg-dark text-white' : '' }}">Permissions</a>
                                            </li>
                                        @endif
                                        <li class="nav-item">
                                            <a href="{{ route('reservations.index') }}" class="nav-link text-white {{ request()->routeIs('reservations.*') ? 'active bg-dark text-white' : '' }}">Reservations</a>
                                        </li>
                                        @if($role === 'staff')
                                            <li class="nav-item">
                                                <a href="{{ route('users.index') }}" class="nav-link text-white {{ request()->routeIs('users.*') ? 'active bg-dark text-white' : '' }}">Users</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('services.index') }}" class="nav-link text-white {{ request()->routeIs('services.*') ? 'active bg-dark text-white' : '' }}">Services</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('rooms.index') }}" class="nav-link text-white {{ request()->routeIs('rooms.*') ? 'active bg-dark text-white' : '' }}">Rooms</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('discounts.index') }}" class="nav-link text-white {{ request()->routeIs('discounts.*') ? 'active bg-dark text-white' : '' }}">Discounts</a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                        @else
                            <li class="nav-item">
                                <a href="{{ route('profile.edit') }}" class="nav-link text-white {{ request()->routeIs('profile.*') ? 'active bg-dark text-white' : '' }}">My Profile</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('reservations.index') }}" class="nav-link text-white {{ request()->routeIs('reservations.*') ? 'active bg-dark text-white' : '' }}">My Reservations</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link text-white">Login</a>
                        </li>
                    @endauth
                </ul>
            </aside>

            <!-- Main Content -->
            <main class="main-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-info alert-dismissible fade show m-3" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
