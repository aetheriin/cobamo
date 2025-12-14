@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #F6E39C 0%, #D8BFA3 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-container {
        width: 100%;
        padding: 20px;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        max-width: 550px;
        margin: 0 auto;
        animation: slideUp 0.5s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        background: linear-gradient(135deg, #e8d18a 0%, #c9aa8f 100%);
        padding: 50px 40px;
        text-align: center;
        border-bottom: 3px solid rgba(90, 74, 58, 0.1);
    }

    .login-header h2 {
        color: #5a4a3a;
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.5);
    }

    .login-header p {
        color: #6d5d4d;
        margin: 10px 0 0 0;
        font-size: 14px;
    }

    .login-body {
        padding: 50px 40px;
        background: #ffffff;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #5a4a3a;
        font-weight: 600;
        font-size: 14px;
    }

    .form-input {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e8e8e8;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #fafafa;
    }

    .form-input:focus {
        outline: none;
        border-color: #D8BFA3;
        background: white;
        box-shadow: 0 0 0 4px rgba(216, 191, 163, 0.1);
    }

    .form-input.is-invalid {
        border-color: #e74c3c;
    }

    .invalid-feedback {
        color: #e74c3c;
        font-size: 13px;
        margin-top: 6px;
        display: block;
    }

    .remember-group {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
    }

    .remember-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin-right: 8px;
        cursor: pointer;
        accent-color: #D8BFA3;
    }

    .remember-group label {
        color: #666;
        font-size: 14px;
        cursor: pointer;
        margin: 0;
    }

    .btn-login {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #F6E39C 0%, #D8BFA3 100%);
        color: #5a4a3a;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(216, 191, 163, 0.4);
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(216, 191, 163, 0.6);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .forgot-password {
        text-align: center;
        margin-top: 20px;
    }

    .forgot-password a {
        color: #D8BFA3;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .forgot-password a:hover {
        color: #c0a78b;
        text-decoration: underline;
    }

    .input-icon-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 18px;
    }

    .input-icon-wrapper .form-input {
        padding-left: 50px;
    }

    @media (max-width: 576px) {
        .login-card {
            border-radius: 15px;
        }

        .login-header {
            padding: 30px 20px;
        }

        .login-header h2 {
            font-size: 24px;
        }

        .login-body {
            padding: 30px 20px;
        }
    }
</style>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h2>{{ __('Welcome Back') }}</h2>
            <p>{{ __('Login to continue') }}</p>
        </div>

        <div class="login-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                    <div class="input-icon-wrapper">
                        <span class="input-icon">📧</span>
                        <input 
                            id="email" 
                            type="email" 
                            class="form-input @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autocomplete="email" 
                            autofocus
                            placeholder="your@email.com"
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <div class="input-icon-wrapper">
                        <span class="input-icon">🔒</span>
                        <input 
                            id="password" 
                            type="password" 
                            class="form-input @error('password') is-invalid @enderror" 
                            name="password" 
                            required 
                            autocomplete="current-password"
                            placeholder="Enter your password"
                        >
                    </div>
                    @error('password')
                        <span class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="remember-group">
                    <input 
                        type="checkbox" 
                        name="remember" 
                        id="remember" 
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    <label for="remember">
                        {{ __('Remember Me') }}
                    </label>
                </div>

                <button type="submit" class="btn-login">
                    {{ __('Login') }}
                </button>


            </form>
        </div>
    </div>
</div>
@endsection