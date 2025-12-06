<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password - Inventory</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #2d7dd2;
            --primary-dark: #1a5ca6;
            --primary-light: #4ba3e8;
            --secondary: #10b981;
            --secondary-dark: #059669;
            --accent: #3b82f6;
            --accent-dark: #2563eb;
            --danger: #ef4444;
            --success: #10b981;
            --dark: #1e293b;
            --darker: #0f172a;
            --dark-light: #334155;
            --light: #ffffff;
            --light-gray: #f8fafc;
            --gray: #64748b;
            --gray-light: #e2e8f0;
            --glass: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(226, 232, 240, 0.8);
        }

        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body {
            font-family: 'Instrument Sans', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f8fafc 100%);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Background Animation */
        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 15% 25%, rgba(45, 125, 210, 0.04) 0%, transparent 45%),
                radial-gradient(circle at 85% 75%, rgba(59, 130, 246, 0.04) 0%, transparent 45%),
                radial-gradient(circle at 55% 90%, rgba(16, 185, 129, 0.03) 0%, transparent 45%);
            animation: float 35s infinite linear alternate;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-30px, 20px) rotate(90deg); }
            50% { transform: translate(20px, -30px) rotate(180deg); }
            75% { transform: translate(-20px, 10px) rotate(270deg); }
            100% { transform: translate(30px, -20px) rotate(360deg); }
        }

        /* Floating Elements */
        .floating-element {
            position: absolute;
            z-index: 0;
            opacity: 0.6;
        }

        .element-1 {
            width: 180px;
            height: 180px;
            top: 10%;
            right: 15%;
            background: linear-gradient(135deg, rgba(45, 125, 210, 0.06), rgba(59, 130, 246, 0.06));
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: float-element 25s infinite ease-in-out;
        }

        .element-2 {
            width: 120px;
            height: 120px;
            bottom: 20%;
            left: 10%;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.04), rgba(5, 150, 105, 0.04));
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            animation: float-element 20s infinite ease-in-out reverse;
        }

        .element-3 {
            width: 90px;
            height: 90px;
            top: 60%;
            right: 20%;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.03), rgba(37, 99, 235, 0.03));
            border-radius: 30% 70% 50% 50% / 50% 50% 50% 50%;
            animation: float-element 15s infinite ease-in-out;
        }

        @keyframes float-element {
            0%, 100% { transform: translate(0, 0) rotate(0deg) scale(1); }
            33% { transform: translate(20px, -15px) rotate(120deg) scale(1.1); }
            66% { transform: translate(-15px, 20px) rotate(240deg) scale(0.9); }
        }

        /* Back Home Link */
        .back-home {
            position: fixed;
            top: 2rem;
            left: 2rem;
            color: var(--gray);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            padding: 0.7rem 1.2rem;
            border-radius: 1rem;
            background: var(--glass);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            font-weight: 500;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .back-home:hover {
            color: var(--primary);
            background: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(45, 125, 210, 0.15);
        }

        /* Main Container */
        .container {
            max-width: 460px;
            width: 100%;
            background: white;
            backdrop-filter: blur(20px);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 
                0 20px 40px rgba(45, 125, 210, 0.08),
                0 8px 16px rgba(0, 0, 0, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            border: 1.5px solid var(--glass-border);
            position: relative;
            z-index: 1;
        }

        /* Logo */
        .logo {
            text-align: center;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.8rem;
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 50%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-block;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .logo-subtitle {
            color: var(--gray);
            font-size: 0.85rem;
            margin-top: 0.4rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* Form Header */
        .form-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
            color: var(--dark);
            line-height: 1.3;
        }

        .form-subtitle {
            color: var(--gray);
            font-size: 0.85rem;
            line-height: 1.5;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.2rem;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: var(--primary);
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 0.85rem 1.2rem;
            background: var(--light-gray);
            border: 2px solid var(--gray-light);
            border-radius: 0.8rem;
            color: var(--dark);
            font-size: 0.9rem;
            transition: all 0.3s ease;
            font-family: 'Instrument Sans', sans-serif;
            font-weight: 500;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(45, 125, 210, 0.1);
            transform: translateY(-1px);
        }

        .form-input::placeholder {
            color: var(--gray);
            opacity: 0.7;
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            cursor: pointer;
            transition: color 0.3s ease;
            background: none;
            border: none;
            font-size: 1rem;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .input-icon:hover {
            color: var(--primary);
            background: rgba(45, 125, 210, 0.1);
        }

        /* Buttons */
        .btn {
            width: 100%;
            padding: 0.85rem;
            border-radius: 0.8rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            box-shadow: 0 4px 12px rgba(45, 125, 210, 0.15);
            font-family: 'Instrument Sans', sans-serif;
            letter-spacing: 0.3px;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::after {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(45, 125, 210, 0.25);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--gray);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-left: 0.3rem;
            padding: 0.2rem 0.6rem;
            border-radius: 0.4rem;
        }

        .login-link a:hover {
            color: var(--primary-dark);
            background: rgba(45, 125, 210, 0.1);
            text-decoration: none;
        }

        /* Alerts & Messages */
        .alert {
            padding: 0.8rem 1rem;
            border-radius: 0.8rem;
            margin-bottom: 1.2rem;
            background: rgba(34, 197, 94, 0.08);
            border: 1px solid rgba(34, 197, 94, 0.2);
            color: #059669;
            font-size: 0.8rem;
            line-height: 1.5;
            font-weight: 500;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .alert-success {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 2px solid #86efac;
            color: #059669;
        }

        .alert-error {
            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
            border: 2px solid #fca5a5;
            color: #dc2626;
        }

        .alert-error i {
            color: #dc2626;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.3rem;
            display: block;
            line-height: 1.4;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .error-message i {
            font-size: 0.7rem;
        }

        /* Password strength indicator */
        .password-strength {
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .strength-meter {
            flex: 1;
            height: 4px;
            background: var(--gray-light);
            border-radius: 2px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak .strength-fill {
            width: 33%;
            background: #dc2626;
        }
        
        .strength-medium .strength-fill {
            width: 66%;
            background: #d97706;
        }
        
        .strength-strong .strength-fill {
            width: 100%;
            background: #059669;
        }

        .strength-weak .strength-text { color: #dc2626; }
        .strength-medium .strength-text { color: #d97706; }
        .strength-strong .strength-text { color: #059669; }

        .strength-text {
            min-width: 60px;
            text-transform: uppercase;
            font-size: 0.65rem;
        }

        /* Password requirements */
        .password-requirements {
            background: var(--light-gray);
            border: 2px solid var(--gray-light);
            border-radius: 0.8rem;
            padding: 1rem;
            margin-top: 0.5rem;
            margin-bottom: 1rem;
        }

        .requirements-title {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.8rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .requirements-list {
            list-style: none;
        }

        .requirement-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.3rem;
            font-size: 0.75rem;
            color: var(--gray);
        }

        .requirement-item.valid {
            color: #059669;
        }

        .requirement-item i {
            font-size: 0.6rem;
            width: 14px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.5s ease-out forwards;
            opacity: 0;
        }

        .animate-slide-in {
            animation: slideIn 0.4s ease-out forwards;
            opacity: 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
                align-items: center;
            }
            
            .back-home {
                top: 1rem;
                left: 1rem;
                font-size: 0.85rem;
                padding: 0.6rem 1rem;
            }
            
            .container {
                max-width: 100%;
                padding: 1.5rem;
                border-radius: 1.2rem;
            }
            
            .logo-text {
                font-size: 1.8rem;
            }
            
            .form-title {
                font-size: 1.3rem;
            }
            
            .form-subtitle {
                font-size: 0.85rem;
                margin-bottom: 1.25rem;
            }
            
            .form-group {
                margin-bottom: 1.1rem;
            }
            
            .form-input {
                padding: 0.8rem 1.1rem;
                font-size: 0.85rem;
            }
            
            .btn {
                padding: 0.8rem;
                font-size: 0.85rem;
            }
            
            .login-link {
                margin-top: 1.25rem;
                font-size: 0.75rem;
            }
            
            .element-1,
            .element-2,
            .element-3 {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 1.25rem;
                border-radius: 1rem;
            }
            
            .logo-text {
                font-size: 1.6rem;
            }
            
            .logo-subtitle {
                font-size: 0.75rem;
            }
            
            .form-title {
                font-size: 1.2rem;
            }
            
            .form-input {
                padding: 0.75rem 1rem;
                font-size: 0.85rem;
            }
            
            .btn {
                padding: 0.75rem;
                font-size: 0.85rem;
            }
            
            .password-requirements {
                padding: 0.8rem;
            }
            
            .login-link {
                font-size: 0.75rem;
            }
        }

        @media (max-width: 360px) {
            .container {
                padding: 1rem;
            }
            
            .back-home {
                top: 0.75rem;
                left: 0.75rem;
                font-size: 0.75rem;
                padding: 0.5rem 0.8rem;
            }
            
            .logo {
                margin-bottom: 1rem;
            }
            
            .logo-text {
                font-size: 1.4rem;
            }
            
            .form-header {
                margin-bottom: 1rem;
            }
            
            .form-title {
                font-size: 1.1rem;
            }
        }

        /* Focus styles for accessibility */
        .btn:focus-visible,
        .form-input:focus-visible,
        .back-home:focus-visible,
        .login-link a:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
        }

        /* Loading spinner */
        .spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Password Reset Specific Styles */
        .reset-icon {
            text-align: center;
            margin-bottom: 1rem;
        }

        .reset-icon i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        /* Password visibility toggle */
        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1rem;
            padding: 0.3rem;
            border-radius: 50%;
            transition: all 0.3s ease;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            color: var(--primary);
            background: rgba(45, 125, 210, 0.1);
        }

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <!-- Background Animation -->
    <div class="bg-animation"></div>
    
    <!-- Floating Elements -->
    <div class="floating-element element-1"></div>
    <div class="floating-element element-2"></div>
    <div class="floating-element element-3"></div>

    <!-- Back to Home -->
    <a href="{{ url('/') }}" class="back-home animate-slide-in">
        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
    </a>

    <div class="container animate-fade-in" style="animation-delay: 0.1s;">
        <div class="logo">
            <div class="logo-text">InventoryFlow</div>
            <div class="logo-subtitle">Management System</div>
        </div>

        <div class="form-header">
            <div class="reset-icon">
                <i class="fas fa-key"></i>
            </div>
            <h1 class="form-title">Reset Password Baru</h1>
            <p class="form-subtitle">
                Masukkan alamat email Anda dan buat password baru untuk akun Anda
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error animate-fade-in" style="animation-delay: 0.2s;">
                <i class="fas fa-exclamation-circle"></i> Terdapat kesalahan dalam pengisian form
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div class="form-group animate-fade-in" style="animation-delay: 0.2s;">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope"></i>
                    Alamat Email
                </label>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                       class="form-input" placeholder="nama@perusahaan.com">
                @error('email')
                    <span class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group animate-fade-in" style="animation-delay: 0.3s;">
                <label for="password" class="form-label">
                    <i class="fas fa-lock"></i>
                    Password Baru
                </label>
                <div class="password-container">
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="form-input" placeholder="Masukkan password baru">
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Toggle password visibility">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <span class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </span>
                @enderror
                
                <!-- Password Strength Meter -->
                <div class="password-strength" id="passwordStrength">
                    <span class="strength-text">Strength</span>
                    <div class="strength-meter">
                        <div class="strength-fill"></div>
                    </div>
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group animate-fade-in" style="animation-delay: 0.4s;">
                <label for="password_confirmation" class="form-label">
                    <i class="fas fa-lock"></i>
                    Konfirmasi Password
                </label>
                <div class="password-container">
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="form-input" placeholder="Konfirmasi password baru">
                    <button type="button" class="toggle-password" id="toggleConfirmPassword" aria-label="Toggle password visibility">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <span class="error-message">
                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Password Requirements -->
            <div class="password-requirements animate-fade-in" style="animation-delay: 0.5s;">
                <div class="requirements-title">
                    <i class="fas fa-info-circle"></i>
                    Kriteria Password
                </div>
                <ul class="requirements-list" id="passwordRequirements">
                    <li class="requirement-item" id="reqLength">
                        <i class="fas fa-circle"></i>
                        Minimal 8 karakter
                    </li>
                    <li class="requirement-item" id="reqUppercase">
                        <i class="fas fa-circle"></i>
                        Setidaknya 1 huruf besar
                    </li>
                    <li class="requirement-item" id="reqLowercase">
                        <i class="fas fa-circle"></i>
                        Setidaknya 1 huruf kecil
                    </li>
                    <li class="requirement-item" id="reqNumber">
                        <i class="fas fa-circle"></i>
                        Setidaknya 1 angka
                    </li>
                    <li class="requirement-item" id="reqSpecial">
                        <i class="fas fa-circle"></i>
                        Setidaknya 1 karakter spesial
                    </li>
                </ul>
            </div>

            <button type="submit" class="btn btn-primary animate-fade-in" style="animation-delay: 0.6s;">
                <i class="fas fa-sync-alt"></i> Reset Password
            </button>
        </form>

        <div class="login-link animate-fade-in" style="animation-delay: 0.7s;">
            Ingat password Anda? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitButton = form.querySelector('button[type="submit"]');
            const emailField = document.getElementById('email');
            const passwordField = document.getElementById('password');
            const confirmPasswordField = document.getElementById('password_confirmation');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const toggleConfirmPasswordBtn = document.getElementById('toggleConfirmPassword');
            const passwordStrength = document.getElementById('passwordStrength');
            const passwordRequirements = document.getElementById('passwordRequirements');

            // Toggle password visibility
            togglePasswordBtn?.addEventListener('click', function() {
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
                
                // Update aria-label for accessibility
                const isVisible = type === 'text';
                this.setAttribute('aria-label', isVisible ? 'Sembunyikan password' : 'Tampilkan password');
            });

            toggleConfirmPasswordBtn?.addEventListener('click', function() {
                const type = confirmPasswordField.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPasswordField.setAttribute('type', type);
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
                
                // Update aria-label for accessibility
                const isVisible = type === 'text';
                this.setAttribute('aria-label', isVisible ? 'Sembunyikan password' : 'Tampilkan password');
            });

            // Check password strength
            function checkPasswordStrength(password) {
                let strength = 0;
                const requirements = {
                    length: password.length >= 8,
                    uppercase: /[A-Z]/.test(password),
                    lowercase: /[a-z]/.test(password),
                    number: /[0-9]/.test(password),
                    special: /[^A-Za-z0-9]/.test(password)
                };

                // Update requirement indicators
                Object.keys(requirements).forEach((key, index) => {
                    const reqItem = document.getElementById(`req${key.charAt(0).toUpperCase() + key.slice(1)}`);
                    const icon = reqItem.querySelector('i');
                    
                    if (requirements[key]) {
                        reqItem.classList.add('valid');
                        icon.className = 'fas fa-check';
                        icon.style.color = '#059669';
                        strength++;
                    } else {
                        reqItem.classList.remove('valid');
                        icon.className = 'fas fa-circle';
                        icon.style.color = '#64748b';
                    }
                });

                // Update strength meter
                passwordStrength.className = 'password-strength';
                const strengthFill = passwordStrength.querySelector('.strength-fill');
                const strengthText = passwordStrength.querySelector('.strength-text');
                
                if (strength <= 2) {
                    passwordStrength.classList.add('strength-weak');
                    strengthText.textContent = 'Lemah';
                } else if (strength <= 4) {
                    passwordStrength.classList.add('strength-medium');
                    strengthText.textContent = 'Sedang';
                } else {
                    passwordStrength.classList.add('strength-strong');
                    strengthText.textContent = 'Kuat';
                }
            }

            // Check password match
            function checkPasswordMatch() {
                const password = passwordField.value;
                const confirmPassword = confirmPasswordField.value;
                
                if (confirmPassword && password !== confirmPassword) {
                    if (!confirmPasswordField.nextElementSibling?.classList.contains('error-message')) {
                        const errorSpan = document.createElement('span');
                        errorSpan.className = 'error-message';
                        errorSpan.innerHTML = '<i class="fas fa-exclamation-circle"></i> Password tidak cocok';
                        confirmPasswordField.parentNode.parentNode.insertBefore(errorSpan, confirmPasswordField.parentNode.nextSibling);
                    }
                    return false;
                } else {
                    const existingError = confirmPasswordField.parentNode.nextElementSibling;
                    if (existingError?.classList.contains('error-message')) {
                        existingError.remove();
                    }
                    return true;
                }
            }

            // Event listeners
            passwordField?.addEventListener('input', function() {
                checkPasswordStrength(this.value);
                checkPasswordMatch();
            });

            confirmPasswordField?.addEventListener('input', checkPasswordMatch);

            // Add loading state to form submission
            form?.addEventListener('submit', function(e) {
                // Check if passwords match
                if (!checkPasswordMatch()) {
                    e.preventDefault();
                    confirmPasswordField.focus();
                    return;
                }

                const originalText = submitButton.innerHTML;
                
                submitButton.innerHTML = '<span class="spinner"></span> Memproses...';
                submitButton.disabled = true;
                submitButton.style.cursor = 'wait';
                
                // Revert after 3 seconds if form doesn't submit (fallback)
                setTimeout(() => {
                    if (submitButton.disabled) {
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                        submitButton.style.cursor = 'pointer';
                    }
                }, 3000);
            });

            // Auto-focus email field
            if (emailField && !emailField.value) {
                setTimeout(() => {
                    emailField.focus();
                    emailField.select();
                }, 500);
            }

            // Input validation and effects
            document.querySelectorAll('.form-input').forEach(input => {
                // Add focus/blur effects
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                    if (this.value.trim() !== '') {
                        this.classList.add('has-value');
                    } else {
                        this.classList.remove('has-value');
                    }
                });
            });

            // Add ripple effect to buttons
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const ripple = document.createElement('span');
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Initial checks
            if (passwordField.value) {
                checkPasswordStrength(passwordField.value);
                checkPasswordMatch();
            }
        });
    </script>
</body>
</html>