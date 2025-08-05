@extends('layouts.app')

@section('auth')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #e0f2fe, #f0fdfa);
        }

        .card {
            border-radius: 1rem !important;
        }

        .form-control {
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
        }

        .btn-primary {
            background-color: #4f46e5;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #3730a3;
        }

        .form-check-input:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        .text-primary {
            color: #4f46e5 !important;
        }

        .alert {
            font-size: 0.9rem;
        }

        .auth-logo {
            width: 100px;
            margin-bottom: 1rem;
        }

        .auth-wrapper {
            padding-top: 5rem;
            padding-bottom: 5rem;
        }
    </style>

    <div class="col-md-8 col-lg-6 col-xxl-4 mx-auto auth-wrapper">
        <div class="card shadow-lg border-0">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <a href="/" class="d-block">
                        <img src="admin/assets/images/auth/logo.png" alt="Logo" class="auth-logo">
                    </a>
                    <h4 class="fw-bold mb-0">Login ke Sistem</h4>
                </div>

                @if (session()->has('password-success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('password-success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" class="form-control" name="email" value="{{ old('email') }}"
                            required autocomplete="email" autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" id="password" class="form-control" name="password" required>
                    </div>
                        
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">Ingat perangkat ini</label>
                        </div>
                        <a href="#" class="text-decoration-none text-primary fw-semibold">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fs-5 rounded">Login</button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0">Kembali ke <a href="/" class="text-primary fw-semibold">Home</a></p>
                </div>
            </div>
        </div>
    </div>
@endsection
