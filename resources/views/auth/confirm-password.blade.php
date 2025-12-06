<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirm Password - InventoryFlow</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* WARNA BIRU-PUTIH */
            --primary: #2d7dd2;
            --primary-dark: #1a5ca6;
            --primary-light: #4ba3e8;
            --secondary: #10b981;
            --secondary-dark: #059669;
            --accent: #3b82f6;
            --danger: #ef4444;
            --success: #10b981;
            --dark: #1e293b;
            --darker: #0f172a;
            --dark-light: #334155;
            --light: #ffffff;
            --gray: #64748b;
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
                radial-gradient(circle at 15% 25%, rgba(45, 125, 210, 0.06) 0%, transparent 45%),
                radial-gradient(circle at 85% 75%, rgba(59, 130, 246, 0.06) 0%, transparent 45%),
                radial-gradient(circle at 55% 90%, rgba(16, 185, 129, 0.04) 0%, transparent 45%);
            animation: float 35s infinite linear alternate;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(-30px, 20px) rotate(90deg); }
            50% { transform: translate(20px, -30px) rotate(180deg); }
            75% { transform: translate(-20px, 10px) rotate(270deg); }
            100% { transform: translate(30px, -20px) rotate(360deg); }
        }

        /* Back Home Link */
        .back-home {
            position: fixed;
            top: 2rem;
            right: 2rem;
            color: var(--gray);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            padding: 0.7rem 1.2rem;
            border-radius: 1rem;
            background: white;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            font-weight: 500;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .back-home:hover {
            color: var(--primary);
            background: var(--primary-light);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(45, 125, 210, 0.15);
        }

        /* Main Container */
        .container {
            max-width: 440px;
            width: 100%;
            background: white;
            backdrop-filter: blur(20px);
            border-radius: 1.8rem;
            overflow: hidden;
            box-shadow: 
                0 20px 40px rgba(45, 125, 210, 0.08),
                0 8px 16px rgba(0, 0, 0, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            border: 1.5px solid var(--glass-border);
            position: relative;
            z-index: 1;
            padding: 1.5rem;
        }

        /* Inner Card */
        .inner-card {
            background: white;
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 
                0 4px 12px rgba(0, 0, 0, 0.03),
                inset 0 1px 0 rgba(255, 255, 255, 1);
            border: 1px solid var(--glass-border);
        }

        /* Logo */
        .logo {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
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
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Form Header */
        .form-header {
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
            color: var(--dark);
            line-height: 1.3;
        }

        .form-subtitle {
            color: var(--gray);
            font-size: 0.9rem;
            line-height: 1.5;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        /* Security Notice */
        .security-notice {
            background: rgba(245, 158, 11, 0.08);
            border: 1px solid rgba(245, 158, 11, 0.2);
            color: #d97706;
            padding: 1rem 1.2rem;
            border-radius: 1rem;
            margin-bottom: 2rem;
            text-align: center;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .security-notice i {
            margin-right: 0.5rem;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 0.6rem;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-with-icon {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 0.9rem 1.2rem;
            background: var(--light-gray);
            border: 2px solid var(--glass-border);
            border-radius: 0.9rem;
            color: var(--dark);
            font-size: 0.95rem;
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
            padding: 0.9rem 2rem;
            border-radius: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(45, 125, 210, 0.15);
            font-family: 'Instrument Sans', sans-serif;
            letter-spacing: 0.3px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(45, 125, 210, 0.25);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        .btn-container {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
        }

        /* Error Messages */
        .error-message {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.4rem;
            display: block;
            line-height: 1.4;
            font-weight: 500;
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease-out forwards;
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
                right: 1rem;
                font-size: 0.85rem;
                padding: 0.6rem 1rem;
            }
            
            .container {
                max-width: 100%;
                padding: 1rem;
                border-radius: 1.2rem;
            }
            
            .inner-card {
                padding: 2rem;
            }
            
            .logo-text {
                font-size: 1.8rem;
            }
            
            .form-title {
                font-size: 1.4rem;
            }
            
            .form-subtitle {
                font-size: 0.85rem;
            }
            
            .security-notice {
                padding: 0.9rem 1.1rem;
                font-size: 0.85rem;
            }
            
            .form-input {
                padding: 0.85rem 1.1rem;
                font-size: 0.9rem;
            }
            
            .btn {
                padding: 0.85rem 1.8rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0.75rem;
                border-radius: 1rem;
            }
            
            .inner-card {
                padding: 1.5rem;
            }
            
            .logo-text {
                font-size: 1.6rem;
            }
            
            .logo-subtitle {
                font-size: 0.8rem;
            }
            
            .form-title {
                font-size: 1.3rem;
            }
            
            .form-input {
                padding: 0.8rem 1rem;
                font-size: 0.9rem;
            }
            
            .btn {
                padding: 0.8rem 1.5rem;
                font-size: 0.9rem;
                width: 100%;
            }
            
            .btn-container {
                justify-content: stretch;
            }
        }

        /* Focus styles for accessibility */
        .btn:focus-visible,
        .form-input:focus-visible,
        .back-home:focus-visible,
        .input-icon:focus-visible {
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

    <!-- Back to Home -->
    <a href="{{ url('/') }}" class="back-home animate-slide-in">
        <i class="fas fa-home"></i> Kembali ke Beranda
    </a>

    <div class="container animate-slide-in" style="animation-delay: 0.1s;">
        <div class="inner-card">
            <div class="logo">
                <div class="logo-text">InventoryFlow</div>
                <div class="logo-subtitle">Management System</div>
            </div>

            <div class="form-header">
                <h1 class="form-title">Konfirmasi Kata Sandi</h1>
                <p class="form-subtitle">
                    Harap konfirmasi kata sandi Anda untuk melanjutkan ke area aman ini.
                </p>
            </div>

            <div class="security-notice animate-slide-in" style="animation-delay: 0.2s;">
                <i class="fas fa-shield-alt"></i>
                Ini adalah area aman aplikasi. Harap konfirmasi kata sandi Anda sebelum melanjutkan.
            </div>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="form-group animate-slide-in" style="animation-delay: 0.3s;">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <div class="input-with-icon">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="form-input" placeholder="Masukkan kata sandi Anda saat ini">
                        <button type="button" class="input-icon" id="togglePassword" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="btn-container animate-slide-in" style="animation-delay: 0.4s;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-shield-check"></i> Konfirmasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            
            passwordInput.setAttribute('type', type);
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
            
            // Update aria-label for accessibility
            const isVisible = type === 'text';
            this.setAttribute('aria-label', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });

        // Form submission loading state
        const confirmForm = document.querySelector('form');
        if (confirmForm) {
            confirmForm.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    const originalText = submitButton.innerHTML;
                    submitButton.innerHTML = '<span class="spinner"></span> Memverifikasi...';
                    submitButton.disabled = true;
                    
                    // Revert after 5 seconds if form doesn't submit (fallback)
                    setTimeout(() => {
                        if (submitButton.disabled) {
                            submitButton.innerHTML = originalText;
                            submitButton.disabled = false;
                        }
                    }, 5000);
                }
            });
        }

        // Auto-focus password field
        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('password');
            if (passwordField) {
                setTimeout(() => {
                    passwordField.focus();
                    passwordField.select();
                }, 500);
            }
        });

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
    </script>
</body>
</html>