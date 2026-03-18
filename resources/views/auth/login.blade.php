@extends('layouts.app')

@section('content')
<style>


    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #e3f2fd, #bbdefb, #90caf9);
        background-attachment: fixed;
        margin: 0;
        padding: 0;
        height: 100vh;
    }

    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        animation: fadeIn 1.2s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        padding: 40px 50px;
        width: 100%;
        max-width: 500px;
        text-align: center;
    }

    .login-card h2 {
        color: #0d6efd;
        font-weight: 700;
        margin-bottom: 20px;
        font-size: 28px;
        letter-spacing: 1px;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        text-align: left;
        display: block;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #ccc;
        padding: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 6px rgba(13, 110, 253, 0.4);
    }

    .btn-primary {
        width: 100%;
        background: linear-gradient(45deg, #0d6efd, #00bcd4);
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        background: linear-gradient(45deg, #00bcd4, #0d6efd);
        box-shadow: 0 8px 18px rgba(13, 110, 253, 0.3);
    }

    .form-check-label {
        color: #333;
        font-size: 14px;
    }

    .forgot-link {
        display: inline-block;
        margin-top: 15px;
        color: #0d6efd;
        font-weight: 500;
        text-decoration: none;
        transition: 0.3s;
    }

    .forgot-link:hover {
        text-decoration: underline;
        color: #1976d2;
    }

    .invalid-feedback {
        font-size: 13px;
    }

    @media (max-width: 576px) {
        .login-card {
            padding: 30px 25px;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <h2>🔐 Login to Your Account</h2>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3 text-start">
                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                <input id="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                @error('email')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="current-password">

                @error('password')
                    <span class="invalid-feedback d-block" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mb-3 form-check text-start">
                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                       {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">
                    {{ __('Remember Me') }}
                </label>
            </div>

            <button type="submit" class="btn btn-primary">{{ __('Login') }}</button>

            @if (Route::has('password.request'))
                <a class="forgot-link" href="{{ route('password.request') }}">
                    {{ __('Forgot Your Password?') }}
                </a>
            @endif
        </form>
    </div>
</div>
@endsection
