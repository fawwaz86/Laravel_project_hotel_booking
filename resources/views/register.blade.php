<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Register Page</title>
</head>

<body class="min-vh-100 d-flex align-items-center"
    style="background-image: url('{{ asset('registerBackground.jpg') }}');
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

                <!-- Register Card -->
                <div class="card shadow">
                    <div class="card-header">
                        <h3 class="card-title text-center mb-0">Register</h3>
                    </div>

                    <div class="card-body">

                        @if (Session::has('success'))
                            <div class="alert alert-success">
                                {{ Session::get('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register') }}" method="POST">
                            @csrf

                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="John Cena"
                                    oninput="checkName()" required>
                                <div id="nameHint" class="form-text text-danger d-none">
                                    Name cannot be empty.
                                </div>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}" placeholder="0123456789"
                                    oninput="checkPhone()" required>
                                <div id="phoneHint" class="form-text text-danger d-none">
                                    Please enter a valid contact number.
                                </div>
                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="johncena@gmail.com"
                                    oninput="checkEmail()" required>
                                <div id="emailHint" class="form-text text-danger d-none">
                                    Please enter a valid email address.
                                </div>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    minlength="5"
                                    oninput="checkPasswordLength(); checkPasswordMatch();" required>
                                <div id="passwordHint" class="form-text text-danger d-none">
                                    Password must be at least 5 characters long.
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation"
                                    class="form-control"
                                    oninput="checkPasswordMatch()" required>
                                <div id="confirmPasswordHint" class="form-text text-danger d-none">
                                    Confirm password must match with password.
                                </div>
                            </div>

                            <!-- Register Button -->
                            <div class="d-grid mb-3">
                                <button class="btn btn-primary">Register</button>
                            </div>

                            <!-- Login Link -->
                            <div class="text-center">
                                <span>Already registered?</span>
                                <a href="{{ route('login') }}" class="btn btn-link p-0 ms-1">
                                    Login
                                </a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/validate.js') }}" defer></script>
</body>

</html>
