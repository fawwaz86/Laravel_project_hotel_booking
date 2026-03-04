<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login Page</title>
</head>

<body class="min-vh-100 d-flex align-items-center"
    style="background-image: url('{{ asset('loginBackground.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;">

    <div class="container">
        <div class="row justify-content-end">
            <div class="col-lg-4">

                <!-- Hotel Booking Title -->
                <h1 class="text-center text-white mb-4 fw-bold">
                    Hotel Booking
                </h1>

                <!-- Login Card -->
                <div class="card shadow">

                    <div class="card-header">
                        <h3 class="card-title text-center mb-0">Login</h3>
                    </div>

                    <div class="card-body">

                        <!-- Success message -->
                        @if (Session::has('success'))
                            <div class="alert alert-success">
                                {{ Session::get('success') }}
                            </div>
                        @endif

                        <!-- Error message -->
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <!-- Login Form -->
                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="johncena@gmail.com" value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    minlength="5" required>
                                @error('password')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <!-- Login Button -->
                            <div class="d-grid mb-3">
                                <button class="btn btn-primary">Login</button>
                            </div>

                            <!-- Register Link -->
                            <div class="text-center">
                                <span>New user?</span>
                                <a href="{{ route('register') }}" class="btn btn-link p-0 ms-1">
                                    Register
                                </a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
