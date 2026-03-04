<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hotel Booking')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100"
      style="background-image: url('{{ asset('hotelBackground.jpg') }}');
             background-size: cover;
             background-position: center;
             background-repeat: no-repeat;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg 
        {{ Auth::check() && Auth::user()->role === 'admin' ? 'navbar-light bg-info' : 'navbar-dark bg-dark' }}">
        <div class="container">

            <!-- Brand (unclickable) -->
            <span class="navbar-brand" style="cursor: default;">Hotel Booking</span>

            <!-- Toggler for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0
                    {{ Auth::check() && Auth::user()->role === 'admin' ? 'text-dark' : '' }}">
                    
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('home')) active @endif"
                           href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('bookings')) active @endif"
                           href="{{ route('bookings') }}">
                            Bookings
                        </a>
                    </li>

                    <!-- Customer only -->
                    @if(Auth::check() && Auth::user()->role !== 'admin')
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('bookings.create')) active @endif"
                               href="{{ route('bookings.create') }}">
                                Add Booking
                            </a>
                        </li>
                    @endif

                    <!-- Admin only -->
                    @if(Auth::check() && Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register_admin_form') }}">
                                Register User
                            </a>
                        </li>
                    @endif
                </ul>

                <!-- Right side links -->
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                               data-bs-toggle="dropdown" aria-expanded="false">
                                {{ Auth::user()->name }}
                                @if(Auth::user()->role === 'admin')
                                    <span class="badge bg-dark text-white ms-1">Admin</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile') }}">Profile</a>
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>

            </div>
        </div>
    </nav>

    <!-- Main content -->
    <div class="container mt-4 flex-grow-1">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        &copy; {{ date('Y') }} Hotel Booking. All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
