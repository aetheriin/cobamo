@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(to bottom, #F6E39C 0%, #D8BFA3 100%);
        min-height: 100vh;
        width: 100%;
        display: flex;
        align-items: center;     
        justify-content: center; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding: 20px;           
        box-sizing: border-box;
        
        margin: 0;                    
        background-attachment: fixed; 
        background-repeat: no-repeat; 
        background-size: cover;       
    }

    /* 2. Container tidak perlu width 100% kaku, cukup bungkus card */
    .register-container {
        width: 100%;
        display: flex;
        justify-content: center;
    }

    /* 3. Kartu Register - DIPERKECIL AGAR PAS DI LAYAR */
    .register-card {
        background: white;
        border-radius: 15px; /* Radius sedikit dikurangi agar lebih manis */
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        width: 100%;
        max-width: 480px;        /* 🔥 Dikecilkan dari 850px ke 480px agar lebih ramping */
        margin: 0 auto;
        animation: slideUp 0.5s ease-out;
        position: relative;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .register-header {
        background: linear-gradient(135deg, #e8d18a 0%, #c9aa8f 100%);
        padding: 25px 30px; /* 🔥 Padding dikurangi dari 40px ke 25px */
        text-align: center;
        border-bottom: 3px solid rgba(90, 74, 58, 0.1);
    }

    .register-header h2 {
        color: #5a4a3a;
        font-size: 24px; 
        font-weight: 700;
        margin: 0;
        text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.5);
    }

    .register-header p {
        color: #6d5d4d;
        margin: 5px 0 0 0;
        font-size: 14px;
    }

    .register-body {
        padding: 30px 40px; /* 🔥 Padding dikurangi drastis dari 50px ke 30px */
        background: #ffffff;
    }

    .form-group { margin-bottom: 20px; } /* Jarak antar input dikurangi */

    .form-label {
        display: block;
        margin-bottom: 6px;
        color: #5a4a3a;
        font-weight: 600;
        font-size: 13px; /* Font label sedikit lebih kecil */
    }

    .form-input {
        width: 100%;
        padding: 12px 15px; /* 🔥 Padding input dikurangi */
        border: 2px solid #e8e8e8;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #fafafa;
        box-sizing: border-box;
    }

    .form-input.is-invalid { border-color: #e74c3c; }

    .form-input:focus {
        outline: none;
        border-color: #D8BFA3;
        background: white;
        box-shadow: 0 0 0 4px rgba(216, 191, 163, 0.1);
    }

    .invalid-feedback {
        color: #e74c3c;
        font-size: 12px;
        margin-top: 4px;
        display: block;
    }

    /* Icons */
    .input-icon-wrapper { position: relative; }
    
    .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 16px;
        pointer-events: none;
    }

    .input-icon-wrapper .form-input { padding-left: 42px; }

    /* Button */
    .btn-register {
        width: 100%;
        padding: 12px; /* 🔥 Padding tombol dikurangi */
        background: linear-gradient(135deg, #F6E39C 0%, #D8BFA3 100%);
        color: #5a4a3a;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(216, 191, 163, 0.4);
        margin-top: 5px;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(216, 191, 163, 0.6);
    }

    .login-link {
        text-align: center;
        margin-top: 20px;
        color: #666;
        font-size: 13px;
    }

    .login-link a {
        color: #D8BFA3;
        text-decoration: none;
        font-weight: 600;
    }

    .login-link a:hover {
        color: #c0a78b;
        text-decoration: underline;
    }

    /* =========================================
       RESPONSIVE (MEDIA QUERIES)
       ========================================= */
    
    /* Untuk Tablet & HP */
    @media (max-width: 768px) {
        .register-card {
            max-width: 100%; /* Full width di layar kecil */
        }

        .register-body {
            padding: 25px 20px;
        }
        
        .register-header {
            padding: 20px;
        }

        .register-header h2 {
            font-size: 22px;
        }
    }
</style>

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <h2>{{ __('Create Account') }}</h2>
            <p>{{ __('Join us today') }}</p>
        </div>

        <div class="register-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">{{ __('Name') }}</label>
                    <div class="input-icon-wrapper">
                        <span class="input-icon">👤</span>
                        <input 
                            id="name" 
                            type="text" 
                            class="form-input @error('name') is-invalid @enderror" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required 
                            autocomplete="name" 
                            autofocus
                            placeholder="Enter your full name"
                        >
                    </div>
                    @error('name')
                        <span class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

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
                            autocomplete="new-password"
                            placeholder="Create a password"
                        >
                    </div>
                    @error('password')
                        <span class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                    <div class="input-icon-wrapper">
                        <span class="input-icon">🔐</span>
                        <input 
                            id="password-confirm" 
                            type="password" 
                            class="form-input" 
                            name="password_confirmation" 
                            required 
                            autocomplete="new-password"
                            placeholder="Confirm your password"
                        >
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    {{ __('Register') }}
                </button>

                <div class="login-link">
                    {{ __('Already have an account?') }} 
                    <a href="{{ route('login') }}">{{ __('Login here') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection